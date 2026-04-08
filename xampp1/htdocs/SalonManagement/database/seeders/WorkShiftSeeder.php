<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WorkShift;
use Carbon\Carbon;

class WorkShiftSeeder extends Seeder
{
    private const GENERATE_DAYS = 14;

    private const DAY_START = '09:00:00';
    private const DAY_END   = '18:00:00';

    /**
     * Staff thực tế trong DB (ID thật):
     * ID1 = Trần Thị Hoa  → hair (1-5)
     * ID5 = Anna           → hair (1-5) + nail (6-9)
     * ID6 = John           → hair (1-5) + nail (6-9)
     * ID7 = Helen          → nail (6-9)
     * ID8 = Jane           → nail (6-9)
     * ID9 = Amelia         → da (10-11)
     *
     * Ràng buộc: mỗi staff mỗi ngày chỉ có MỘT shift liên tục 9-18h.
     *
     * Mục tiêu: mọi giờ 9-18h mỗi ngày đều có đủ nhân viên cho hair + nail + da.
     * Vì Anna & John làm được cả tóc lẫn nail, ta phân công linh hoạt.
     */
    public function run(): void
    {
        WorkShift::truncate();

        $today = Carbon::today();

        for ($dayOffset = 0; $dayOffset < self::GENERATE_DAYS; $dayOffset++) {
            $date      = $today->copy()->addDays($dayOffset);
            $dateStr   = $date->toDateString();
            $dayOfWeek = $date->dayOfWeek;

            $shifts = [];

            // ── Thứ Hai (1) ─────────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)     → 3 NV
            // Nail:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)                            → 1 NV
            if ($dayOfWeek === 1) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Thứ Ba (2) ──────────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Nail:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 2) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Thứ Tư (3) ─────────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Nail:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 3) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Thứ Năm (4) ────────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Nail:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 4) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Thứ Sáu (5) ────────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Nail:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 5) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Thứ Bảy (6) ────────────────────────────────────────
            // Hair:  Anna(ID5) + John(ID6) + Helen(ID7)
            // Nail:  Anna(ID5) + John(ID6) + Helen(ID7) + Jane(ID8)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 6) {
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [7, self::DAY_START, self::DAY_END, 'Helen – nail'];
                $shifts[] = [8, self::DAY_START, self::DAY_END, 'Jane – nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            // ── Chủ Nhật (0) ───────────────────────────────────────
            // Hair:  Hoa(ID1) + Anna(ID5) + John(ID6)
            // Nail:  Anna(ID5) + John(ID6)
            // Da:    Amelia(ID9)
            if ($dayOfWeek === 0) {
                $shifts[] = [1, self::DAY_START, self::DAY_END, 'Hoa – tóc'];
                $shifts[] = [5, self::DAY_START, self::DAY_END, 'Anna – tóc+nail'];
                $shifts[] = [6, self::DAY_START, self::DAY_END, 'John – tóc+nail'];
                $shifts[] = [9, self::DAY_START, self::DAY_END, 'Amelia – da'];
            }

            foreach ($shifts as $s) {
                WorkShift::updateOrCreate(
                    [
                        'staff_id'   => $s[0],
                        'shift_date' => $dateStr,
                        'start_time' => $s[1],
                        'end_time'   => $s[2],
                    ],
                    ['note' => $s[3]]
                );
            }
        }

        $this->command->info('WorkShiftSeeder: ' . WorkShift::count() . ' ca làm việc cho ' . self::GENERATE_DAYS . ' ngày.');
    }
}
