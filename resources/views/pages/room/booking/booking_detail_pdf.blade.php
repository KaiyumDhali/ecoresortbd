<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Detail List</title>
    <style>
        @page { margin: 30px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 4px; text-align: center; }
        .meta { text-align: center; font-size: 10px; color: #666; margin-bottom: 14px; }

        table { width: 100%; border-collapse: collapse; }
        th { padding: 6px 5px; border: 1px solid #999; background: #f0f0f0;
             font-size: 9px; text-transform: uppercase; text-align: left; }
        td { padding: 5px; border: 1px solid #bbb; vertical-align: top; }
        .c { text-align: center; }
        .r { text-align: right; }
        .sub { font-size: 8.5px; color: #777; }

        .bk-block { margin-bottom: 14px; page-break-inside: avoid; }
        .bk-head { width: 100%; background: #e8eef7; border: 1px solid #999; border-bottom: none; }
        .bk-head td { border: none; padding: 6px 8px; }
        .sum td { border: 1px solid #bbb; text-align: right; background: #fafafa; }
        .sum .lbl { font-size: 8px; color: #777; text-transform: uppercase; display: block; }

        .grand { margin-top: 10px; }
        .grand td { font-weight: bold; background: #f0f0f0; border-top: 1.5px solid #666; }
        .words { margin-top: 12px; font-size: 10.5px; }
        .footer { margin-top: 10px; text-align: right; font-size: 8.5px; color: #888; }
    </style>
</head>
<body>
    <h1>Booking Detail List</h1>

    <div class="meta">
        {{ \Carbon\Carbon::parse($from)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        &nbsp;|&nbsp; Total Bookings: {{ count($bookings) }}
        @if($search) &nbsp;|&nbsp; Search: {{ $search }} @endif
    </div>

    @forelse($bookings as $b)
        <div class="bk-block">
            <table class="bk-head">
                <tr>
                    <td>
                        <b>{{ $loop->iteration }}. {{ $b->booking_no }}</b>
                        <span class="sub">({{ $b->booked_on }})</span>
                    </td>
                    <td>{{ $b->customer }} <span class="sub">{{ $b->mobile }}</span></td>
                    <td class="r"><b>{{ $b->status }}</b></td>
                </tr>
            </table>

            <table>
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th class="c">Nights</th>
                        <th class="r">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($b->items as $item)
                        <tr>
                            <td>{{ $item->room }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->check_in)->format('d-m-Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->check_out)->format('d-m-Y') }}</td>
                            <td class="c">{{ $item->nights }}</td>
                            <td class="r">{{ number_format($item->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <table class="sum">
                <tr>
                    <td><span class="lbl">Total</span><b>{{ number_format($b->gross, 2) }}</b></td>
                    <td><span class="lbl">Discount</span><b>{{ number_format($b->discount, 2) }}</b></td>
                    <td><span class="lbl">Net Payable</span><b>{{ number_format($b->net, 2) }}</b></td>
                    <td><span class="lbl">Paid</span><b>{{ number_format($b->paid, 2) }}</b></td>
                    <td><span class="lbl">Due</span><b>{{ number_format($b->due, 2) }}</b></td>
                </tr>
            </table>
        </div>
    @empty
        <p class="c">No bookings found.</p>
    @endforelse

    <table class="grand">
        <tr>
            <td class="r">Grand Net: {{ number_format($grandNet, 2) }}</td>
            <td class="r">Grand Paid: {{ number_format($grandPaid, 2) }}</td>
            <td class="r">Grand Due: {{ number_format($grandDue, 2) }}</td>
        </tr>
    </table>

    <div class="words"><b>Total in Words:</b> {{ numberToWord($grandNet) }}</div>
    <div class="footer">Generated on {{ now()->format('d M Y, h:i A') }}</div>
</body>
</html>