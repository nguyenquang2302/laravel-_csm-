<?php

namespace App\Filament\Resources\RechargeKeys\Pages;

use App\Filament\Resources\RechargeKeys\RechargeKeyResource;
use App\Models\RechargeCard;
use App\Models\RechargeKey;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ListRechargeKeys extends ListRecords
{
    protected static string $resource = RechargeKeyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('importKeys')
                ->label('Import Key')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary')

                ->schema([
                    FileUpload::make('file')
                        ->label('File Key (.txt)')
                        ->required()
                        ->disk('local')
                        ->directory('recharge-key-imports')
                        ->acceptedFileTypes([
                            'text/plain',
                        ])
                        ->maxSize(10240),
                ])

                ->action(function (array $data): void {

                    /*
                     * =========================================================
                     * 1. KIỂM TRA FILE
                     * =========================================================
                     */

                    $path = $data['file'] ?? null;

                    if (!$path) {
                        Notification::make()
                            ->title('Chưa chọn file')
                            ->danger()
                            ->send();

                        return;
                    }

                    if (!Storage::disk('local')->exists($path)) {
                        Notification::make()
                            ->title('Không tìm thấy file')
                            ->body($path)
                            ->danger()
                            ->send();

                        return;
                    }

                    /*
                     * =========================================================
                     * 2. ĐỌC FILE
                     * =========================================================
                     */

                    $content = Storage::disk('local')->get($path);

                    /*
                     * =========================================================
                     * 3. XỬ LÝ ENCODING
                     *
                     * File Windows rất có thể là UTF-16 LE.
                     *
                     * BOM:
                     *
                     * UTF-16 LE = FF FE
                     * UTF-16 BE = FE FF
                     * UTF-8     = EF BB BF
                     * =========================================================
                     */

                    if (
                        strlen($content) >= 2
                        && substr($content, 0, 2) === "\xFF\xFE"
                    ) {
                        // UTF-16 Little Endian
                        $content = mb_convert_encoding(
                            substr($content, 2),
                            'UTF-8',
                            'UTF-16LE'
                        );
                    } elseif (
                        strlen($content) >= 2
                        && substr($content, 0, 2) === "\xFE\xFF"
                    ) {
                        // UTF-16 Big Endian
                        $content = mb_convert_encoding(
                            substr($content, 2),
                            'UTF-8',
                            'UTF-16BE'
                        );
                    } elseif (
                        strlen($content) >= 3
                        && substr($content, 0, 3) === "\xEF\xBB\xBF"
                    ) {
                        // UTF-8 BOM
                        $content = substr($content, 3);
                    } else {
                        /*
                         * Không có BOM.
                         *
                         * Nếu phát hiện byte NULL đặc trưng UTF-16,
                         * thử convert UTF-16LE.
                         */
                        if (
                            substr_count(
                                substr($content, 0, 1000),
                                "\x00"
                            ) > 10
                        ) {
                            $content = mb_convert_encoding(
                                $content,
                                'UTF-8',
                                'UTF-16LE'
                            );
                        }
                    }

                    /*
                     * Loại bỏ BOM UTF-8 còn sót lại.
                     */
                    $content = preg_replace(
                        '/^\xEF\xBB\xBF/',
                        '',
                        $content
                    );

                    /*
                     * =========================================================
                     * 4. TÁCH DÒNG
                     * =========================================================
                     */

                    $lines = preg_split(
                        "/\r\n|\n|\r/",
                        $content
                    );

                    $errors = [];
                    $validRows = [];

                    /*
                     * =========================================================
                     * 5. ĐỌC TỪNG DÒNG
                     * =========================================================
                     */

                    foreach ($lines as $index => $line) {

                        $lineNumber = $index + 1;

                        $line = trim($line);

                        /*
                         * Bỏ dòng trống.
                         */
                        if ($line === '') {
                            continue;
                        }

                        /*
                         * =====================================================
                         * FILE CÓ 5 CỘT:
                         *
                         * CardId
                         * CardKey
                         * CardValue
                         * ExpiryDate
                         * CreateDateTime
                         *
                         * Ví dụ:
                         *
                         * 1
                         * AD6C-D1BB-3CB8
                         * 50000
                         * 2027-03-25
                         * 2026-09-25 07:19:32
                         *
                         * =====================================================
                         */

                        /*
                         * Ưu tiên TAB.
                         */
                        $columns = explode(
                            "\t",
                            $line
                        );

                        /*
                         * Trim từng cột.
                         */
                        $columns = array_map(
                            'trim',
                            $columns
                        );

                        /*
                         * Một số file có thể chứa nhiều TAB liên tiếp.
                         */
                        $columns = array_values(
                            array_filter(
                                $columns,
                                static fn ($value) => $value !== ''
                            )
                        );

                        /*
                         * =====================================================
                         * FALLBACK
                         *
                         * Nếu không nhận được TAB, thử tách bằng
                         * 2 khoảng trắng trở lên.
                         * =====================================================
                         */

                        if (count($columns) !== 5) {

                            $columns = preg_split(
                                '/\s{2,}/',
                                $line
                            );

                            $columns = array_map(
                                'trim',
                                $columns
                            );

                            $columns = array_values(
                                array_filter(
                                    $columns,
                                    static fn ($value) => $value !== ''
                                )
                            );
                        }

                        /*
                         * =====================================================
                         * KIỂM TRA 5 CỘT
                         * =====================================================
                         */

                        if (count($columns) !== 5) {

                            $errors[] = sprintf(
                                'Dòng %d: sai định dạng, cần 5 cột.',
                                $lineNumber
                            );

                            continue;
                        }

                        [
                            $cardIdRaw,
                            $cardKey,
                            $cardValueRaw,
                            $expiryDateRaw,
                            $createDateTimeRaw,
                        ] = $columns;

                        /*
                         * =====================================================
                         * CLEAN DATA
                         * =====================================================
                         */

                        $cardIdRaw = trim($cardIdRaw);
                        $cardKey = trim($cardKey);
                        $cardValueRaw = trim($cardValueRaw);
                        $expiryDateRaw = trim($expiryDateRaw);
                        $createDateTimeRaw = trim($createDateTimeRaw);

                        /*
                         * Loại BOM nếu nó nằm ở CardId.
                         */
                        $cardIdRaw = preg_replace(
                            '/^\xEF\xBB\xBF/',
                            '',
                            $cardIdRaw
                        );

                        /*
                         * =====================================================
                         * VALIDATE CARD ID
                         * =====================================================
                         */

                        if (!ctype_digit($cardIdRaw)) {

                            $errors[] = sprintf(
                                'Dòng %d: CardId "%s" không hợp lệ.',
                                $lineNumber,
                                $cardIdRaw
                            );

                            continue;
                        }

                        $cardId = (int) $cardIdRaw;

                        /*
                         * =====================================================
                         * VALIDATE CARD KEY
                         * =====================================================
                         */

                        if ($cardKey === '') {

                            $errors[] = sprintf(
                                'Dòng %d: CardKey không được để trống.',
                                $lineNumber
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * VALIDATE CARD VALUE
                         * =====================================================
                         */

                        if (!ctype_digit($cardValueRaw)) {

                            $errors[] = sprintf(
                                'Dòng %d: CardValue "%s" không hợp lệ.',
                                $lineNumber,
                                $cardValueRaw
                            );

                            continue;
                        }

                        $cardValue = (int) $cardValueRaw;

                        /*
                         * =====================================================
                         * TÌM CARD TRONG rechargecardtb
                         * =====================================================
                         */

                        $card = RechargeCard::where(
                            'CardId',
                            $cardId
                        )->first();

                        if (!$card) {

                            $errors[] = sprintf(
                                'Dòng %d: CardId %d không tồn tại trong rechargecardtb.',
                                $lineNumber,
                                $cardId
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * KIỂM TRA MỆNH GIÁ
                         * =====================================================
                         */

                        if ((int) $card->CardValue !== $cardValue) {

                            $errors[] = sprintf(
                                'Dòng %d: CardId %d có mệnh giá %s nhưng file ghi %s.',
                                $lineNumber,
                                $cardId,
                                $card->CardValue,
                                $cardValue
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * KIỂM TRA CardId TRÙNG
                         * =====================================================
                         */

                        if (
                            RechargeKey::where(
                                'CardId',
                                $cardId
                            )->exists()
                        ) {

                            $errors[] = sprintf(
                                'Dòng %d: CardId %d đã tồn tại trong rechargekeytb.',
                                $lineNumber,
                                $cardId
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * KIỂM TRA CardKey TRÙNG
                         * =====================================================
                         */

                        if (
                            RechargeKey::where(
                                'CardKey',
                                $cardKey
                            )->exists()
                        ) {

                            $errors[] = sprintf(
                                'Dòng %d: CardKey "%s" đã tồn tại.',
                                $lineNumber,
                                $cardKey
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * PARSE EXPIRY DATE
                         * =====================================================
                         */

                        try {

                            $expiryDate = Carbon::createFromFormat(
                                'Y-m-d',
                                $expiryDateRaw
                            );

                            if (
                                $expiryDate->format('Y-m-d')
                                !== $expiryDateRaw
                            ) {
                                throw new \Exception();
                            }

                        } catch (\Throwable $e) {

                            $errors[] = sprintf(
                                'Dòng %d: ExpiryDate "%s" không hợp lệ.',
                                $lineNumber,
                                $expiryDateRaw
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * PARSE CREATE DATE TIME
                         * =====================================================
                         */

                        try {

                            $createDateTime = Carbon::createFromFormat(
                                'Y-m-d H:i:s',
                                $createDateTimeRaw
                            );

                            if (
                                $createDateTime->format('Y-m-d H:i:s')
                                !== $createDateTimeRaw
                            ) {
                                throw new \Exception();
                            }

                        } catch (\Throwable $e) {

                            $errors[] = sprintf(
                                'Dòng %d: CreateDateTime "%s" không hợp lệ.',
                                $lineNumber,
                                $createDateTimeRaw
                            );

                            continue;
                        }

                        /*
                         * =====================================================
                         * THÊM VÀO DANH SÁCH IMPORT
                         * =====================================================
                         */

                        $validRows[] = [
                            'CardId' => $cardId,
                            'CardKey' => $cardKey,
                            'CardValue' => $cardValue,
                            'ExpiryDate' => $expiryDate->format('Y-m-d'),
                            'CreateDate' => $createDateTime->format('Y-m-d'),
                            'CreateTime' => $createDateTime->format('H:i:s'),

                            /*
                             * 0 = Chưa mua
                             */
                            'Status' => 0,

                            'SoldUserId' => null,
                            'PendingSince' => null,
                            'PaidAt' => null,
                        ];
                    }

                    /*
                     * =========================================================
                     * 6. NẾU CÓ BẤT KỲ LỖI → KHÔNG IMPORT
                     * =========================================================
                     */

                    if (!empty($errors)) {

                        Notification::make()
                            ->title('Import thất bại')
                            ->body(
                                implode(
                                    "\n",
                                    array_slice(
                                        $errors,
                                        0,
                                        10
                                    )
                                )
                                . (
                                    count($errors) > 10
                                        ? "\n... và còn "
                                        . (
                                            count($errors) - 10
                                        )
                                        . " lỗi khác."
                                        : ''
                                )
                            )
                            ->danger()
                            ->persistent()
                            ->send();

                        return;
                    }

                    /*
                     * =========================================================
                     * 7. KHÔNG CÓ DỮ LIỆU
                     * =========================================================
                     */

                    if (empty($validRows)) {

                        Notification::make()
                            ->title('Không có dữ liệu')
                            ->warning()
                            ->send();

                        return;
                    }

                    /*
                     * =========================================================
                     * 8. IMPORT DATABASE
                     * =========================================================
                     *
                     * Transaction đảm bảo:
                     *
                     * - Thành công toàn bộ
                     * - Hoặc rollback toàn bộ
                     *
                     * =========================================================
                     */

                    DB::transaction(
                        function () use ($validRows) {

                            foreach ($validRows as $row) {
                                RechargeKey::create($row);
                            }
                        }
                    );

                    /*
                     * =========================================================
                     * 9. THÔNG BÁO THÀNH CÔNG
                     * =========================================================
                     */

                    Notification::make()
                        ->title('Import thành công')
                        ->body(
                            'Đã import '
                            . count($validRows)
                            . ' key.'
                        )
                        ->success()
                        ->send();
                }),
        ];
    }
}
