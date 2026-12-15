<x-default-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .br-wrap { background: #f5f6fb; padding: 20px; border-radius: 12px; font-size: 13px; }
    .br-card {
        background: #fff; border-radius: 14px; padding: 20px 24px;
        box-shadow: 0 4px 18px rgba(30, 40, 90, .06); margin-bottom: 20px;
    }

    /* Filter */
    .br-filter label { font-weight: 600; font-size: 13px; color: #1b1b29; margin-bottom: 5px; }
    .br-filter .form-control {
        height: 38px; border: 1px solid #d9dde8; border-radius: 8px;
        background: #fff; font-size: 13px; color: #2b2b3c; min-width: 180px;
    }
    .btn-gen, .btn-pdf {
        height: 38px; border: 0; border-radius: 8px; color: #fff; font-weight: 600; font-size: 13px;
        padding: 0 18px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;
    }
    .btn-gen { background: #0a63f0; }
    .btn-pdf { background: #e8274b; }
    .btn-gen:hover { background: #0852c8; color: #fff; }
    .btn-pdf:hover { background: #c81e3e; color: #fff; }

    /* Title */
    .br-title { font-size: 20px; font-weight: 700; color: #111; margin: 0 0 4px; }
    .br-range { font-size: 13px; color: #5e6278; display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }

    /* Table */
    .br-table-wrap { border: 1px solid #dfe3ec; border-radius: 8px; overflow: hidden; }
    .br-table { width: 100%; border-collapse: collapse; font-size: 13px; color: #1b1b29; }
    .br-table th, .br-table td {
        padding: 10px 12px; border-right: 1px solid #e6e9f1; border-bottom: 1px solid #e6e9f1;
        vertical-align: middle; white-space: nowrap;
    }
    .br-table th:last-child, .br-table td:last-child { border-right: 0; }
    .br-table thead th {
        background: #e5e8f0; text-transform: uppercase; font-weight: 700;
        font-size: 12px; color: #1b1b29; letter-spacing: .2px;
    }
    .br-table tbody tr:last-child td { border-bottom: 0; }
    .br-table tbody tr:hover td { background: #fafbff; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }

    .booking-link { color: #0a63f0; font-weight: 600; }
    .pill-room {
        display: inline-block; background: #dfeefe; color: #1566d6; font-size: 12px;
        font-weight: 600; border-radius: 20px; padding: 3px 10px;
    }
    .badge-days {
        display: inline-flex; align-items: center; justify-content: center;
        width: 26px; height: 26px; border-radius: 50%; font-size: 12px;
        background: #dcebfc; color: #1566d6; font-weight: 600;
    }
    .amt-paid { color: #0b8a2b; font-weight: 600; }
    .amt-due  { color: #e0203f; font-weight: 600; }
    .pill-zero {
        display: inline-block; background: #f1f2f6; color: #6b7280; font-size: 12px;
        border-radius: 20px; padding: 2px 10px; font-weight: 500;
    }
    .pill-status { display: inline-block; border-radius: 20px; padding: 3px 12px; font-size: 12px; font-weight: 600; }
    .st-paid    { background: #c9f3d4; color: #0a7a2f; }
    .st-partial { background: #ffe8bd; color: #e07b00; }
    .st-unpaid  { background: #fcd5dc; color: #e0203f; }

    .br-table tfoot td {
        background: #e8f3ff; font-weight: 700; font-size: 13px;
        border-top: 2px solid #1a73e8; border-bottom: 0;
    }

    .br-table tr.bk-first td { border-top: 2px solid #cfd5e3; }
.br-table tbody tr:first-child td { border-top: 0; }
    /* In words */
    .br-words {
        margin-top: 20px; background: #f1ebff; border: 1px solid #d9ccf7;
        border-left: 6px solid #8a5cf0; border-radius: 8px; padding: 12px 18px;
        color: #2a0f5c; font-size: 13px;
    }
    .br-words b { font-weight: 700; }
    .br-words i { color: #3b2a63; }

    .br-empty { text-align: center; padding: 50px 0; }
</style>

    <div class="br-wrap">

        {{-- Filter --}}
        <div class="br-card br-filter">
            <form method="GET" action="{{ route('bookingDetails.reports') }}"
                  class="d-flex flex-wrap align-items-end gap-4">
                <div>
                    <label class="d-block">From Date</label>
                    <input type="date" name="from_date" value="{{ $from ?? '' }}" class="form-control" required>
                </div>

                <div>
                    <label class="d-block">To Date</label>
                    <input type="date" name="to_date" value="{{ $to ?? '' }}" class="form-control" required>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn-gen">
                        <i class="bi bi-search"></i> Generate Report
                    </button>

                    @if(count($bookings))
                        <a href="{{ route('bookingDetails.reports.pdf', ['from_date' => $from, 'to_date' => $to]) }}"
                           class="btn-pdf" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if(count($bookings))
            <div class="br-card">
                <h1 class="br-title">Booking Details Report</h1>
                <div class="br-range">
                    <i class="bi bi-calendar3"></i>
                    {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
                    &mdash;
                    {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
                </div>

                <div class="br-table-wrap table-responsive">
                    <table class="br-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Booking No</th>
            <th>Room</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th class="text-center">Days</th>
            <th class="text-right">Room Amount</th>
            <!-- <th class="text-center">Total Days</th> -->
            <th class="text-right">Total (BDT)</th>
            <th class="text-right">Paid (BDT)</th>
            <th class="text-right">Due (BDT)</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $booking)
            @php
                $span = $booking->rooms->count();
                if ($booking->due_amount <= 0) {
                    $stText = 'Paid';    $stClass = 'st-paid';
                } elseif ($booking->paid_amount > 0) {
                    $stText = 'Partial'; $stClass = 'st-partial';
                } else {
                    $stText = 'Unpaid';  $stClass = 'st-unpaid';
                }
            @endphp

            @foreach($booking->rooms as $i => $room)
                <tr class="{{ $i === 0 ? 'bk-first' : '' }}">
                    @if($i === 0)
                        <td rowspan="{{ $span }}">{{ $loop->parent->iteration }}</td>
                        <td rowspan="{{ $span }}"><span class="booking-link">{{ $booking->booking_no }}</span></td>
                    @endif

                    <td><span class="pill-room">{{ $room->room_number }}</span></td>
                    <td>{{ $room->check_in_date ? \Carbon\Carbon::parse($room->check_in_date)->format('d M Y') : '-' }}</td>
                    <td>{{ $room->check_out_date ? \Carbon\Carbon::parse($room->check_out_date)->format('d M Y') : '-' }}</td>
                    <td class="text-center"><span class="badge-days">{{ $room->total_days }}</span></td>
                    <td class="text-right">{{ number_format($room->total_amount, 2) }}</td>

                    @if($i === 0)
                        <!-- <td rowspan="{{ $span }}" class="text-center fw-bold">{{ $booking->total_days }}</td> -->
                        <td rowspan="{{ $span }}" class="text-right fw-bold">{{ number_format($booking->total_amount, 2) }}</td>
                        <td rowspan="{{ $span }}" class="text-right">
                            @if($booking->paid_amount > 0)
                                <span class="amt-paid">{{ number_format($booking->paid_amount, 2) }}</span>
                            @else
                                <span class="pill-zero">0.00</span>
                            @endif
                        </td>
                        <td rowspan="{{ $span }}" class="text-right">
                            @if($booking->due_amount > 0)
                                <span class="amt-due">{{ number_format($booking->due_amount, 2) }}</span>
                            @else
                                <span class="pill-zero">0.00</span>
                            @endif
                        </td>
                        <td rowspan="{{ $span }}" class="text-center">
                            <span class="pill-status {{ $stClass }}">{{ $stText }}</span>
                        </td>
                    @endif
                </tr>
            @endforeach
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <td colspan="7" class="text-right text-uppercase">Grand Total</td>
            <!-- <td class="text-center">{{ $grandDays }}</td> -->
            <td class="text-right">{{ number_format($grandTotal, 2) }}</td>
            <td class="text-right amt-paid">{{ number_format($grandPaid, 2) }}</td>
            <td class="text-right amt-due">{{ number_format($grandDue, 2) }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>
                </div>

                <div class="br-words">
                    <b>Total in Words:</b> <i>{{ numberToWord($grandTotal) }}</i>
                </div>
            </div>
        @else
            <div class="br-card br-empty">
                <div style="font-size:48px">📭</div>
                <h4 class="mt-3">No bookings found</h4>
                <p class="text-muted mb-0">
                    {{ \Carbon\Carbon::parse($from)->format('d M Y') }} theke
                    {{ \Carbon\Carbon::parse($to)->format('d M Y') }} porjonto kono booking nai.
                </p>
            </div>
        @endif
    </div>
</x-default-layout>