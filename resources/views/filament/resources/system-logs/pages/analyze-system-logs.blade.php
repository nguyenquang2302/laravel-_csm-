<x-filament-panels::page>

    {{-- ========================================================= --}}
    {{-- BỘ LỌC                                                    --}}
    {{-- ========================================================= --}}

    <x-filament::section heading="Bộ lọc">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- Máy --}}
            <div>
                <label class="text-sm font-medium">
                    Máy
                </label>

                <select
                    wire:model="machine"
                    class="fi-select-input mt-1 block w-full rounded-lg border-gray-300"
                >
                    <option value="">
                        Tất cả máy
                    </option>

                    @foreach($machineOptions as $value => $label)
                        <option value="{{ $value }}">
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Từ ngày --}}
            <div>
                <label class="text-sm font-medium">
                    Từ ngày
                </label>

                <input
                    type="date"
                    wire:model="fromDate"
                    class="mt-1 block w-full rounded-lg border-gray-300"
                >
            </div>

            {{-- Đến ngày --}}
            <div>
                <label class="text-sm font-medium">
                    Đến ngày
                </label>

                <input
                    type="date"
                    wire:model="toDate"
                    class="mt-1 block w-full rounded-lg border-gray-300"
                >
            </div>

        </div>

        <div class="mt-4 flex flex-wrap gap-2">

            {{-- Phân tích --}}
            <x-filament::button
                wire:click="analyze"
                icon="heroicon-o-magnifying-glass"
            >
                Phân tích lại
            </x-filament::button>

            {{-- Preview session quá giờ --}}
            <x-filament::button
                color="warning"
                wire:click="previewNormalization"
                icon="heroicon-o-clock"
            >
                Xem session quá giờ
            </x-filament::button>

        </div>

    </x-filament::section>


    {{-- ========================================================= --}}
    {{-- PREVIEW SESSION QUÁ GIỜ                                  --}}
    {{-- ========================================================= --}}

    @if($showNormalizationPreview)

        <x-filament::section
            heading="Session quá giờ cần chuẩn hóa"
            class="mt-6"
        >

            @if(empty($normalizationPlan))

                <div class="rounded-lg border border-gray-200 p-6 text-center">

                    <div class="text-gray-500">
                        Không có session nào quá giờ.
                    </div>

                    <div class="mt-1 text-sm text-gray-400">
                        Session chỉ được xem là quá giờ khi:
                        bắt đầu trước 08:00 hoặc kết thúc sau 22:00.
                    </div>

                </div>

            @else

                {{-- Thông báo --}}
                <div
                    class="mb-4 rounded-lg border border-warning-200 bg-warning-50 p-4 text-sm"
                >
                    Tìm thấy
                    <strong>{{ count($normalizationPlan) }}</strong>
                    session cần chuẩn hóa.
                </div>


                {{-- ================================================= --}}
                {{-- BẢNG PREVIEW                                      --}}
                {{-- ================================================= --}}

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead>
                            <tr class="border-b text-left">

                                <th class="whitespace-nowrap px-3 py-3">
                                    Máy
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Start ID
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Off ID
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Bắt đầu thực tế
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Kết thúc thực tế
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Lý do
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Bắt đầu mới
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Kết thúc mới
                                </th>

                                <th class="whitespace-nowrap px-3 py-3">
                                    Phút mới
                                </th>

                            </tr>
                        </thead>


                        <tbody>

                            @foreach($normalizationPlan as $item)

                                <tr class="border-b">

                                    {{-- Máy --}}
                                    <td class="whitespace-nowrap px-3 py-3 font-medium">
                                        {{ $item['machine'] }}
                                    </td>


                                    {{-- Start ID --}}
                                    <td class="whitespace-nowrap px-3 py-3">
                                        #{{ $item['start_log_id'] }}
                                    </td>


                                    {{-- Off ID --}}
                                    <td class="whitespace-nowrap px-3 py-3">
                                        #{{ $item['off_log_id'] }}
                                    </td>


                                    {{-- Bắt đầu thực tế --}}
                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ \Carbon\Carbon::parse($item['original_start'])->format('d/m/Y H:i:s') }}
                                    </td>


                                    {{-- Kết thúc thực tế --}}
                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ \Carbon\Carbon::parse($item['original_end'])->format('d/m/Y H:i:s') }}
                                    </td>


                                    {{-- Lý do --}}
                                    <td class="px-3 py-3">

                                        @if(
                                            str_contains(
                                                $item['reason'],
                                                'trước 08:00'
                                            )
                                        )

                                            <x-filament::badge color="danger">
                                                Trước 08:00
                                            </x-filament::badge>

                                        @endif


                                        @if(
                                            str_contains(
                                                $item['reason'],
                                                'sau 22:00'
                                            )
                                        )

                                            <x-filament::badge color="warning">
                                                Sau 22:00
                                            </x-filament::badge>

                                        @endif

                                    </td>


                                    {{-- Bắt đầu mới --}}
                                    <td class="whitespace-nowrap px-3 py-3">

                                        <span class="font-medium text-success-600">
                                            {{ \Carbon\Carbon::parse(
                                                $item['normalized_start_date']
                                                . ' '
                                                . $item['normalized_start_time']
                                            )->format('d/m/Y H:i:s') }}
                                        </span>

                                    </td>


                                    {{-- Kết thúc mới --}}
                                    <td class="whitespace-nowrap px-3 py-3">

                                        <span class="font-medium text-success-600">
                                            {{ \Carbon\Carbon::parse(
                                                $item['normalized_end_date']
                                                . ' '
                                                . $item['normalized_end_time']
                                            )->format('d/m/Y H:i:s') }}
                                        </span>

                                    </td>


                                    {{-- Phút mới --}}
                                    <td class="whitespace-nowrap px-3 py-3">

                                        <span class="font-medium">
                                            {{ $item['normalized_time_used'] }}
                                        </span>

                                        phút

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- ================================================= --}}
                {{-- NÚT XÁC NHẬN                                    --}}
                {{-- ================================================= --}}

                <div class="mt-6 flex flex-wrap gap-2">

                    <x-filament::button
                        color="danger"
                        wire:click="executeNormalization"
                        wire:confirm="Bạn chắc chắn muốn chuẩn hóa {{ count($normalizationPlan) }} session này?"
                        icon="heroicon-o-check"
                    >
                        Xác nhận chuẩn hóa
                    </x-filament::button>


                    <x-filament::button
                        color="gray"
                        wire:click="$set('showNormalizationPreview', false)"
                    >
                        Đóng preview
                    </x-filament::button>

                </div>

            @endif

        </x-filament::section>

    @endif


    {{-- ========================================================= --}}
    {{-- KẾT QUẢ PHÂN TÍCH                                        --}}
    {{-- ========================================================= --}}

    @if(!empty($summary))

        <x-filament::section
            heading="Tổng quan"
            class="mt-6"
        >

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                @foreach($summary as $key => $value)

                    <div class="rounded-lg border p-4">

                        <div class="text-sm text-gray-500">
                            {{ $key }}
                        </div>

                        <div class="mt-1 text-2xl font-semibold">
                            {{ $value }}
                        </div>

                    </div>

                @endforeach

            </div>

        </x-filament::section>

    @endif


    {{-- ========================================================= --}}
    {{-- CHUYỂN TRẠNG THÁI                                       --}}
    {{-- ========================================================= --}}

    @if(!empty($transitionCounts))

        <x-filament::section
            heading="Chuyển trạng thái"
            class="mt-6"
        >

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead>
                        <tr class="border-b text-left">

                            <th class="px-3 py-3">
                                Chuyển trạng thái
                            </th>

                            <th class="px-3 py-3">
                                Số lần
                            </th>

                        </tr>
                    </thead>

                    <tbody>

                        @foreach($transitionCounts as $transition => $count)

                            <tr class="border-b">

                                <td class="px-3 py-3">
                                    {{ $transition }}
                                </td>

                                <td class="px-3 py-3 font-medium">
                                    {{ $count }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </x-filament::section>

    @endif

</x-filament-panels::page>
