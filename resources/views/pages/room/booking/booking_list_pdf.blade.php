<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking List</title>
    <style>
        @page { margin: 30px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }

        h1 { font-size: 18px; margin: 0 0 4px; text-align: center; }
        .meta { text-align: center; font-size: 10px; color: #666; margin-bottom: 14px; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 7px 5px; border: 1px solid #999; background: #f0f0f0;
             font-size: 9px; text-transform: uppercase; text-align: left; }
        td { padding: 6px 5px; border: 1px solid #bbb; vertical-align: top; }

        .c { text-align: center; }
        .r { text-align: right; }
        .sub { font-size: 8.5px; color: #777; }

        tfoot td { font-weight: bold; background: #f0f0f0; border-top: 1.5px solid #666; }

        .words { margin-top: 12px; font-size: 10.5px; }
        .footer { margin-top: 10px; text-align: right; font-size: 8.5px; color: #888; }
    </style>
</head>
<body>
    <h1>Booking List</h1>

    <div class="meta">
        {{ \Carbon\Carbon::parse($from)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        &nbsp;|&nbsp; Total Bookings: {{ count($rows) }}
        @if($search) &nbsp;|&nbsp; Search: {{ $search }} @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="c">SL</th>
                <th>Booking</th>
                <th>Customer</th>
                <th>Rooms</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th class="r">Net Total</th>
                <th class="r">Paid</th>
                <th class="r">Due</th>
              
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>
                        {{ $row->booking_no }}
                        <div class="sub">{{ $row->booked_on }}</div>
                    </td>
                    <td>
                        {{ $row->customer }}
                        <div class="sub">{{ $row->mobile }}</div>
                    </td>
                    <td>{{ $row->rooms ?: '-' }}</td>
                    <td>{{ $row->check_in ? \Carbon\Carbon::parse($row->check_in)->format('d M Y') : '-' }}</td>
                    <td>{{ $row->check_out ? \Carbon\Carbon::parse($row->check_out)->format('d M Y') : '-' }}</td>
                    <td class="r">{{ number_format($row->net, 2) }}</td>
                    <td class="r">{{ number_format($row->paid, 2) }}</td>
                    <td class="r">{{ number_format($row->due, 2) }}</td>
                   
                </tr>
            @empty
                <tr><td colspan="10" class="c">No bookings found.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="r">Grand Total</td>
                <td class="r">{{ number_format($grandNet, 2) }}</td>
                <td class="r">{{ number_format($grandPaid, 2) }}</td>
                <td class="r">{{ number_format($grandDue, 2) }}</td>
                
            </tr>
        </tfoot>
    </table>

    <div class="words"><b>Total in Words:</b> {{ numberToWord($grandNet) }}</div>
    <div class="footer">Generated on {{ now()->format('d M Y, h:i A') }}</div>
</body>
</html>