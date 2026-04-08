<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\Service;
use App\Services\MoMoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private function redirectAfterPaymentSuccess(): \Illuminate\Http\RedirectResponse
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff) {
            return redirect()->route('login')->with('warning', 'Đăng nhập để xem kết quả thanh toán.');
        }

        $role = strtolower(trim((string) ($staff->role ?? '')));
        $toSchedule = in_array($role, ['admin', 'general', 'manager'], true);

        return redirect()->to($toSchedule ? route('schedule.index') : route('staff.my-schedule'));
    }

    /**
     * Hiển thị trang thanh toán cho appointment
     */
    public function show(Appointment $appointment)
    {
        $appointment->load(['service', 'staff', 'customer']);

        $servicePrice = (float) ($appointment->service?->price ?? 0);

        if (empty($appointment->amount) || $appointment->amount == 0) {
            $appointment->amount = $servicePrice;
            $appointment->saveQuietly();
        }

        $totalAmount = (float) $appointment->amount;
        $paidAmount  = (float) ($appointment->paid_amount ?? 0);

        // VietQR config
        $bankId      = 'MB';
        $accountNo   = '0937989681';
        $accountName = 'CHU SALON';
        $qrDescription = 'Thanh toan dich vu OG Salon';
        $qrAmount    = max($totalAmount - $paidAmount, 0);

        $qrUrl = "https://img.vietqr.io/image/{$bankId}-{$accountNo}-compact2.png?amount={$qrAmount}&addInfo=" . urlencode($qrDescription) . "&accountName=" . urlencode($accountName);

        return view('payments.show', compact(
            'appointment',
            'totalAmount',
            'paidAmount',
            'servicePrice',
            'qrUrl',
            'qrAmount',
            'bankId',
            'accountNo',
            'accountName',
        ));
    }

    /**
     * Xử lý thanh toán (cash / VietQR)
     */
    public function process(Request $request, Appointment $appointment)
    {
        $request->validate([
            'paid_amount'     => 'required|numeric|min:0',
            'payment_method'  => 'required|string|in:cash,vietqr',
        ]);

        $this->recordPayment($appointment, $request->paid_amount, $request->payment_method);

        return $this->redirectAfterPaymentSuccess()
            ->with('success', 'Thanh toán đã được xử lý thành công.');
    }

    /**
     * Tạo thanh toán MoMo POS (QR code).
     * Trả về view với QR MoMo cho khách quét.
     */
    public function initiateMoMo(Request $request, Appointment $appointment)
    {
        $paidAmount   = (float) ($appointment->paid_amount ?? 0);
        $servicePrice = (float) ($appointment->service?->price ?? 0);
        $totalAmount  = (float) ($appointment->amount > 0 ? $appointment->amount : $servicePrice);
        if ($totalAmount <= 0) {
            $totalAmount = $servicePrice;
        }
        $payAmount = max($totalAmount - $paidAmount, 0);

        if ($payAmount <= 0) {
            return back()->with('error', 'Cuộc hẹn này đã được thanh toán đầy đủ.');
        }

        $momoService = new MoMoService();
        $orderId = 'OG_' . $appointment->id . '_' . time();

        $result = $momoService->createPayment([
            'order_id' => $orderId,
            'amount' => (int) $payAmount,
            'order_info' => 'Thanh toan OG Salon APPT ' . $appointment->id,
            'redirect_url' => route('appointments.momo.callback', $appointment),
        ]);

        $sessionPayload = [
            'momo_order_id' => $orderId,
            'momo_pending_appointment_id' => $appointment->id,
            'momo_pending_amount' => $payAmount,
        ];

        if (empty($result['error'])) {
            $qrDisplay = $result['qr_display_url'] ?? null;
            $payUrl = $result['pay_url'] ?? null;
            if (empty($qrDisplay) && is_string($payUrl) && str_starts_with($payUrl, 'http')) {
                $qrDisplay = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=M&data=' . rawurlencode($payUrl);
            }

            if (!empty($qrDisplay) || (is_string($payUrl) && str_starts_with($payUrl, 'http'))) {
                session($sessionPayload);

                Log::info('[MoMo] Thanh toán — trang QR', [
                    'order_id' => $orderId,
                    'pay_url' => $payUrl,
                    'qr_display' => $qrDisplay !== null,
                    'amount' => $payAmount,
                    'appt_id' => $appointment->id,
                ]);

                return view('payments.momo-qr', [
                    'appointment' => $appointment,
                    'qrCodeUrl' => $qrDisplay,
                    'momoPayUrl' => is_string($payUrl) && str_starts_with($payUrl, 'http') ? $payUrl : null,
                    'orderId' => $orderId,
                    'payAmount' => $payAmount,
                    'totalAmount' => $totalAmount,
                    'paidAmount' => $paidAmount,
                    'isDemo' => false,
                    'apiError' => null,
                ]);
            }
        }

        $apiError = $result['error'] ?? 'Không nhận được mã QR từ MoMo.';
        Log::warning('[MoMo POS] API không trả QR/payUrl', ['error' => $apiError, 'result' => $result]);

        if (!config('services.momo.demo_fallback', true)) {
            return redirect()
                ->route('appointments.pay', $appointment)
                ->with('error', 'Không thể tạo mã QR MoMo: ' . $apiError);
        }

        // Chế độ demo: vẫn vào trang QR với nút xác nhận thử nghiệm (không cần API)
        $demoOrderId = 'DEMO_' . $orderId;
        session(array_merge($sessionPayload, [
            'momo_order_id' => $demoOrderId,
            'momo_demo' => true,
        ]));

        $confirmUrl = route('appointments.momo.callback', $appointment) . '?' . http_build_query([
            'resultCode' => 0,
            'orderId' => $demoOrderId,
        ]);

        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' . rawurlencode($confirmUrl);

        return view('payments.momo-qr', [
            'appointment' => $appointment,
            'qrCodeUrl' => $qrCodeUrl,
            'orderId' => $demoOrderId,
            'payAmount' => $payAmount,
            'totalAmount' => $totalAmount,
            'paidAmount' => $paidAmount,
            'isDemo' => true,
            'apiError' => $apiError,
            'confirmUrl' => $confirmUrl,
        ]);
    }

    /**
     * Callback từ MoMo (redirect sau khi khách thanh toán xong).
     * Route này KHÔNG có auth middleware — MoMo gọi từ bên ngoài.
     * Xử lý xong redirect về trang lịch kèm thông báo.
     */
    public function momoCallback(Request $request, Appointment $appointment)
    {
        $resultCode = (int) ($request->query('resultCode', -1));
        $orderId    = $request->query('orderId', '');
        $transId    = (int) ($request->query('transId', 0));

        Log::info('[MoMo] Callback received', [
            'resultCode' => $resultCode,
            'orderId'    => $orderId,
            'transId'    => $transId,
            'apptId'     => $appointment->id,
        ]);

        // Kiểm tra order khớp với session
        $sessionOrderId = session('momo_order_id');
        if ($sessionOrderId && $sessionOrderId !== $orderId) {
            Log::warning('[MoMo] Order ID mismatch', ['expected' => $sessionOrderId, 'got' => $orderId]);
        }

        if ($resultCode === 0 || $resultCode === 1000) {
            $pendingAmount = (float) session('momo_pending_amount', 0);
            $pendingApptId = session('momo_pending_appointment_id');
            $wasDemo = (bool) session('momo_demo', false);
            $actualPay = 0.0;

            // Chỉ confirm nếu đúng appointment và đang chờ thanh toán
            if ((int) $pendingApptId === (int) $appointment->id && $pendingAmount > 0) {
                $appointment->refresh();
                $paidAmount   = (float) ($appointment->paid_amount ?? 0);
                $servicePrice = (float) ($appointment->service?->price ?? 0);
                $totalAmount  = (float) ($appointment->amount > 0 ? $appointment->amount : $servicePrice);
                if ($totalAmount <= 0) {
                    $totalAmount = $servicePrice;
                }

                $toPay    = max($totalAmount - $paidAmount, 0);
                $actualPay = ($pendingAmount <= $toPay) ? $pendingAmount : $toPay;

                $this->recordPayment($appointment, $actualPay, 'momo');

                Log::info('[MoMo] Payment recorded', [
                    'appointment_id' => $appointment->id,
                    'paid_amount'   => $actualPay,
                    'trans_id'      => $transId,
                    'isDemo'        => $wasDemo,
                ]);
            }

            session()->forget(['momo_order_id', 'momo_pending_appointment_id', 'momo_pending_amount', 'momo_demo']);

            $demoNote = $wasDemo ? ' (demo)' : '';
            $amountFormatted = number_format($actualPay, 0, ',', '.');

            // Redirect về schedule với thông báo thành công
            // Dùng query param thay vì session vì user không login
            $redirectUrl = url('/schedule?payment=success&amount=' . $actualPay . '&demo=' . ($wasDemo ? 1 : 0));

            return redirect()->away($redirectUrl);
        }

        // Thanh toán thất bại / hủy
        session()->forget(['momo_order_id', 'momo_pending_appointment_id', 'momo_pending_amount', 'momo_demo']);

        $errorCode = $resultCode === 1006 ? 'cancel' : "error_{$resultCode}";

        // Redirect về trang thanh toán với thông báo lỗi
        return redirect(url('/appointments/' . $appointment->id . '/pay?payment=' . $errorCode));
    }

    /**
     * AJAX — kiểm tra trạng thái thanh toán MoMo đang chờ.
     * Trang QR gọi endpoint này mỗi 3 giây.
     */
    public function momoStatus(Request $request, Appointment $appointment)
    {
        $pendingApptId = (int) session('momo_pending_appointment_id', 0);
        $pendingAmount = (float) session('momo_pending_amount', 0);
        $orderId = session('momo_order_id', '');

        $isWaiting = (int) $appointment->id === $pendingApptId && $pendingAmount > 0;

        $appointment->refresh();
        $paid = (float) ($appointment->paid_amount ?? 0);
        $status = $appointment->payment_status ?? 'unpaid';

        // Tính số tiền mới được thanh toán trong session này
        $newPaidBySession = max($paid - ($pendingAmount - $pendingAmount), 0);

        return response()->json([
            'waiting'   => $isWaiting && $status !== 'paid',
            'status'    => $status,
            'paid'      => $paid,
            'order_id'  => $orderId,
            'appt_id'   => $appointment->id,
        ]);
    }

    /**
     * Ghi nhận thanh toán vào appointment.
     */
    private function recordPayment(Appointment $appointment, float $paidAmount, string $method): void
    {
        $servicePrice = (float) ($appointment->service?->price ?? 0);
        $totalAmount  = (float) ($appointment->amount > 0 ? $appointment->amount : $servicePrice);
        if ($totalAmount <= 0) {
            $totalAmount = $servicePrice;
        }

        $previousPaid = (float) ($appointment->paid_amount ?? 0);
        $newPaid      = $previousPaid + $paidAmount;

        $paymentStatus = match (true) {
            $newPaid <= 0 => 'unpaid',
            $newPaid >= $totalAmount => 'paid',
            default => 'partial',
        };

        $appointment->update([
            'amount'         => $totalAmount,
            'paid_amount'   => $newPaid,
            'payment_status'=> $paymentStatus,
            'payment_method'=> $method,
            'payment_date'  => $paidAmount > 0 ? now() : null,
        ]);
    }

    /**
     * AJAX: trả JSON chứa mã QR MoMo để nhúng trực tiếp vào trang thanh toán.
     */
    public function momoQrAjax(Request $request, Appointment $appointment)
    {
        $paidAmount   = (float) ($appointment->paid_amount ?? 0);
        $servicePrice = (float) ($appointment->service?->price ?? 0);
        $totalAmount = (float) ($appointment->amount > 0 ? $appointment->amount : $servicePrice);
        if ($totalAmount <= 0) {
            $totalAmount = $servicePrice;
        }
        $payAmount = max($totalAmount - $paidAmount, 0);

        if ($payAmount <= 0) {
            return response()->json(['error' => 'Cuộc hẹn đã thanh toán đầy đủ.'], 422);
        }

        $momoService = new MoMoService();
        $orderId = 'OG_' . $appointment->id . '_' . time();

        $result = $momoService->createPayment([
            'order_id'      => $orderId,
            'amount'        => (int) $payAmount,
            'order_info'    => 'Thanh toan OG Salon APPT ' . $appointment->id,
            'redirect_url'  => route('appointments.momo.callback', $appointment),
        ]);

        if (!empty($result['error'])) {
            Log::warning('[MoMo AJAX] API error', ['error' => $result['error']]);
            return response()->json(['error' => $result['error']], 502);
        }

        $qrDisplay = $result['qr_display_url'] ?? null;
        $payUrl    = $result['pay_url'] ?? null;

        if (!$qrDisplay && is_string($payUrl) && str_starts_with($payUrl, 'http')) {
            $qrDisplay = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=M&data=' . rawurlencode($payUrl);
        }

        if (!$qrDisplay && !$payUrl) {
            return response()->json(['error' => 'MoMo không trả URL thanh toán.'], 502);
        }

        session([
            'momo_order_id'               => $orderId,
            'momo_pending_appointment_id' => $appointment->id,
            'momo_pending_amount'         => $payAmount,
        ]);

        Log::info('[MoMo AJAX] QR generated', [
            'order_id' => $orderId,
            'amount'   => $payAmount,
            'appt_id'  => $appointment->id,
        ]);

        return response()->json([
            'order_id'     => $orderId,
            'amount'       => $payAmount,
            'qr_image_url' => $qrDisplay,
            'pay_url'      => $payUrl,
        ]);
    }

    // ═══ Đơn hàng sản phẩm (khách hàng) — cùng luồng tiền mặt / VietQR / MoMo ═══

    private function assertCustomerOwnsProductOrder(ProductOrder $productOrder): void
    {
        $c = Auth::guard('customer')->user();
        if (!$c || (int) $productOrder->customer_id !== (int) $c->id) {
            abort(403);
        }
    }

    public function showProductOrder(ProductOrder $productOrder)
    {
        $this->assertCustomerOwnsProductOrder($productOrder);
        $productOrder->load(['items.product', 'customer']);

        $totalAmount = (float) $productOrder->amount;
        $paidAmount  = (float) ($productOrder->paid_amount ?? 0);

        $bankId      = 'MB';
        $accountNo   = '0937989681';
        $accountName = 'CHU SALON';
        $qrDescription = 'Thanh toan don hang OG Salon';
        $qrAmount    = max($totalAmount - $paidAmount, 0);
        $qrUrl = "https://img.vietqr.io/image/{$bankId}-{$accountNo}-compact2.png?amount={$qrAmount}&addInfo=" . urlencode($qrDescription) . "&accountName=" . urlencode($accountName);

        return view('payments.show-product-order', compact(
            'productOrder',
            'totalAmount',
            'paidAmount',
            'qrUrl',
            'qrAmount',
            'bankId',
            'accountNo',
            'accountName',
        ));
    }

    public function processProductOrder(Request $request, ProductOrder $productOrder)
    {
        $this->assertCustomerOwnsProductOrder($productOrder);

        $request->validate([
            'paid_amount'    => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,vietqr',
        ]);

        $this->recordProductOrderPayment($productOrder, (float) $request->paid_amount, $request->payment_method);

        return redirect()
            ->route('product-orders.pay', $productOrder)
            ->with('success', 'Thanh toán đã được xử lý thành công.');
    }

    public function initiateMoMoProductOrder(Request $request, ProductOrder $productOrder)
    {
        $this->assertCustomerOwnsProductOrder($productOrder);

        $paidAmount  = (float) ($productOrder->paid_amount ?? 0);
        $totalAmount = (float) $productOrder->amount;
        $payAmount   = max($totalAmount - $paidAmount, 0);

        if ($payAmount <= 0) {
            return back()->with('error', 'Đơn hàng này đã được thanh toán đầy đủ.');
        }

        $momoService = new MoMoService();
        $orderId = 'OG_PO_' . $productOrder->id . '_' . time();

        $result = $momoService->createPayment([
            'order_id'     => $orderId,
            'amount'       => (int) $payAmount,
            'order_info'   => 'Thanh toan don hang OG Salon #' . $productOrder->id,
            'redirect_url' => route('product-orders.momo.callback', $productOrder),
        ]);

        $sessionPayload = [
            'momo_order_id'                 => $orderId,
            'momo_pending_product_order_id' => $productOrder->id,
            'momo_pending_amount'           => $payAmount,
        ];

        if (empty($result['error'])) {
            $qrDisplay = $result['qr_display_url'] ?? null;
            $payUrl = $result['pay_url'] ?? null;
            if (empty($qrDisplay) && is_string($payUrl) && str_starts_with($payUrl, 'http')) {
                $qrDisplay = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=M&data=' . rawurlencode($payUrl);
            }

            if (!empty($qrDisplay) || (is_string($payUrl) && str_starts_with($payUrl, 'http'))) {
                session()->forget(['momo_pending_appointment_id', 'momo_demo']);
                session($sessionPayload);

                return view('payments.momo-qr-product-order', [
                    'productOrder' => $productOrder,
                    'qrCodeUrl'    => $qrDisplay,
                    'momoPayUrl'   => is_string($payUrl) && str_starts_with($payUrl, 'http') ? $payUrl : null,
                    'orderId'      => $orderId,
                    'payAmount'    => $payAmount,
                    'totalAmount'  => $totalAmount,
                    'paidAmount'   => $paidAmount,
                    'isDemo'       => false,
                    'apiError'     => null,
                ]);
            }
        }

        $apiError = $result['error'] ?? 'Không nhận được mã QR từ MoMo.';
        Log::warning('[MoMo POS] Product order — API không trả QR/payUrl', ['error' => $apiError, 'result' => $result]);

        if (!config('services.momo.demo_fallback', true)) {
            return redirect()
                ->route('product-orders.pay', $productOrder)
                ->with('error', 'Không thể tạo mã QR MoMo: ' . $apiError);
        }

        $demoOrderId = 'DEMO_' . $orderId;
        session()->forget(['momo_pending_appointment_id']);
        session(array_merge($sessionPayload, [
            'momo_order_id' => $demoOrderId,
            'momo_demo'     => true,
        ]));

        $confirmUrl = route('product-orders.momo.callback', $productOrder) . '?' . http_build_query([
            'resultCode' => 0,
            'orderId'    => $demoOrderId,
        ]);

        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' . rawurlencode($confirmUrl);

        return view('payments.momo-qr-product-order', [
            'productOrder' => $productOrder,
            'qrCodeUrl'    => $qrCodeUrl,
            'orderId'      => $demoOrderId,
            'payAmount'    => $payAmount,
            'totalAmount'  => $totalAmount,
            'paidAmount'   => $paidAmount,
            'isDemo'       => true,
            'apiError'     => $apiError,
            'confirmUrl'   => $confirmUrl,
        ]);
    }

    public function momoCallbackProductOrder(Request $request, ProductOrder $productOrder)
    {
        $resultCode = (int) $request->query('resultCode', -1);
        $orderId    = $request->query('orderId', '');

        Log::info('[MoMo] Product order callback', [
            'resultCode' => $resultCode,
            'orderId'    => $orderId,
            'poId'       => $productOrder->id,
        ]);

        if ($resultCode === 0 || $resultCode === 1000) {
            $pendingAmount = (float) session('momo_pending_amount', 0);
            $pendingPoId   = (int) session('momo_pending_product_order_id', 0);
            $wasDemo       = (bool) session('momo_demo', false);
            $actualPay     = 0.0;

            if ($pendingPoId === (int) $productOrder->id && $pendingAmount > 0) {
                $productOrder->refresh();
                $paidAmount  = (float) ($productOrder->paid_amount ?? 0);
                $totalAmount = (float) $productOrder->amount;
                $toPay       = max($totalAmount - $paidAmount, 0);
                $actualPay   = ($pendingAmount <= $toPay) ? $pendingAmount : $toPay;

                $this->recordProductOrderPayment($productOrder, $actualPay, 'momo');
            }

            session()->forget([
                'momo_order_id',
                'momo_pending_product_order_id',
                'momo_pending_amount',
                'momo_demo',
            ]);

            $q = http_build_query([
                'order_paid' => 1,
                'id'         => $productOrder->id,
                'amount'     => $actualPay,
                'demo'       => $wasDemo ? 1 : 0,
            ]);

            return redirect()->away(url('/shop?' . $q));
        }

        session()->forget([
            'momo_order_id',
            'momo_pending_product_order_id',
            'momo_pending_amount',
            'momo_demo',
        ]);

        $errorCode = $resultCode === 1006 ? 'cancel' : "error_{$resultCode}";

        return redirect(url('/product-orders/' . $productOrder->id . '/pay?payment=' . $errorCode));
    }

    public function momoStatusProductOrder(Request $request, ProductOrder $productOrder)
    {
        $this->assertCustomerOwnsProductOrder($productOrder);

        $pendingPoId   = (int) session('momo_pending_product_order_id', 0);
        $pendingAmount = (float) session('momo_pending_amount', 0);
        $orderId       = session('momo_order_id', '');

        $isWaiting = (int) $productOrder->id === $pendingPoId && $pendingAmount > 0;

        $productOrder->refresh();
        $paid   = (float) ($productOrder->paid_amount ?? 0);
        $status = $productOrder->payment_status ?? 'unpaid';

        return response()->json([
            'waiting'  => $isWaiting && $status !== 'paid',
            'status'   => $status,
            'paid'     => $paid,
            'order_id' => $orderId,
            'po_id'    => $productOrder->id,
        ]);
    }

    public function momoQrAjaxProductOrder(Request $request, ProductOrder $productOrder)
    {
        $this->assertCustomerOwnsProductOrder($productOrder);

        $paidAmount  = (float) ($productOrder->paid_amount ?? 0);
        $totalAmount = (float) $productOrder->amount;
        $payAmount   = max($totalAmount - $paidAmount, 0);

        if ($payAmount <= 0) {
            return response()->json(['error' => 'Đơn hàng đã thanh toán đầy đủ.'], 422);
        }

        $momoService = new MoMoService();
        $orderId = 'OG_PO_' . $productOrder->id . '_' . time();

        $result = $momoService->createPayment([
            'order_id'     => $orderId,
            'amount'       => (int) $payAmount,
            'order_info'   => 'Thanh toan don hang OG Salon #' . $productOrder->id,
            'redirect_url' => route('product-orders.momo.callback', $productOrder),
        ]);

        if (!empty($result['error'])) {
            Log::warning('[MoMo AJAX] Product order API error', ['error' => $result['error']]);

            return response()->json(['error' => $result['error']], 502);
        }

        $qrDisplay = $result['qr_display_url'] ?? null;
        $payUrl    = $result['pay_url'] ?? null;

        if (!$qrDisplay && is_string($payUrl) && str_starts_with($payUrl, 'http')) {
            $qrDisplay = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=M&data=' . rawurlencode($payUrl);
        }

        if (!$qrDisplay && !$payUrl) {
            return response()->json(['error' => 'MoMo không trả URL thanh toán.'], 502);
        }

        session()->forget(['momo_pending_appointment_id', 'momo_demo']);
        session([
            'momo_order_id'                 => $orderId,
            'momo_pending_product_order_id' => $productOrder->id,
            'momo_pending_amount'           => $payAmount,
        ]);

        return response()->json([
            'order_id'     => $orderId,
            'amount'       => $payAmount,
            'qr_image_url' => $qrDisplay,
            'pay_url'      => $payUrl,
        ]);
    }

    private function recordProductOrderPayment(ProductOrder $order, float $paidAmount, string $method): void
    {
        $totalAmount  = (float) $order->amount;
        $previousPaid = (float) ($order->paid_amount ?? 0);
        $newPaid      = $previousPaid + $paidAmount;

        $paymentStatus = match (true) {
            $newPaid <= 0 => 'unpaid',
            $newPaid >= $totalAmount => 'paid',
            default => 'partial',
        };

        $order->update([
            'paid_amount'    => $newPaid,
            'payment_status' => $paymentStatus,
            'payment_method' => $method,
            'payment_date'   => $paidAmount > 0 ? now() : null,
            'status'         => $paymentStatus === 'paid' ? 'paid' : 'pending_payment',
        ]);

        if ($paymentStatus === 'paid') {
            $this->applyProductOrderStockDeduction($order->fresh(['items']));
        }
    }

    private function applyProductOrderStockDeduction(ProductOrder $order): void
    {
        if ($order->stock_applied_at) {
            return;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $p = Product::lockForUpdate()->find($item->product_id);
                if ($p) {
                    $p->decrement('stock_quantity', $item->quantity);
                }
            }
            $order->update(['stock_applied_at' => now()]);
        });
    }
}
