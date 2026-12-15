<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Details Report</title>
    <style>
        @page { margin: 30px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }

        h1 { font-size: 18px; margin: 0 0 4px; text-align: center; }
        .meta { text-align: center; font-size: 10px; color: #666; margin-bottom: 14px; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 7px 5px; border: 1px solid #999; background: #f0f0f0;
             font-size: 9px; text-transform: uppercase; text-align: left; }
        td { padding: 6px 5px; border: 1px solid #bbb; vertical-align: middle; }
        tr.first td { border-top: 1.5px solid #666; }

        .c { text-align: center; }
        .r { text-align: right; }
        .b { font-weight: bold; }

        tfoot td { font-weight: bold; background: #f0f0f0; border-top: 1.5px solid #666; }

        .words { margin-top: 12px; font-size: 10.5px; }
        .footer { margin-top: 10px; text-align: right; font-size: 8.5px; color: #888; }
    </style>
</head>
<body>
    <h1>Booking Details Report</h1>

    <div class="meta">
        {{ \Carbon\Carbon::parse($from)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        &nbsp;|&nbsp; Total Bookings: {{ count($bookings) }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="c">SL</th>
                <th>Booking No</th>
                <th>Room</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th class="c">Days</th>
                <th class="r">Room Amount</th>
                <!-- <th class="c">Total Days</th> -->
                <th class="r">Total (BDT)</th>
                <th class="r">Paid (BDT)</th>
                <th class="r">Due (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                @php $span = $booking->rooms->count(); @endphp

                @foreach($booking->rooms as $i => $room)
                    <tr class="{{ $i === 0 ? 'first' : '' }}">
                        @if($i === 0)
                            <td rowspan="{{ $span }}" class="c">{{ $loop->parent->iteration }}</td>
                            <td rowspan="{{ $span }}" class="b">{{ $booking->booking_no }}</td>
                        @endif

                        <td>{{ $room->room_number }}</td>
                        <td>{{ $room->check_in_date ? \Carbon\Carbon::parse($room->check_in_date)->format('d M Y') : '-' }}</td>
                        <td>{{ $room->check_out_date ? \Carbon\Carbon::parse($room->check_out_date)->format('d M Y') : '-' }}</td>
                        <td class="c">{{ $room->total_days }}</td>
                        <td class="r">{{ number_format($room->total_amount, 2) }}</td>

                        @if($i === 0)
                            <!-- <td rowspan="{{ $span }}" class="c b">{{ $booking->total_days }}</td> -->
                            <td rowspan="{{ $span }}" class="r b">{{ number_format($booking->total_amount, 2) }}</td>
                            <td rowspan="{{ $span }}" class="r">{{ number_format($booking->paid_amount, 2) }}</td>
                            <td rowspan="{{ $span }}" class="r">{{ number_format($booking->due_amount, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="10" class="c">No bookings found.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="r">Grand Total</td>
                <!-- <td class="c">{{ $grandDays }}</td> -->
                <td class="r">{{ number_format($grandTotal, 2) }}</td>
                <td class="r">{{ number_format($grandPaid, 2) }}</td>
                <td class="r">{{ number_format($grandDue, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="words"><b>Total in Words:</b> {{ numberToWord($grandTotal) }}</div>
    <div class="footer">Generated on {{ now()->format('d M Y, h:i A') }}</div>
</body>
</html>