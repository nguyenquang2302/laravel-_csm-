<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;

/** Synthetic fixtures only. No database, import or export of real session history. */
final class SessionTimeExamples
{
    public static function rows(): array
    {
        $fixtures = [
            ['Sáng sớm', '07:00:00.123456', '09:00:00.123456', '08:59:59.123456'],
            ['Trong khung', '09:00:00.000000', '12:00:00.000000', '12:00:00.000000'],
            ['Kết thúc muộn', '20:00:00.000000', '23:00:00.000000', '22:59:59.000000'],
            ['Qua nửa đêm', '23:00:00.000000', '+02:00:00.000000', '+01:59:59.000000'],
            ['Dài hơn 14 giờ', '06:00:00.000000', '21:00:00.000000', '21:00:00.000000'],
            ['Đang hoạt động', '10:00:00.000000', null, null],
            ['Không có mốc tính tiền', '06:00:00.000000', '07:00:00.000000', null],
            ['Đúng 14 giờ', '07:00:00.000000', '21:00:00.000000', '21:00:00.000000'],
        ];
        $zone = new DateTimeZone('Asia/Ho_Chi_Minh');
        $parse = static function (?string $time) use ($zone): ?DateTimeImmutable {
            if ($time === null) {
                return null;
            }
            return new DateTimeImmutable((str_starts_with($time, '+') ? '2000-01-02 ' : '2000-01-01 ').ltrim($time, '+'), $zone);
        };
        $us = static fn (DateTimeImmutable $d): int => (int) $d->format('U') * 1000000 + (int) $d->format('u');
        $format = static fn (?DateTimeImmutable $d): ?string => $d?->format('d/m H:i:s.u');
        $from = $us($parse('08:00:00.000000'));
        $to = $us($parse('22:00:00.000000'));
        $rows = [];
        foreach ($fixtures as [$name, $a, $b, $c]) {
            $start = $parse($a);
            $end = $parse($b);
            $last = $parse($c);
            $old = [$start, $end, $last];
            $duration = $end === null ? null : $us($end) - $us($start);
            $shift = null;
            $status = 'Đang hoạt động – bỏ qua';
            $new = null;
            if ($end !== null) {
                $points = array_map($us, array_filter($old));
                $lower = $from - min($points);
                $upper = $to - max($points);
                if ($lower > $upper) {
                    $status = 'Không vừa khung – bỏ qua';
                } else {
                    $shift = min(max(0, $lower), $upper);
                    $new = array_map(static fn (?DateTimeImmutable $d): ?DateTimeImmutable => $d?->modify(sprintf('%+d microseconds', $shift)), $old);
                    $status = $shift === 0 ? 'Giữ nguyên' : 'Mô phỏng dịch chuyển';
                }
            }
            $rows[] = [
                'name' => $name, 'old' => array_map($format, $old),
                'new' => $new === null ? null : array_map($format, $new),
                'duration_us' => $duration,
                'new_duration_us' => $new === null ? null : $us($new[1]) - $us($new[0]),
                'shift_us' => $shift, 'status' => $status,
            ];
        }
        return $rows;
    }
}
