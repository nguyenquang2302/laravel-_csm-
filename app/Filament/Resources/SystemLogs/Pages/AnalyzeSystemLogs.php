<?php

namespace App\Filament\Resources\SystemLogs\Pages;

use App\Filament\Resources\SystemLogs\SystemLogResource;
use App\Models\SystemLog;
use App\Services\SystemLogNormalizer;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;

class AnalyzeSystemLogs extends Page
{
    protected static string $resource = SystemLogResource::class;

    protected string $view =
        'filament.resources.system-logs.pages.analyze-system-logs';

    public ?string $machine = null;

    public ?string $fromDate = null;

    public ?string $toDate = null;

    public array $machineOptions = [];

    public array $summary = [];

    public array $transitionCounts = [];

    public array $sessions = [];

    public array $anomalies = [];

    /*
     * Danh sách session quá 840 phút
     * chờ người dùng xác nhận.
     */
    public array $normalizationPlan = [];

    public bool $showNormalizationPreview = false;

    public function mount(): void
    {
        $this->machineOptions = SystemLog::query()
            ->whereNotNull('MachineName')
            ->where('MachineName', '<>', '')
            ->distinct()
            ->orderBy('MachineName')
            ->pluck('MachineName', 'MachineName')
            ->toArray();

        $this->toDate = now()->format('Y-m-d');

        $this->fromDate =
            now()
                ->subDays(6)
                ->format('Y-m-d');

        $this->analyze();
    }

