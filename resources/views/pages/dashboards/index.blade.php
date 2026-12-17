<x-default-layout>
    {{-- @role('employee') --}}
        @php
            $employeeData = \App\Models\Employee::where('user_id', auth()->user()->id)->first();
            if ($employeeData) {
                $employeeID = $employeeData->id;
                $employeeCode = $employeeData->employee_code;
                $employeeName = $employeeData->employee_name;
                $employeeBranch = $employeeData->branch_id;
                $employeePhoto = $employeeData->photo;
            } else {
                $employeeID = null;
                $employeeCode = null;
                $employeeName = null;
                $employeeBranch = null;
                $employeePhoto = null;
            }
        @endphp

        {{-- @include('pages.dashboards.employee', ['chartData' => json_encode($chartData)]) --}}
        {{-- @include('pages/dashboards/employee') --}}
    {{-- @else --}}
    @php
    $today      = now()->toDateString();
    $monthStart = now()->startOfMonth()->toDateString();
    $monthEnd   = now()->endOfMonth()->toDateString();
    $tomorrow   = now()->addDay()->toDateString();

    // ===== ROOM =====
    $total_room = \App\Models\Room::where('status', 1)->count();

    $countAvailable = function ($date) {
        return collect(DB::select('CALL sp_GetBookingCheck_2(?, ?)', [$date, $date]))
            ->where('is_booked', 'Available')
            ->count();
    };
    $todayAvailableRoomCount    = $countAvailable($today);
    $tomorrowAvailableRoomCount = $countAvailable($tomorrow);

    // ===== CUSTOMER =====
    $coustomerCount = \App\Models\Customer::where('status', 1)->count();

    // ===== BOOKING STATS (Finance Report-এর মতোই booking ধরে হিসাব) =====
    $bookingStats = function ($from = null, $to = null) {
        $payments = DB::table('payment_details')
            ->select('booking_no', DB::raw('SUM(amount) as paid_amount'))
            ->groupBy('booking_no');

        $q = DB::table('bookings as b')
            ->leftJoinSub($payments, 'p', 'b.booking_no', '=', 'p.booking_no')
            ->where('b.status', 1);

        if ($from) $q->whereDate('b.created_at', '>=', $from);
        if ($to)   $q->whereDate('b.created_at', '<=', $to);

        $rows = $q->groupBy('b.booking_no', 'p.paid_amount')
            ->select(
                'b.booking_no',
                DB::raw('SUM(b.total_amount) as total_amount'),
                DB::raw('IFNULL(p.paid_amount, 0) as paid_amount')
            )
            ->get();

        $total = (float) $rows->sum('total_amount');
        $paid  = (float) $rows->sum('paid_amount');

        return [
            'count' => $rows->count(),
            'total' => $total,
            'paid'  => $paid,
            'due'   => (float) $rows->sum(fn ($r) => max($r->total_amount - $r->paid_amount, 0)),
            'rate'  => $total > 0 ? min(round($paid / $total * 100), 100) : 0,
        ];
    };

    // ===== EXPENSE =====
    $expenseBetween = function ($from = null, $to = null) {
        $q = DB::table('finance_transactions')
            ->where('status', 0)
            ->where('type', 'CP')
            ->where('balance_type', 'Dr');
        if ($from) $q->whereDate('transaction_date', '>=', $from);
        if ($to)   $q->whereDate('transaction_date', '<=', $to);
        return (float) $q->sum('amount');
    };

    $todayStat = $bookingStats($today, $today);
    $monthStat = $bookingStats($monthStart, $monthEnd);
    $allStat   = $bookingStats();

    $todayExpense     = $expenseBetween($today, $today);
    $thisMonthExpense = $expenseBetween($monthStart, $monthEnd);
    $totalExpense     = $expenseBetween();

    $totalIncome = $allStat['paid'];
    $net         = $totalIncome - $totalExpense;
    $totalProfit = max($net, 0);
    $totalLoss   = max(-$net, 0);


    // ===== Hero dropdown filter =====
    $range  = request('range', 'all');
    $ranges = ['all' => 'All time', 'today' => 'Today', 'month' => 'This month', 'year' => 'This year'];
    [$rf, $rt] = match ($range) {
        'today' => [$today, $today],
        'month' => [$monthStart, $monthEnd],
        'year'  => [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()],
        default => [null, null],
    };
    $topStat = $bookingStats($rf, $rt);
    $topExp  = $expenseBetween($rf, $rt);

    // Icon helper: 'svg:up' / 'svg:down' = built-in trend arrows, anything else = icon class
    $icon = function ($i) {
        if ($i === 'svg:up') {
            return '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16l6-6 4 4 6-7"/><path d="M15 7h5v5"/></svg>';
        }
        if ($i === 'svg:down') {
            return '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8l6 6 4-4 6 7"/><path d="M15 17h5v-5"/></svg>';
        }
        return '<i class="' . e($i) . '"></i>';
    };

    // ৬টা card-এর ডেটা: [label, amount, tone, icon, sub, trend]
    // Profit / Loss = Total Income (paid) - Total Expense
    $cardSet = function ($s, $exp) {
        $net    = round($s['paid'] - $exp, 2);
        $isLoss = $net < 0;

        if ($isLoss) {
            $sub = 'Expense exceeds income';
        } elseif ($net > 0 && $s['paid'] > 0) {
            $sub = 'Margin ' . round($net / $s['paid'] * 100) . '%';
        } else {
            $sub = null;
        }

        return [
            ['Booking Amount', $s['total'], 'blue',   'ki-outline ki-home-2',      $s['count'] . ' bookings'],
            ['Paid Amount',    $s['paid'],  'green',  'ki-outline ki-wallet',      null],
            ['Due Amount',     $s['due'],   'amber',  'ki-outline ki-time',        null],
            ['Total Income',   $s['paid'],  'purple', 'ki-outline ki-chart-simple', null],
            ['Total Expense',  $exp,        'red',    'ki-outline ki-basket',      null],
            [
                $isLoss ? 'Net Loss' : 'Net Profit',
                abs($net),
                $isLoss ? 'loss' : 'profit',
                $isLoss ? 'svg:down' : 'svg:up',
                $sub,
                $isLoss ? 'down' : 'up',
            ],
        ];
    };

    $panels = [
        ['Monthly Summary', now()->format('F Y'),   'ki-outline ki-calendar', $cardSet($monthStat, $thisMonthExpense), $monthStat],
        ['Today Summary',   now()->format('d M Y'), 'ki-outline ki-time',     $cardSet($todayStat, $todayExpense),     $todayStat],
    ];

    $pct = fn ($n) => $total_room > 0 ? round($n / $total_room * 100) : 0;
