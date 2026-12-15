<!--begin::Navbar-->
<div class="app-navbar flex-shrink-0 w-100 d-flex justify-content-between align-items-center">

    <!-- ===== LEFT SIDE : Buttons ===== -->
    <div class="d-flex align-items-center">
         <a href="{{ route('multiple_booking') }}" class="btn btn-success  me-2">
            <i class="fa-solid fa-calendar-check me-1"></i> Add Booking
        </a>
        <a href="{{ route('payment_voucher') }}" class="btn btn-danger">
            <i class="fa-solid fa-file-invoice-dollar me-1"></i> Add Expense
        </a>

       
    </div>

    <!-- ===== RIGHT SIDE : Notification + User ===== -->
    <div class="d-flex align-items-center">

        <!-- Notifications -->
        <div class="app-navbar-item ms-3">
            @include('partials/menus/_notifications-menu')
        </div>

        <!-- User Menu -->
        <div class="app-navbar-item ms-3" id="kt_header_user_menu_toggle">
            <div class="cursor-pointer symbol symbol-35px"
                 data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                 data-kt-menu-attach="parent"
                 data-kt-menu-placement="bottom-end">

                @if(Auth::user()->profile_photo_url)
                    <img src="{{ Auth::user()->profile_photo_url }}" class="rounded-3" alt="user" />
                @else
                    <div class="symbol-label fs-3 {{ app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name) }}">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
            </div>

            @include('partials/menus/_user-account-menu')
        </div>

    </div>
</div>
<!--end::Navbar-->
