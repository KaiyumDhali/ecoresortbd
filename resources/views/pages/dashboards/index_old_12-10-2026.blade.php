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

    // ===== INCOME (payment একবারই যোগ হবে, রুম সংখ্যায় গুণ হবে না) =====
    $incomeBetween = function ($from = null, $to = null) {
        return (float) DB::table('payment_details as p')
            ->whereIn('p.booking_no', function ($sub) use ($from, $to) {
                $sub->select('booking_no')
                    ->from('bookings')
                    ->where('status', 1);
                if ($from) $sub->whereDate('check_in_date', '>=', $from);
                if ($to)   $sub->whereDate('check_in_date', '<=', $to);
            })
            ->sum('p.amount');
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

    $todayIncome     = $incomeBetween($today, $today);
    $thisMonthIncome = $incomeBetween($monthStart, $monthEnd);
    $totalIncome     = $incomeBetween();

    $todayExpense     = $expenseBetween($today, $today);
    $thisMonthExpense = $expenseBetween($monthStart, $monthEnd);
    $totalExpense     = $expenseBetween();

    // ===== PROFIT / LOSS =====
    $net         = $totalIncome - $totalExpense;
    $totalProfit = max($net, 0);
    $totalLoss   = max(-$net, 0);
@endphp





    

        <!--begin::Row-->
        <div class="row g-5 g-xl-8">
            <div class="col-md-12">

    <!-- Summary Wrapper -->
    <div class="card"
         style="
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
         ">

        <!-- Header -->
        <div class="text-center py-2"
             style="border-bottom: 1px solid #e5e7eb;">
            <div class="fs-1 fw-bold text-dark">
                Total Summary
            </div>
        </div>

        <!-- Content -->
        <div class="card-body py-4">
            <div class="row justify-content-center g-4">

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/totalincome')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/total_expense')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/total_profit')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/total_loss')
                </div>

            </div>
        </div>

    </div>

</div>

            <div class="col-md-12 py-1">

    <div class="card"
         style="
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
         ">

        <div class="card-body px-5 py-2">

            <div class="row">

                <!-- Monthly Summary -->
                <div class="col-md-6">

                    <div class="text-center mb-4"
                         style="border-bottom: 1px solid #e5e7eb;">
                        <div class="fs-1 fw-bold text-dark pb-3">
                            Monthly Summary
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-4 py-4">
                        <div class="col-6">
                            @include('partials/widgets/cards/thismonthincome')
                        </div>
                        <div class="col-6">
                            @include('partials/widgets/cards/this_month_expense')
                        </div>
                    </div>

                </div>

                <!-- Vertical Divider -->
                <div class="d-none d-md-block col-md-1 px-0">
                    <div style="height: 100%; width: 1px; background-color: #e5e7eb; margin: auto;"></div>
                </div>

                <!-- Today Summary -->
                <div class="col-md-5">

                    <div class="text-center mb-4"
                         style="border-bottom: 1px solid #e5e7eb;">
                        <div class="fs-1 fw-bold text-dark pb-3">
                            Today Summary
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-4 py-4">
                        <div class="col-6">
                            @include('partials/widgets/cards/today_income')
                        </div>
                        <div class="col-6">
                            @include('partials/widgets/cards/today_expense')
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

           
           
           
           <div class="col-md-12 py-1">

    <div class="card"
         style="
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
         ">

        <!-- Header -->
        <div class="text-center py-2"
             style="border-bottom: 1px solid #e5e7eb;">
            <div class="fs-1 fw-bold text-dark">
                Others Information
            </div>
        </div>

        <!-- Content -->
        <div class="card-body py-4">
            <div class="row justify-content-center g-4">

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/total_customer')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/total_room')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/available_room_today')
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    @include('partials/widgets/cards/available_room_tomorrow')
                </div>

            </div>
        </div>

    </div>

</div>

        
      


        </div>
        <!--end::Row-->



    {{-- @endrole --}}



</x-default-layout>
