<x-filament-panels::page>
    <x-filament::section heading="Dữ liệu giả lập · 08:00–22:00">
        <p>Chỉ sử dụng các phiên mẫu ngày 01/01/2000. Không kết nối hoặc sửa dữ liệu CiCi Billing thật. Không dùng kết quả này làm lịch sử hay báo cáo thực tế.</p>
        <p>Dịch cả ba mốc cùng một khoảng để kiểm tra độ dài phiên ở mức micro giây. Các phiên chưa kết thúc hoặc không vừa khung được bỏ qua.</p>
    </x-filament::section>
    <x-filament::section heading="Kết quả kiểm tra">
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;text-align:left;font-size:0.875rem">
                <thead><tr>
                    @foreach (['Tình huống', 'Mốc mẫu ban đầu', 'Mốc giả lập', 'Thời lượng (giây)', 'Kết quả'] as $heading)
                        <th style="padding:.75rem;white-space:nowrap">{{ $heading }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                @foreach (\App\Support\SessionTimeExamples::rows() as $row)
                    <tr style="border-top:1px solid #8885;vertical-align:top">
                        <td style="padding:.75rem">{{ $row['name'] }}</td>
                        @foreach (['old', 'new'] as $key)
                            <td style="padding:.75rem;white-space:nowrap">
                                @if ($row[$key] !== null)
                                    @foreach (['Bắt đầu', 'Kết thúc', 'Mốc tính tiền cuối'] as $i => $label)
                                        <div>{{ $label }}: {{ $row[$key][$i] ?? '—' }}</div>
                                    @endforeach
                                @else
                                    —
                                @endif
                            </td>
                        @endforeach
                        <td style="padding:.75rem;white-space:nowrap">{{ $row['duration_us'] === null ? '—' : number_format($row['duration_us'] / 1000000, 6, '.', '') }}</td>
                        <td style="padding:.75rem">{{ $row['status'] }}
                            @if ($row['new'] !== null)
                                <div>{{ $row['duration_us'] === $row['new_duration_us'] ? 'Thời lượng không đổi' : 'Lỗi thời lượng' }}</div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