@endphp





<style>
    /* =====================================================================
       Business Overview - dark navy theme
       Fit-to-screen layout: the wrapper is exactly as tall as the visible area
       (set by the script at the bottom) and every size scales with the viewport.
       Below 992px wide it falls back to a normal flowing page.
       ===================================================================== */
    .bo-wrap {
        --bo-gap: clamp(8px, 1.3vh, 16px);
        box-sizing: border-box;
        height: var(--bo-h, calc(100vh - 150px));
        min-height: 520px;
        display: grid;
        grid-template-rows: auto minmax(0, .85fr) minmax(0, 1.6fr) auto;
        gap: var(--bo-gap);
        padding: clamp(10px, 1.6vh, 20px);
        border-radius: 18px;
        overflow: hidden;
        color: #e5ecff;
        background: radial-gradient(1200px 500px at 10% -10%, #14305e 0%, #0a1226 55%, #070d1c 100%);
    }

    /* Tone palette: --rgb = glow/border/gradient colour, --txt = value text colour */
    .t-blue   { --rgb: 59,130,246;  --txt: #ffffff; }
    .t-green  { --rgb: 16,185,129;  --txt: #6ee7c4; }
    .t-amber  { --rgb: 245,158,11;  --txt: #fbbf24; }
    .t-purple { --rgb: 139,92,246;  --txt: #c4b5fd; }
    .t-red    { --rgb: 244,63,94;   --txt: #fb7185; }
    .t-profit { --rgb: 16,185,129;  --txt: #6ee7c4; }
    .t-loss   { --rgb: 244,63,94;   --txt: #fb7185; }

    /* shared icon bubble (gradient circle, white icon) */
    .bo-ico {
        flex: 0 0 auto; width: clamp(24px, 4vh, 44px); height: clamp(24px, 4vh, 44px);
        border-radius: 50%; font-size: clamp(12px, 2vh, 20px); color: #fff;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, rgba(var(--rgb, 59,130,246), 1), rgba(var(--rgb, 59,130,246), .55));
        box-shadow: 0 6px 18px rgba(var(--rgb, 59,130,246), .5);
        position: relative; z-index: 1;
    }

    /* ---------- Hero ---------- */
    .bo-hero {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        padding: clamp(8px, 1.4vh, 18px) clamp(14px, 1.6vw, 24px);
        border-radius: 16px; border: 1px solid rgba(120,160,255,.25);
        background-color: #12305a;
        background-image: linear-gradient(90deg, rgba(8,16,40,.88) 0%, rgba(8,16,40,.35) 100%),
                          url('{{ asset('assets/media/dashboard-bg.jpg') }}');
        background-size: cover; background-position: center;
    }
    .bo-hero-l { display: flex; align-items: center; gap: clamp(10px, 1.2vw, 16px); min-width: 0; }
    .bo-hero-ico {
        flex: 0 0 auto; width: clamp(36px, 5.4vh, 58px); height: clamp(36px, 5.4vh, 58px);
        border-radius: 16px; font-size: clamp(18px, 2.8vh, 28px); color: #fff;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 8px 24px rgba(59,130,246,.5);
    }
    .bo-hero h2 { margin: 0; color: #fff; font-size: clamp(16px, 2.8vh, 24px); font-weight: 700; line-height: 1.15; }
    .bo-hero p  { margin: 2px 0 0; color: #b6c4e6; font-size: clamp(11px, 1.7vh, 14px); }
    .bo-select {
        background: rgba(10,18,40,.65); color: #fff; border: 1px solid rgba(255,255,255,.2);
        border-radius: 10px; padding: clamp(6px, 1vh, 9px) 14px; font-size: 13px; font-weight: 600; outline: none;
        transition: border-color .15s, box-shadow .15s;
    }
    .bo-select option { color: #111; }
    .bo-select:focus { border-color: #7aa7ff; box-shadow: 0 0 0 4px rgba(59,130,246,.25); }

    /* ---------- KPI cards (6) ---------- */
    .bo-grid6 { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: var(--bo-gap); min-height: 0; }
    .bo-kpi {
        position: relative; overflow: hidden; min-height: 0; min-width: 0;
        display: flex; flex-direction: column; justify-content: center; gap: clamp(2px, .6vh, 8px);
        padding: clamp(8px, 1.4vh, 16px) clamp(10px, 1vw, 16px);
        border-radius: 16px; border: 1px solid rgba(var(--rgb), .55);
        background: linear-gradient(135deg, rgba(var(--rgb), .30), rgba(var(--rgb), .06) 70%);
        box-shadow: 0 0 22px rgba(var(--rgb), .15), inset 0 1px 0 rgba(255,255,255,.08);
        transition: transform .25s ease, box-shadow .25s ease;
        container-type: inline-size;
    }
    .bo-kpi:hover { transform: translateY(-3px); box-shadow: 0 0 30px rgba(var(--rgb), .35); }
    .bo-kpi-top { position: relative; z-index: 1; display: flex; align-items: center; gap: clamp(6px, .6vw, 10px); min-width: 0; }
    .bo-lbl {
        font-size: clamp(9.5px, min(.75vw, 1.7vh), 12px);
        font-size: clamp(9.5px, min(6cqw, 1.8vh), 12.5px);
        font-weight: 600; letter-spacing: .6px; text-transform: uppercase; color: #d3dcf5; line-height: 1.2;
        min-width: 0; overflow: hidden;
        display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2;
    }
    .bo-val {
        position: relative; z-index: 1;
        font-size: clamp(13px, min(1.1vw, 3.2vh), 24px);
        font-size: clamp(13px, min(9cqw, 3.4vh), 28px);
        font-weight: 800; color: var(--txt); font-variant-numeric: tabular-nums;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .bo-sub {
        position: relative; z-index: 1; align-self: flex-start; max-width: 100%;
        font-size: clamp(9.5px, 1.5vh, 12px); font-weight: 600; color: #c5d0ee;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .bo-wave { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 40%; z-index: 0; pointer-events: none; }

    /* ---------- Panels (Monthly + Today) ---------- */
    .bo-grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--bo-gap); min-height: 0; }
    .bo-panel {
        display: flex; flex-direction: column; min-height: 0; min-width: 0;
        padding: clamp(10px, 1.6vh, 18px); border-radius: 16px; border: 1px solid rgba(120,160,255,.22);
        background: linear-gradient(180deg, rgba(20,34,70,.75), rgba(10,18,40,.75));
    }
    .bo-ph { display: flex; align-items: center; justify-content: space-between; margin-bottom: clamp(6px, 1.2vh, 14px); flex: 0 0 auto; }
    .bo-ph-l { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .bo-ph-ico {
        flex: 0 0 auto; width: clamp(28px, 4.6vh, 40px); height: clamp(28px, 4.6vh, 40px); border-radius: 50%;
        font-size: clamp(14px, 2.2vh, 20px); color: #7aa7ff;
        display: flex; align-items: center; justify-content: center;
        background: rgba(59,130,246,.18); border: 1px solid rgba(59,130,246,.4);
    }
    .bo-ph h3 { margin: 0; font-size: clamp(13px, 2vh, 16px); font-weight: 700; color: #fff; }
    .bo-ph small { color: #93a5cc; font-size: clamp(10px, 1.5vh, 12px); }
    .bo-bars { display: flex; align-items: flex-end; gap: 4px; height: clamp(18px, 3.6vh, 34px); opacity: .55; }
    .bo-bars i { width: 6px; border-radius: 3px; background: #3b5bdb; display: block; }

    .bo-mini-grid {
        flex: 1 1 0; min-height: 0;
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: repeat(2, minmax(0, 1fr));
        gap: clamp(6px, 1vh, 10px);
    }
    .bo-mini {
        min-height: 0; min-width: 0; overflow: hidden;
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: clamp(1px, .5vh, 6px);
        text-align: center; padding: 4px 6px; border-radius: 12px;
        border: 1px solid rgba(var(--rgb), .4);
        background: linear-gradient(180deg, rgba(var(--rgb), .20), rgba(var(--rgb), .04));
        transition: transform .2s ease;
        container-type: inline-size;
    }
    .bo-mini:hover { transform: translateY(-1px); }
    .bo-mini .bo-ico { width: clamp(20px, 3.6vh, 34px); height: clamp(20px, 3.6vh, 34px); font-size: clamp(10px, 1.8vh, 16px); }
    .bo-mini .m-lbl { font-size: clamp(9.5px, 1.55vh, 11.5px); line-height: 1.2; color: #d3dcf5; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bo-mini .m-val { font-size: clamp(11px, min(.9vw, 2.3vh), 15px); font-size: clamp(11px, min(9cqw, 2.4vh), 17px); font-weight: 800; color: var(--txt); font-variant-numeric: tabular-nums; white-space: nowrap; max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
    .bo-mini .m-sub { font-size: clamp(9px, 1.3vh, 10.5px); color: #9fb0d6; white-space: nowrap; max-width: 100%; overflow: hidden; text-overflow: ellipsis; }

    /* ---------- Bottom strip ---------- */
    .bo-strip {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0;
        padding: clamp(8px, 1.4vh, 18px) 6px; border-radius: 16px; border: 1px solid rgba(120,160,255,.3);
        background: linear-gradient(100deg, #3b2f9e 0%, #1d3f8f 50%, #0f766e 100%);
    }
    .bo-strip-item {
        display: flex; align-items: center; gap: clamp(8px, 1vw, 14px); padding: 2px clamp(10px, 1.4vw, 22px);
        border-right: 1px solid rgba(255,255,255,.15); min-width: 0;
    }
    .bo-strip-item:last-child { border-right: 0; }
    .bo-strip .bo-ico {
        width: clamp(30px, 5.2vh, 52px); height: clamp(30px, 5.2vh, 52px); font-size: clamp(14px, 2.4vh, 24px);
        background: rgba(255,255,255,.14); box-shadow: none; border: 1px solid rgba(255,255,255,.3);
    }
    .bo-strip .s-lbl { font-size: clamp(10.5px, 1.7vh, 13px); color: #dbe5ff; white-space: nowrap; }
    .bo-strip .s-val { font-size: clamp(15px, 3vh, 24px); font-weight: 800; color: #fff; display: flex; align-items: center; gap: 10px; white-space: nowrap; line-height: 1.15; font-variant-numeric: tabular-nums; }
    .bo-pill { font-size: clamp(10px, 1.5vh, 12px); font-weight: 700; color: #6ee7b7; background: rgba(16,185,129,.22); border: 1px solid rgba(16,185,129,.5); border-radius: 999px; padding: 2px 10px; }

    /* ---------- Narrower / shorter screens ---------- */
    @media (min-width: 992px) and (max-width: 1279px) {
        .bo-wrap  { grid-template-rows: auto minmax(0, 1.3fr) minmax(0, 1.5fr) auto; }
        .bo-grid6 { grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-height: 740px) and (min-width: 992px) {
        .bo-mini .bo-ico, .bo-kpi .bo-ico { display: none; }
        .bo-bars { display: none; }
    }

    /* ---------- Phones / tablets: normal flowing page ---------- */
    @media (max-width: 991px) {
        .bo-wrap { display: flex; flex-direction: column; height: auto; min-height: 0; overflow: visible; }
        .bo-grid6 { grid-template-columns: repeat(2, minmax(0, 1fr)); grid-template-rows: none; }
        .bo-kpi { min-height: 96px; }
        .bo-grid2 { grid-template-columns: 1fr; }
        .bo-mini { padding: 10px 6px; }
        .bo-mini-grid { grid-template-rows: none; }
        .bo-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); row-gap: 14px; }
        .bo-strip-item { border-right: 0; }
    }
    @media (max-width: 480px) {
        .bo-grid6 { grid-template-columns: 1fr; }
        .bo-strip { grid-template-columns: 1fr; }
    }
</style>

<div class="bo-wrap" id="boWrap">

    {{-- ========== TODAY AT THE RESORT (operations) ========== --}}
    @php
        $opsBase = fn () => DB::table('bookings')->where('status', 1)->where('Booking_status', '!=', 2);
        $arrivals   = $opsBase()->whereDate('check_in_date', $today)->count();
        $departures = $opsBase()->whereDate('check_out_date', $today)->count();
        $inHouse    = $opsBase()->whereDate('check_in_date', '<=', $today)->whereDate('check_out_date', '>=', $today)->count();
        $pendingApp = DB::table('bookings')->where('status', 1)->where('Booking_status', 0)->distinct()->count('booking_no');
        $opsCards = [
            ['Arrivals today', $arrivals, 'ki-entrance-right', route('booking.index')],
            ['Departures today', $departures, 'ki-exit-right', route('booking.index')],
            ['Rooms occupied', $inHouse . ' / ' . $total_room, 'ki-home-2', route('booking.index')],
            ['Pending approval', $pendingApp, 'ki-time', route('booking.index')],
        ];
    @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:18px">
        @foreach ($opsCards as [$label, $val, $ico, $href])
            <a href="{{ $href }}" class="card" style="text-decoration:none;border-radius:14px">
                <div class="card-body d-flex align-items-center gap-4 py-5">
                    <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center" style="width:48px;height:48px"><i class="ki-outline {{ $ico }} fs-2 text-primary"></i></div>
                    <div><div class="fs-2 fw-bold text-gray-900">{{ $val }}</div><div class="text-muted fs-7">{{ $label }}</div></div>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ========== HERO ========== --}}
    <div class="bo-hero">
        <div class="bo-hero-l">
            <div class="bo-hero-ico"><i class="ki-outline ki-chart-simple"></i></div>
            <div>
                <h2>Business Overview</h2>
                <p>Your performance at a glance</p>
            </div>
        </div>
        <form method="GET">
            <select name="range" class="bo-select" onchange="this.form.submit()">
                @foreach($ranges as $k => $label)
                    <option value="{{ $k }}" @selected($range === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- ========== TOP 6 KPI ========== --}}
    <div class="bo-grid6">
        @foreach($cardSet($topStat, $topExp) as $c)
            @php
                $wave = (($c[5] ?? 'up') === 'down')
                    ? 'M0 8 C30 12 40 28 70 20 S120 14 150 30 S185 40 200 44'
                    : 'M0 42 C30 40 40 22 70 30 S120 38 150 20 S185 10 200 6';
                $kpiVal = number_format($c[1], 2) . ' ৳';
            @endphp
            <div class="bo-kpi t-{{ $c[2] }}" title="{{ $c[0] }}: {{ $kpiVal }}">
                <div class="bo-kpi-top">
                    <div class="bo-ico">{!! $icon($c[3]) !!}</div>
                    <div class="bo-lbl">{{ $c[0] }}</div>
                </div>
                <div class="bo-val">{{ $kpiVal }}</div>
                @if($c[4]) <div class="bo-sub">{{ $c[4] }}</div> @endif
                <svg class="bo-wave" viewBox="0 0 200 50" preserveAspectRatio="none">
                    <path d="{{ $wave }} L200 50 L0 50 Z" fill="rgba(var(--rgb), .18)"/>
                    <path d="{{ $wave }}" fill="none" stroke="rgb(var(--rgb))" stroke-width="2" vector-effect="non-scaling-stroke"/>
                </svg>
            </div>
        @endforeach
    </div>

    {{-- ========== MONTHLY + TODAY ========== --}}
    <div class="bo-grid2">
        @foreach($panels as $p)
            <div class="bo-panel">
                <div class="bo-ph">
                    <div class="bo-ph-l">
                        <div class="bo-ph-ico"><i class="{{ $p[2] }}"></i></div>
                        <div>
                            <h3>{{ $p[0] }}</h3>
                            <small>{{ $p[1] }}</small>
                        </div>
                    </div>
                    <div class="bo-bars">
                        <i style="height:30%"></i><i style="height:40%"></i><i style="height:55%"></i>
                        <i style="height:50%"></i><i style="height:75%"></i><i style="height:100%"></i>
                    </div>
                </div>

                <div class="bo-mini-grid">
                    @foreach($p[3] as $c)
                        @php $miniVal = number_format($c[1], 2) . ' ৳'; @endphp
                        <div class="bo-mini t-{{ $c[2] }}" title="{{ $c[0] }}: {{ $miniVal }}">
                            <div class="bo-ico">{!! $icon($c[3]) !!}</div>
                            <div class="m-lbl">{{ $c[0] }}</div>
                            <div class="m-val">{{ $miniVal }}</div>
                            @if($c[4]) <div class="m-sub">{{ $c[4] }}</div> @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- ========== BOTTOM STRIP ========== --}}
    <div class="bo-strip">
        <div class="bo-strip-item">
            <div class="bo-ico"><i class="ki-outline ki-profile-user"></i></div>
            <div>
                <div class="s-lbl">Customers</div>
                <div class="s-val">{{ number_format($coustomerCount) }}</div>
            </div>
        </div>
        <div class="bo-strip-item">
            <div class="bo-ico"><i class="ki-outline ki-home-2"></i></div>
            <div>
                <div class="s-lbl">Total Rooms</div>
                <div class="s-val">{{ number_format($total_room) }}</div>
            </div>
        </div>
        <div class="bo-strip-item">
            <div class="bo-ico"><i class="ki-outline ki-calendar-tick"></i></div>
            <div>
                <div class="s-lbl">Available Today</div>
                <div class="s-val">{{ $todayAvailableRoomCount }} / {{ $total_room }}
                    <span class="bo-pill">{{ $pct($todayAvailableRoomCount) }}%</span>
                </div>
            </div>
        </div>
        <div class="bo-strip-item">
            <div class="bo-ico"><i class="ki-outline ki-calendar-add"></i></div>
            <div>
                <div class="s-lbl">Available Tomorrow</div>
                <div class="s-val">{{ $tomorrowAvailableRoomCount }} / {{ $total_room }}
                    <span class="bo-pill">{{ $pct($tomorrowAvailableRoomCount) }}%</span>
                </div>
            </div>
        </div>
    </div>

</div>
</x-default-layout>

<script>
    /* Make the dashboard exactly as tall as the visible screen (desktop only),
       so everything is visible without scrolling. Re-runs on resize. */
    (function () {
        var wrap = document.getElementById('boWrap');
        if (!wrap) return;
        var root = document.documentElement;
        var MIN_H = 520, BOTTOM_GAP = 12;

        function fit() {
            if (window.innerWidth < 992) {
                wrap.style.removeProperty('--bo-h');
                root.classList.remove('bo-noscroll');
                return;
            }
            var top = wrap.getBoundingClientRect().top + (window.pageYOffset || 0);
            var avail = Math.floor(window.innerHeight - top - BOTTOM_GAP);

            if (avail >= MIN_H) {
                wrap.style.setProperty('--bo-h', avail + 'px');
                root.classList.add('bo-noscroll');
            } else {
                wrap.style.setProperty('--bo-h', MIN_H + 'px');
                root.classList.remove('bo-noscroll');
            }
        }

        var st = document.createElement('style');
        st.textContent = 'html.bo-noscroll, html.bo-noscroll body { overflow: hidden !important; }';
        document.head.appendChild(st);

        fit();
        window.addEventListener('resize', fit);
        window.addEventListener('load', fit);
    })();
</script>