    public function analyze(): void
    {
        $this->summary = [
            'total_logs' => 0,
            'machines' => 0,
            'ready' => 0,
            'off' => 0,
            'using' => 0,
            'warning' => 0,
            'total_sessions' => 0,
            'closed_sessions' => 0,
            'active_sessions' => 0,
        ];

        $this->transitionCounts = [];

        $this->sessions = [];

        $this->anomalies = [];

        /*
         * Mỗi lần phân tích lại thì bỏ preview cũ.
         */
        $this->normalizationPlan = [];

        $this->showNormalizationPreview = false;

        if (
            $this->fromDate &&
            $this->toDate &&
            $this->fromDate > $this->toDate
        ) {
            $this->addAnomaly([
                'type' => 'INVALID_DATE_RANGE',
                'machine' => '',
                'message' =>
                    'Ngày bắt đầu không được lớn hơn ngày kết thúc.',
                'system_log_id' => null,
            ]);

            return;
        }

        /*
         * Lấy thêm 2 ngày phía trước để không bỏ sót
         * session bắt đầu trước khoảng xem.
         */
        $queryFrom = $this->fromDate
            ? date(
                'Y-m-d',
                strtotime($this->fromDate . ' -2 days')
            )
            : null;

        $query = SystemLog::query()
            ->select([
                'SystemLogId',
                'UserId',
                'MachineName',
                'IPAddress',
                'EnterDate',
                'EnterTime',
                'EndDate',
                'EndTime',
                'Status',
                'Note',
                'TimeUsed',
                'MoneyUsed',
                'PriceAppRentID',
                'AppRentMoneyUsed',
            ])
            ->when(
                $queryFrom,
                fn ($query) =>
                    $query->whereDate(
                        'EnterDate',
                        '>=',
                        $queryFrom
                    )
            )
            ->when(
                $this->toDate,
                fn ($query) =>
                    $query->whereDate(
                        'EnterDate',
                        '<=',
                        $this->toDate
                    )
            )
            ->when(
                $this->machine,
                fn ($query) =>
                    $query->where(
                        'MachineName',
                        $this->machine
                    )
            )
            ->orderBy('MachineName')
            ->orderBy('EnterDate')
            ->orderBy('EnterTime')
            ->orderBy('SystemLogId');

        $openSessions = [];

        $previousStatus = [];

        $machines = [];

        foreach ($query->cursor() as $log) {

            $machine =
                $log->MachineName ?: '(Không xác định)';

            $status = (int) $log->Status;

            $this->summary['total_logs']++;

            $machines[$machine] = true;

            match ($status) {
                1 => $this->summary['ready']++,
                2 => $this->summary['off']++,
                3 => $this->summary['using']++,
                4 => $this->summary['warning']++,
                default => null,
            };

            if (isset($previousStatus[$machine])) {

                $fromStatus =
                    $previousStatus[$machine];

                $transition =
                    $fromStatus . ' → ' . $status;

                $this->transitionCounts[$transition] =
                    ($this->transitionCounts[$transition] ?? 0)
                    + 1;
            }

            /*
             * Status 3 = đang sử dụng.
             */
            if ($status === 3) {

                if (! isset($openSessions[$machine])) {

                    $openSessions[$machine] = [
                        'machine' => $machine,
                        'user_id' => $log->UserId,
                        'start_log_id' => $log->SystemLogId,
                        'start_date' =>
                            $log->EnterDate?->format('Y-m-d'),
                        'start_time' => $log->EnterTime,
                        'end_log_id' => null,
                        'end_date' => null,
                        'end_time' => null,
                        'time_used' =>
                            (int) $log->TimeUsed,
                        'money_used' =>
                            (int) $log->MoneyUsed,
                        'log_count' => 1,
                        'warning_count' => 0,
                        'active' => true,
                    ];

                } else {

                    $openSessions[$machine]['time_used']
                        += (int) $log->TimeUsed;

                    $openSessions[$machine]['money_used']
                        += (int) $log->MoneyUsed;

                    $openSessions[$machine]['log_count']++;

                    if (
                        empty(
                            $openSessions[$machine]['user_id']
                        )
                        &&
                        ! empty($log->UserId)
                    ) {
                        $openSessions[$machine]['user_id'] =
                            $log->UserId;
                    }
                }

            /*
             * Status 4 = warning nhưng vẫn đang sử dụng.
             */
            } elseif ($status === 4) {

                if (isset($openSessions[$machine])) {

                    $openSessions[$machine]['warning_count']++;

                    $openSessions[$machine]['time_used']
                        += (int) $log->TimeUsed;

                    $openSessions[$machine]['money_used']
                        += (int) $log->MoneyUsed;

                    $openSessions[$machine]['log_count']++;
                }

            /*
             * Status 2 = kết thúc session.
             */
            } elseif ($status === 2) {

                if (isset($openSessions[$machine])) {

                    $session =
                        $openSessions[$machine];

                    $session['end_log_id'] =
                        $log->SystemLogId;

                    $session['end_date'] =
                        $log->EndDate?->format('Y-m-d')
                        ?? $log->EnterDate?->format('Y-m-d');

                    $session['end_time'] =
                        $log->EndTime
                        ?? $log->EnterTime;

                    $session['active'] = false;

                    $session['log_count']++;

                    if (
                        $this->sessionOverlapsFilter(
                            $session
                        )
                    ) {
                        $this->addSession($session);
                    }

                    unset(
                        $openSessions[$machine]
                    );
                }

            } elseif ($status === 1) {

                // Ready, không tạo session.

            } else {

                $this->addAnomaly([
                    'type' =>
                        'UNKNOWN_STATUS',

                    'machine' =>
                        $machine,

                    'message' =>
                        'Status không xác định: '
                        . $status,

                    'system_log_id' =>
                        $log->SystemLogId,
                ]);
            }

            if (
                isset($previousStatus[$machine])
                &&
                $previousStatus[$machine] === 1
                &&
                $status === 2
            ) {
                $this->addAnomaly([
                    'type' =>
                        'NO_USAGE',

                    'machine' =>
                        $machine,

                    'message' =>
                        'Máy mở rồi tắt, không có phiên sử dụng.',

                    'system_log_id' =>
                        $log->SystemLogId,
                ]);
            }

            $previousStatus[$machine] = $status;
        }

        /*
         * Session chưa có Status 2 = đang active.
         * Không sửa.
         */
        foreach ($openSessions as $session) {

            $session['active'] = true;

            if (
                $this->sessionOverlapsFilter(
                    $session
                )
            ) {
                $this->addSession($session);
            }
        }

        usort(
            $this->sessions,
            function (
                array $a,
                array $b
            ): int {

                return strcmp(
                    ($b['start_date'] ?? '')
                    . ' '
                    . ($b['start_time'] ?? ''),

                    ($a['start_date'] ?? '')
                    . ' '
                    . ($a['start_time'] ?? '')
                );
            }
        );

        $this->summary['machines'] =
            count($machines);

        $this->summary['total_sessions'] =
            count($this->sessions);

        $this->summary['active_sessions'] =
            count(
                array_filter(
                    $this->sessions,
                    fn (array $session): bool =>
                        $session['active'] === true
                )
            );

        $this->summary['closed_sessions'] =
            $this->summary['total_sessions']
            -
            $this->summary['active_sessions'];

        ksort(
            $this->transitionCounts
        );
    }

