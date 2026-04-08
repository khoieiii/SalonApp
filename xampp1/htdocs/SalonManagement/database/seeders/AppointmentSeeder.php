<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $services   = Service::all();

        // ============================================================
        // TUẦN NÀY  (08 – 12 / 04 / 2026)
        // ============================================================

        // Wed Apr 8
        $this->createAppt([
            'client_name' => 'Nguyễn Thị Lan',
            'customer_email' => 'lan.nguyen@email.com',
            'service_ids' => [1, 4],           // Cắt tóc + Hấp phục hồi
            'staff_ids'   => [5],               // Anna  (tóc)
            'date' => '2026-04-08', 'time' => '09:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Khách quen, thích cắt tóc ngắn',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Bùi Quang Đức',
            'customer_email' => 'duc.bui@email.com',
            'service_ids' => [10],              // Chăm sóc da cơ bản
            'staff_ids'   => [9],               // Amelia (da)
            'date' => '2026-04-08', 'time' => '10:30',
            'status' => 'confirmed', 'work_status' => 'in_progress',
            'note' => 'Da nhạy cảm, dùng sản phẩm không hương',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Khách vãng lai - Minh',
            'service_ids' => [1],               // Cắt tóc
            'staff_ids'   => [6],               // John   (tóc)
            'date' => '2026-04-08', 'time' => '14:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc đơn giản, không rửa tóc',
            'is_guest' => true,
        ], $customers, $services);

        // Thu Apr 9
        $this->createAppt([
            'client_name' => 'Trần Minh Tuấn',
            'customer_email' => 'tuan.tran@email.com',
            'service_ids' => [6, 7],             // Manicure thường + Làm móng chân
            'staff_ids'   => [7, 8],             // Helen + Jane  (nail)
            'date' => '2026-04-09', 'time' => '09:30',
            'status' => 'confirmed', 'work_status' => 'not_started',
            'note' => 'Ghế mời cho khách đi cùng',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Phạm Thu Hà',
            'customer_email' => 'ha.pham@email.com',
            'service_ids' => [3],                // Nhuộm chân tóc
            'staff_ids'   => [6],                // John   (tóc)
            'date' => '2026-04-09', 'time' => '11:00',
            'status' => 'pending', 'work_status' => 'completed',
            'note' => 'Nhuộm màu nâu hạt dẻ, da nhạy cảm',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Ngô Thị Yến',
            'customer_email' => 'yen.ngo@email.com',
            'service_ids' => [5],                // Massage da đầu
            'staff_ids'   => [5],                // Anna   (tóc)
            'date' => '2026-04-09', 'time' => '15:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Thích massage nhẹ nhàng',
        ], $customers, $services);

        // Fri Apr 10
        $this->createAppt([
            'client_name' => 'Vũ Đình Khoa',
            'customer_email' => 'khoa.vu@email.com',
            'service_ids' => [8, 9],             // Làm móng tay gel + Đắp móng acrylic
            'staff_ids'   => [8],                // Jane   (nail)
            'date' => '2026-04-10', 'time' => '09:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Yêu cầu hoa văn mini, màu pastel',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Lê Hoàng Phương',
            'customer_email' => 'phuong.le@email.com',
            'service_ids' => [2],                // Duỗi/uốn tóc
            'staff_ids'   => [5, 6],              // Anna + John  (tóc)
            'date' => '2026-04-10', 'time' => '13:00',
            'status' => 'confirmed', 'work_status' => 'in_progress',
            'note' => 'Uốn xoăn nhẹ, duỗi phồng mái',
            'payment_status' => 'partial', 'paid_amount' => 150000,
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Hoàng Nam Khánh',
            'customer_email' => 'khanh.hoang@email.com',
            'service_ids' => [1, 5],             // Cắt tóc + Massage da đầu
            'staff_ids'   => [1],                // Hoa    (tóc)
            'date' => '2026-04-10', 'time' => '15:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt kỹ, massage đầu 10 phút',
        ], $customers, $services);

        // Sat Apr 11
        $this->createAppt([
            'client_name' => 'Đặng Mai Anh',
            'customer_email' => 'anh.dang@email.com',
            'service_ids' => [11],               // Chăm sóc da nâng cao
            'staff_ids'   => [9],                // Amelia (da)
            'date' => '2026-04-11', 'time' => '10:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Lần đầu thử, muốn tư vấn kỹ trước',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Khách vãng lai - Hương',
            'service_ids' => [1],                // Cắt tóc
            'staff_ids'   => [1],                // Hoa    (tóc)
            'date' => '2026-04-11', 'time' => '11:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc nam, không gội',
            'is_guest' => true,
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Đỗ Thị Ngọc',
            'customer_email' => 'ngoc.do@email.com',
            'service_ids' => [6],                 // Manicure thường
            'staff_ids'   => [7],                 // Helen  (nail)
            'date' => '2026-04-11', 'time' => '14:00',
            'status' => 'confirmed', 'work_status' => 'not_started',
            'note' => 'Sơn màu đỏ rượu',
        ], $customers, $services);

        // Sun Apr 12
        $this->createAppt([
            'client_name' => 'Nguyễn Thị Lan',
            'customer_email' => 'lan.nguyen@email.com',
            'service_ids' => [4],                 // Hấp phục hồi
            'staff_ids'   => [5],                 // Anna  (tóc)
            'date' => '2026-04-12', 'time' => '10:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Hấp protein, sau khi nhuộm',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Trần Minh Tuấn',
            'customer_email' => 'tuan.tran@email.com',
            'service_ids' => [8],                  // Làm móng tay gel
            'staff_ids'   => [8],                  // Jane  (nail)
            'date' => '2026-04-12', 'time' => '13:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Gel trắng, hoa văn đơn giản',
        ], $customers, $services);

        // ============================================================
        // TUẦN SAU  (13 – 17 / 04 / 2026)
        // ============================================================

        // Mon Apr 13
        $this->createAppt([
            'client_name' => 'Phạm Thu Hà',
            'customer_email' => 'ha.pham@email.com',
            'service_ids' => [2, 5],              // Duỗi/u���n + Massage da đầu
            'staff_ids'   => [6, 5],              // John + Anna  (tóc)
            'date' => '2026-04-13', 'time' => '09:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Duỗi thẳng, massage đầu sau khi duỗi',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Bùi Quang Đức',
            'customer_email' => 'duc.bui@email.com',
            'service_ids' => [10, 11],            // Da cơ bản + Da nâng cao
            'staff_ids'   => [9],                 // Amelia (da)
            'date' => '2026-04-13', 'time' => '11:00',
            'status' => 'confirmed', 'work_status' => 'not_started',
            'note' => 'Combo chăm sóc da, lần đầu thử nâng cao',
            'payment_status' => 'paid', 'paid_amount' => 650000,
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Khách vãng lai - Sơn',
            'service_ids' => [1],                 // Cắt tóc
            'staff_ids'   => [1],                 // Hoa   (tóc)
            'date' => '2026-04-13', 'time' => '14:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc undercut',
            'is_guest' => true,
        ], $customers, $services);

        // Tue Apr 14
        $this->createAppt([
            'client_name' => 'Vũ Đình Khoa',
            'customer_email' => 'khoa.vu@email.com',
            'service_ids' => [9],                 // Đắp móng acrylic
            'staff_ids'   => [7, 8],             // Helen + Jane  (nail)
            'date' => '2026-04-14', 'time' => '09:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Acrylic french tips, màu trắng',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Lê Hoàng Phương',
            'customer_email' => 'phuong.le@email.com',
            'service_ids' => [3, 4],              // Nhuộm chân tóc + Hấp phục hồi
            'staff_ids'   => [6],                 // John   (tóc)
            'date' => '2026-04-14', 'time' => '10:00',
            'status' => 'confirmed', 'work_status' => 'not_started',
            'note' => 'Nhuộm ombre, hấp protein sau',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Ngô Thị Yến',
            'customer_email' => 'yen.ngo@email.com',
            'service_ids' => [1],                // Cắt tóc
            'staff_ids'   => [5],                // Anna  (tóc)
            'date' => '2026-04-14', 'time' => '15:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc ngắn, tỉa lại layer',
        ], $customers, $services);

        // Wed Apr 15
        $this->createAppt([
            'client_name' => 'Hoàng Nam Khánh',
            'customer_email' => 'khanh.hoang@email.com',
            'service_ids' => [1, 5, 4],          // Cắt tóc + Massage + Hấp phục hồi
            'staff_ids'   => [1, 5, 6],          // Hoa + Anna + John  (tóc)
            'date' => '2026-04-15', 'time' => '09:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Combo đầy đủ: cắt + massage + hấp phục hồi',
            'payment_status' => 'partial', 'paid_amount' => 200000,
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Đỗ Thị Ngọc',
            'customer_email' => 'ngoc.do@email.com',
            'service_ids' => [6, 7],               // Manicure + Làm chân
            'staff_ids'   => [8],                 // Jane  (nail)
            'date' => '2026-04-15', 'time' => '10:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Combo tay + chân, sơn nude',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Khách vãng lai - Phúc',
            'service_ids' => [1],                 // Cắt tóc
            'staff_ids'   => [6],                 // John  (tóc)
            'date' => '2026-04-15', 'time' => '14:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc nam kiểu Hàn',
            'is_guest' => true,
        ], $customers, $services);

        // Thu Apr 16
        $this->createAppt([
            'client_name' => 'Nguyễn Thị Lan',
            'customer_email' => 'lan.nguyen@email.com',
            'service_ids' => [2],                 // Duỗi/uốn tóc
            'staff_ids'   => [5],                 // Anna  (tóc)
            'date' => '2026-04-16', 'time' => '09:30',
            'status' => 'confirmed', 'work_status' => 'not_started',
            'note' => 'Duỗi lỏ, phồng đỉnh đầu',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Trần Minh Tuấn',
            'customer_email' => 'tuan.tran@email.com',
            'service_ids' => [10],                // Chăm sóc da cơ bản
            'staff_ids'   => [9],                 // Amelia (da)
            'date' => '2026-04-16', 'time' => '11:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Thường xuyên chăm sóc da',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Phạm Thu Hà',
            'customer_email' => 'ha.pham@email.com',
            'service_ids' => [8],                 // Làm móng tay gel
            'staff_ids'   => [7],                 // Helen (nail)
            'date' => '2026-04-16', 'time' => '14:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Gel tím lavender',
        ], $customers, $services);

        // Fri Apr 17
        $this->createAppt([
            'client_name' => 'Đặng Mai Anh',
            'customer_email' => 'anh.dang@email.com',
            'service_ids' => [3],                // Nhuộm chân tóc
            'staff_ids'   => [6],                // John  (tóc)
            'date' => '2026-04-17', 'time' => '09:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Nhuộm xám khói',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Bùi Quang Đức',
            'customer_email' => 'duc.bui@email.com',
            'service_ids' => [1, 5],             // Cắt tóc + Massage da đầu
            'staff_ids'   => [1],                // Hoa   (tóc)
            'date' => '2026-04-17', 'time' => '10:30',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Cắt tóc nam + massage thư giãn',
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Vũ Đình Khoa',
            'customer_email' => 'khoa.vu@email.com',
            'service_ids' => [6, 9],             // Manicure + Đắp móng acrylic
            'staff_ids'   => [7, 8],            // Helen + Jane  (nail)
            'date' => '2026-04-17', 'time' => '13:00',
            'status' => 'confirmed', 'work_status' => 'in_progress',
            'note' => 'Combo nail đầy đủ, thiết kế theo yêu cầu',
            'payment_status' => 'partial', 'paid_amount' => 200000,
        ], $customers, $services);

        $this->createAppt([
            'client_name' => 'Ngô Thị Yến',
            'customer_email' => 'yen.ngo@email.com',
            'service_ids' => [11],                // Chăm sóc da nâng cao
            'staff_ids'   => [9],                 // Amelia (da)
            'date' => '2026-04-17', 'time' => '15:00',
            'status' => 'pending', 'work_status' => 'not_started',
            'note' => 'Lần 2 nâng cao, da đã quen sản phẩm',
        ], $customers, $services);

        $this->command->info('AppointmentSeeder: đã tạo lịch hẹn 2 tuần (32 bản ghi appointments + chi tiết).');
    }

    /**
     * Tạo appointment kèm appointment_services và appointment_staff
     */
    private function createAppt(array $data, $customers, $services): void
    {
        $customer = isset($data['customer_email'])
            ? $customers->firstWhere('email', $data['customer_email'])
            : null;

        $svcList = $services->whereIn('id', $data['service_ids']);
        $totalPrice    = (float) $svcList->sum('price');
        $totalDuration = (int)   $svcList->sum('duration');

        $apt = Appointment::create([
            'service_id'        => $data['service_ids'][0],
            'staff_id'         => $data['staff_ids'][0] ?? null,
            'customer_id'      => $customer?->id,
            'client_name'      => $data['client_name'],
            'note'             => $data['note'] ?? null,
            'status'           => $data['status'] ?? 'pending',
            'work_status'      => $data['work_status'] ?? 'not_started',
            'appointment_date' => $data['date'],
            'appointment_time' => $data['time'],
            'duration'         => $totalDuration,
            'amount'           => $totalPrice,
            'paid_amount'      => $data['paid_amount'] ?? 0,
            'payment_status'   => $data['payment_status'] ?? 'unpaid',
            'appointment_type' => ($customer && empty($data['is_guest'])) ? 'customer' : 'guest',
        ]);

        $now = now();

        foreach ($data['service_ids'] as $svcId) {
            $svc = $svcList->firstWhere('id', $svcId);
            AppointmentService::create([
                'appointment_id' => $apt->id,
                'service_id'     => $svcId,
                'staff_id'       => $data['staff_ids'][0] ?? null,
                'price'          => $svc?->price ?? 0,
                'duration'       => $svc?->duration ?? 60,
                'work_status'    => $data['work_status'] ?? 'not_started',
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        foreach (array_unique($data['staff_ids']) as $stfId) {
            DB::table('appointment_staff')->updateOrCreate(
                ['appointment_id' => $apt->id, 'staff_id' => $stfId],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
