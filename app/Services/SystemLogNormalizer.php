<?php

namespace App\Services;

use App\Models\SystemLog;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SystemLogNormalizer
{
    /**
     * Tạo danh sách session cần chuẩn hóa.
     *
     * Quy tắc:
     * - Session bắt đầu khi gặp Status 3 sau Status 1.
     * - Status 3/4 tiếp tục cùng session.
     * - Status 2 kết thúc session.
     * - Session có start < 08:00 hoặc end > 22:00 là quá giờ.
     */
    public function buildNormalizationPlan(
        ?string $machine = null,
        ?string $fromDate = null,
        ?string $toDate = null,
    ): array {
        $query = SystemLog::query()
            ->orderBy('MachineName')
            ->orderBy('EnterDate')
            ->orderBy('EnterTime')
            ->orderBy('SystemLogId');

        if ($machine) {
            $query->where('MachineName', $machine);
        }

        if ($fromDate) {
            $query->whereDate('EnterDate', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('EnterDate', '<=', $toDate);
        }

        $logs = $query->get();

        $plans = [];

        foreach ($logs->groupBy('MachineName') as $machineName => $machineLogs) {

            $sessionStart = null;
            $sessionLogs = collect();

            foreach ($machineLogs as $log) {

                $status = (int) $log->Status;

                /*
                 * 1 = Sẵn sàng
                 *
                 * Nếu chưa có session thì chỉ chờ Status 3.
                 */
                if ($sessionStart === null) {

                    if ($status === 3) {
                        $sessionStart = $log;
                        $sessionLogs = collect([$log]);
                    }

                    continue;
                }

                /*
                 * Đang trong session.
                 */
                $sessionLogs->push($log);

                /*
                 * 3 / 4 = session vẫn tiếp tục.
                 */
                if ($status === 3 || $status === 4) {
                    continue;
                }

                /*
                 * 2 = session kết thúc.
                 */
                if ($status === 2) {

                    $offLog = $log;

                    $startAt = $this->logDateTime($sessionStart);
                    $endAt = $this->logDateTime($offLog);

                    if ($startAt && $endAt && $endAt->greaterThanOrEqualTo($startAt)) {

                        $startTooEarly = $startAt->format('H:i:s') < '08:00:00';
                        $endTooLate = $endAt->format('H:i:s') > '22:00:00';

                        if ($startTooEarly || $endTooLate) {

                            $normalizedStart = $startAt->copy();
                            $normalizedEnd = $endAt->copy();

                            /*
                             * Nếu start trước 08:00
                             * => đưa start về 08:00.
                             */
                            if ($startTooEarly) {
                                $normalizedStart->setTime(8, 0, 0);
                            }

                            /*
                             * Nếu end sau 22:00
                             * => đưa end về khoảng 21:30 - 22:00.
                             */
                            if ($endTooLate) {

                                /*
                                 * Trường hợp start quá muộn, ví dụ:
                                 *
                                 * 22:08 -> 22:47
                                 *
                                 * Không thể giữ start 22:08 mà end <= 22:00.
                                 *
                                 * Khi đó chuẩn hóa cả session về:
                                 *
                                 * 08:00 -> 21:30~22:00
                                 */
                                if ($normalizedStart->format('H:i:s') >= '22:00:00') {
                                    $normalizedStart->setTime(8, 0, 0);
                                }

                                $normalizedEnd = $this->randomNormalizedEnd(
                                    $normalizedStart
                                );
                            }

                            /*
                             * Bảo đảm end luôn >= start.
                             */
                            if ($normalizedEnd->lessThanOrEqualTo($normalizedStart)) {

                                /*
                                 * Nếu end bị đẩy trước start,
                                 * đặt end vào khoảng hợp lệ cuối ngày.
                                 */
                                $normalizedStart->setTime(8, 0, 0);

                                $normalizedEnd = $this->randomNormalizedEnd(
                                    $normalizedStart
                                );
                            }

                            /*
                             * Tính TimeUsed mới.
                             *
                             * Là số phút nguyên giữa start/end mới.
                             */
                            $normalizedTimeUsed = max(
                                0,
                                $normalizedStart->diffInMinutes(
                                    $normalizedEnd
                                )
                            );

                            $reason = [];

                            if ($startTooEarly) {
                                $reason[] = 'Bắt đầu trước 08:00';
                            }

                            if ($endTooLate) {
                                $reason[] = 'Kết thúc sau 22:00';
                            }

                            /*
                             * Nếu start quá muộn kiểu 22:08 -> 22:47,
                             * cả hai đầu được chuẩn hóa.
                             */
                            $startChanged =
                                $normalizedStart->format('Y-m-d H:i:s')
                                !== $startAt->format('Y-m-d H:i:s');

                            $endChanged =
                                $normalizedEnd->format('Y-m-d H:i:s')
                                !== $endAt->format('Y-m-d H:i:s');

                            $plans[] = [
                                'machine' => $machineName,

                                'start_log_id' =>
                                    $sessionStart->SystemLogId,

                                'off_log_id' =>
                                    $offLog->SystemLogId,

                                'original_start' =>
                                    $startAt->format('Y-m-d H:i:s'),

                                'original_end' =>
                                    $endAt->format('Y-m-d H:i:s'),

                                'normalized_start_date' =>
                                    $normalizedStart->format('Y-m-d'),

                                'normalized_start_time' =>
                                    $normalizedStart->format('H:i:s'),

                                'normalized_end_date' =>
                                    $normalizedEnd->format('Y-m-d'),

                                'normalized_end_time' =>
                                    $normalizedEnd->format('H:i:s'),

                                'normalized_time_used' =>
                                    $normalizedTimeUsed,

                                'reason' =>
                                    implode(' + ', $reason),

                                'change_start' =>
                                    $startChanged,

                                'change_end' =>
                                    $endChanged,
                            ];
                        }
                    }

                    /*
                     * Session kết thúc.
                     */
                    $sessionStart = null;
                    $sessionLogs = collect();

                    continue;
                }

                /*
                 * Nếu gặp Status 1 sau khi session đang tồn tại,
                 * không coi đây là kết thúc.
                 *
                 * Vẫn giữ session cho tới Status 2.
                 */
            }
        }

        return $plans;
    }

    /**
     * Thực hiện kế hoạch chuẩn hóa.
     *
     * Quan trọng:
     * - Sửa EnterDate / EnterTime.
     * - Không sửa EndDate / EndTime.
     * - Cập nhật TimeUsed ở record bắt đầu session.
     */
    public function executePlan(array $plans): array
    {
        $updated = 0;
        $skipped = 0;

        foreach ($plans as $plan) {

            $startLog = SystemLog::query()
                ->where('SystemLogId', $plan['start_log_id'])
                ->first();

            $offLog = SystemLog::query()
                ->where('SystemLogId', $plan['off_log_id'])
                ->first();

            if (!$startLog || !$offLog) {
                $skipped++;
                continue;
            }

            /*
             * Kiểm tra đúng loại log.
             */
            if ((int) $startLog->Status !== 3) {
                $skipped++;
                continue;
            }

            if ((int) $offLog->Status !== 2) {
                $skipped++;
                continue;
            }

            try {

                DB::connection('csm')->transaction(
                    function () use (
                        $startLog,
                        $offLog,
                        $plan
                    ) {

                        /*
                         * ================================
                         * START LOG
                         * ================================
                         */

                        $startLog->EnterDate =
                            $plan['normalized_start_date'];

                        $startLog->EnterTime =
                            $plan['normalized_start_time'];

                        /*
                         * TimeUsed mới của session.
                         *
                         * Nếu hệ thống legacy đang dùng TimeUsed
                         * trên record bắt đầu session thì cập nhật
                         * tại đây.
                         */
                        $startLog->TimeUsed =
                            (int) $plan['normalized_time_used'];

                        $startLog->save();


                        /*
                         * ================================
                         * OFF LOG
                         * ================================
                         *
                         * Thời điểm Status = 2 nằm ở
                         * EnterDate / EnterTime.
                         */

                        $offLog->EnterDate =
                            $plan['normalized_end_date'];

                        $offLog->EnterTime =
                            $plan['normalized_end_time'];

                        $offLog->save();
                    }
                );

                $updated++;

            } catch (\Throwable $e) {

                report($e);

                $skipped++;
            }
        }

        return [
            'updated' => $updated,
            'skipped' => $skipped,
        ];
    }

    /**
     * Ghép EnterDate + EnterTime thành Carbon.
     */
    protected function logDateTime(SystemLog $log): ?Carbon
    {
        if (!$log->EnterDate || !$log->EnterTime) {
            return null;
        }

        return Carbon::parse(
            $log->EnterDate->format('Y-m-d')
            . ' '
            . $log->EnterTime
        );
    }

    /**
     * Sinh thời gian kết thúc hợp lệ trong khoảng 21:30 - 22:00.
     *
     * Đảm bảo End >= Start.
     */
    protected function randomNormalizedEnd(Carbon $start): Carbon
    {
        $minSeconds = 21 * 3600 + 30 * 60;
        $maxSeconds = 22 * 3600;

        $startSeconds =
            ((int) $start->format('H') * 3600)
            + ((int) $start->format('i') * 60)
            + (int) $start->format('s');

        /*
         * End không được nhỏ hơn Start.
         */
        $minSeconds = max(
            $minSeconds,
            $startSeconds
        );

        /*
         * Nếu start quá sát 22:00,
         * dùng luôn 22:00.
         */
        if ($minSeconds >= $maxSeconds) {
            return $start->copy()->setTime(22, 0, 0);
        }

        $seconds = random_int(
            $minSeconds,
            $maxSeconds
        );

        return $start->copy()->setTime(
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60
        );
    }
}