    protected function sessionOverlapsFilter(
        array $session
    ): bool {

        if (
            ! $this->fromDate
            &&
            ! $this->toDate
        ) {
            return true;
        }

        $sessionDate =
            $session['start_date'] ?? null;

        if (! $sessionDate) {
            return false;
        }

        if (
            $this->fromDate
            &&
            $sessionDate < $this->fromDate
        ) {
            return false;
        }

        if (
            $this->toDate
            &&
            $sessionDate > $this->toDate
        ) {
            return false;
        }

        return true;
    }

    protected function addSession(
        array $session
    ): void {
        $this->sessions[] = $session;
    }

    protected function addAnomaly(
        array $data
    ): void {

        if (
            count($this->anomalies) >= 200
        ) {
            return;
        }

        $this->anomalies[] = $data;
    }

    /*
     * =========================================================
     * PREVIEW CHUẨN HÓA
     * =========================================================
     */

    public function previewNormalization(): void
    {
        $normalizer =
            app(SystemLogNormalizer::class);

        $this->normalizationPlan =
            $normalizer->buildNormalizationPlan(
                $this->machine,
                $this->fromDate,
                $this->toDate,
            );

        $this->showNormalizationPreview = true;

        if (
            count($this->normalizationPlan) === 0
        ) {
            Notification::make()
                ->title('Không có session cần sửa')
                ->body(
                    'Không tìm thấy session đã kết thúc có TimeUsed > 840 phút.'
                )
                ->warning()
                ->send();

            return;
        }

        Notification::make()
            ->title('Đã tạo preview')
            ->body(
                'Có '
                . count($this->normalizationPlan)
                . ' session cần chuẩn hóa.'
            )
            ->success()
            ->send();
    }

    /*
     * =========================================================
     * XÁC NHẬN UPDATE
     * =========================================================
     */

    public function executeNormalization(): void
    {
        if (
            empty($this->normalizationPlan)
        ) {
            Notification::make()
                ->title('Không có dữ liệu')
                ->body(
                    'Hãy tạo preview trước khi xác nhận.'
                )
                ->warning()
                ->send();

            return;
        }

        $normalizer =
            app(SystemLogNormalizer::class);

        $result =
            $normalizer->executePlan(
                $this->normalizationPlan
            );

        $this->normalizationPlan = [];

        $this->showNormalizationPreview = false;

        $this->analyze();

        Notification::make()
            ->title('Đã chuẩn hóa dữ liệu')
            ->body(
                'Đã cập nhật '
                . $result['updated']
                . ' session.'
                .
                (
                    $result['skipped'] > 0
                        ? ' Bỏ qua '
                            . $result['skipped']
                            . ' session.'
                        : ''
                )
            )
            ->success()
            ->send();
    }
}