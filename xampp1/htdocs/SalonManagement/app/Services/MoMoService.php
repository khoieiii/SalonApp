<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MoMoService
{
    private string $endpoint;
    private string $partnerCode;
    private string $accessKey;
    private string $secretKey;
    private string $storeId;
    private string $notifyUrl;

    public function __construct()
    {
        $this->partnerCode = (string) config('services.momo.partner_code', 'MOMO');
        $this->accessKey = (string) config('services.momo.access_key', '');
        $this->secretKey = (string) config('services.momo.secret_key', '');
        // Dùng endpoint /create vì /pos không hoạt động với sandbox credentials
        $this->endpoint = (string) config('services.momo.endpoint', 'https://test-payment.momo.vn/v2/gateway/api/create');
        $this->storeId = (string) config('services.momo.store_id', 'OGSalon001');
        $this->notifyUrl = (string) (config('services.momo.notify_url') ?: url('/api/momo/notify'));
    }

    /**
     * Tạo thanh toán MoMo — dùng /create endpoint.
     * Trả về array với 'pay_url', 'qr_code_url', 'order_id' hoặc 'error'.
     *
     * @param array{order_id?:string, amount:int, order_info?:string, redirect_url?:string} $params
     */
    public function createPayment(array $params): array
    {
        $orderId = $params['order_id'] ?? ('OG_' . time() . '_' . Str::random(4));
        $amount = (int) ($params['amount'] ?? 0);
        $orderInfo = $params['order_info'] ?? 'Thanh toan dich vu OG Salon';

        if ($amount <= 0) {
            return ['error' => 'Số tiền không hợp lệ.'];
        }

        if ($this->accessKey === '' || $this->secretKey === '') {
            return ['error' => 'Chưa cấu hình MOMO_ACCESS_KEY / MOMO_SECRET_KEY trong .env'];
        }

        $requestId = (string) time() . Str::random(6);
        $extraData = '';
        $redirectUrl = $params['redirect_url'] ?? url('/');

        // Signature cho /create: thứ tự đúng theo MoMo yêu cầu
        // accessKey, amount, extraData, ipnUrl, orderId, orderInfo, partnerCode, redirectUrl, requestId, requestType
        $rawHash = "accessKey={$this->accessKey}"
            . "&amount={$amount}"
            . "&extraData={$extraData}"
            . "&ipnUrl={$this->notifyUrl}"
            . "&orderId={$orderId}"
            . "&orderInfo={$orderInfo}"
            . "&partnerCode={$this->partnerCode}"
            . "&redirectUrl={$redirectUrl}"
            . "&requestId={$requestId}"
            . "&requestType=captureWallet";

        $signature = hash_hmac('sha256', $rawHash, $this->secretKey);

        $payload = [
            'partnerCode'    => $this->partnerCode,
            'partnerName'    => 'OG Salon',
            'storeId'       => $this->storeId,
            'requestId'     => $requestId,
            'amount'        => $amount,
            'orderId'       => $orderId,
            'orderInfo'     => $orderInfo,
            'ipnUrl'        => $this->notifyUrl,
            'lang'          => 'vi',
            'autoCapture'   => true,
            'extraData'     => $extraData,
            'orderExpireTime' => 15,
            'redirectUrl'   => $redirectUrl,
            'requestType'   => 'captureWallet',
            'signature'     => $signature,
        ];

        Log::info('[MoMo] Creating payment', [
            'endpoint' => $this->endpoint,
            'orderId' => $orderId,
            'amount' => $amount,
            'rawHash' => $rawHash,
        ]);

        try {
            $response = Http::timeout(20)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->acceptJson()
                ->post($this->endpoint, $payload);

            $body = $response->json();
            if (!is_array($body)) {
                $body = [];
            }

            Log::info('[MoMo] Response', [
                'http' => $response->status(),
                'body' => $body,
            ]);

            // resultCode = 0 = thành công
            $resultCode = (int) ($body['resultCode'] ?? -1);

            if ($resultCode === 0) {
                $payUrl = $body['payUrl'] ?? null;
                $qrCodeUrl = $body['qrCodeUrl'] ?? null;
                $deeplink = $body['deeplink'] ?? null;

                /*
                 * MoMo trả qrCodeUrl = momo://... (deep link app), KHÔNG phải URL ảnh PNG.
                 * Gắn momo:// vào <img src> hoặc ghép https://.../v2/qr?app?... đều KHÔNG hiển thị được.
                 * Giải pháp: mã QR hiển thị trên web = encode nội dung là payUrl (HTTPS) để quét → mở trang thanh toán MoMo.
                 */
                $payUrl = is_string($payUrl) ? trim($payUrl) : null;
                $deeplink = is_string($deeplink) ? trim($deeplink) : null;
                $qrPayload = null;
                if ($payUrl !== '' && $payUrl !== null && str_starts_with($payUrl, 'http')) {
                    $qrPayload = $payUrl;
                } elseif ($deeplink !== '' && $deeplink !== null && str_starts_with($deeplink, 'http')) {
                    $qrPayload = $deeplink;
                } elseif (is_string($qrCodeUrl) && $qrCodeUrl !== '') {
                    $qrPayload = $qrCodeUrl;
                }

                $qrDisplayUrl = $qrPayload
                    ? 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&ecc=M&data=' . rawurlencode($qrPayload)
                    : null;

                $openUrl = ($payUrl && str_starts_with($payUrl, 'http')) ? $payUrl : (($deeplink && str_starts_with($deeplink, 'http')) ? $deeplink : null);

                return [
                    'order_id' => $orderId,
                    'request_id' => $requestId,
                    'pay_url' => $openUrl,
                    'qr_code_url' => $qrCodeUrl,
                    'qr_display_url' => $qrDisplayUrl,
                    'amount' => $amount,
                    'result_code' => $resultCode,
                ];
            }

            $message = $body['localMessage'] ?? $body['message'] ?? 'Lỗi tạo thanh toán MoMo.';
            return ['error' => $message, 'resultCode' => $resultCode, 'raw' => $body];

        } catch (\Throwable $e) {
            Log::error('[MoMo] Request failed: ' . $e->getMessage());

            return ['error' => 'Không kết nối được MoMo: ' . $e->getMessage()];
        }
    }
}
