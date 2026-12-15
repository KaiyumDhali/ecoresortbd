<x-default-layout>
    <style>
        .bk-wrap { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
        .bk-top { padding: 16px 20px; border-bottom: 1px solid #e5e7eb; }

        .bk-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        .bk-table thead th {
            background: #f9fafb;
            color: #6b7280;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 11px 16px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .bk-table tbody td { padding: 12px 16px; border-bottom: 1px solid #f0f1f3; vertical-align: middle; }
        .bk-table tbody tr.bk-row:hover { background: #fafbfc; }
        .bk-table .num { text-align: right; }

        .bk-no { font-weight: 600; color: #111827; }
        .bk-sub { font-size: 12px; color: #9ca3af; }

        .badge-soft { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-due  { background: #fee2e2; color: #991b1b; }

        .bk-status { min-width: 115px; font-size: 12.5px; font-weight: 600; }
        .bk-status.s0 { color: #b45309; border-color: #fcd34d; background: #fffbeb; }
        .bk-status.s1 { color: #166534; border-color: #86efac; background: #f0fdf4; }
        .bk-status.s2 { color: #991b1b; border-color: #fca5a5; background: #fef2f2; }

        .bk-toggle { cursor: pointer; color: #6b7280; user-select: none; width: 30px; text-align: center; }
        .bk-toggle:hover { color: #111827; }
        .bk-toggle .arrow { display: inline-block; transition: transform .15s; }
        .bk-toggle.open .arrow { transform: rotate(90deg); }

        .bk-detail { display: none; }
        .bk-detail.show { display: table-row; }
        .bk-detail > td { background: #f9fafb; padding: 14px 20px 18px 56px !important; }

        .rooms-table { width: 100%; max-width: 640px; font-size: 13px; border-collapse: collapse; background: #fff; border: 1px solid #e5e7eb; }
        .rooms-table th { padding: 7px 12px; background: #f3f4f6; color: #6b7280; font-size: 12px; font-weight: 600; text-align: left; border-bottom: 1px solid #e5e7eb; }
        .rooms-table td { padding: 7px 12px; border-bottom: 1px solid #f0f1f3; }
        .rooms-table .num { text-align: right; }

        .mini-sum { display: flex; flex-wrap: wrap; gap: 28px; margin-top: 12px; font-size: 13px; }
        .mini-sum small { display: block; color: #9ca3af; font-size: 11.5px; }
        .mini-sum b { color: #111827; }

        .act { display: flex; gap: 5px; justify-content: flex-end; flex-wrap: wrap; }
        .act form { margin: 0; }

        .bk-empty { text-align: center; padding: 50px 0; color: #9ca3af; }
    </style>

    {{-- Messages --}}
    <div class="col-xl-12 px-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">{{ session('message') }}</div>
        @endif
    </div>

    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6 w-100">
    <div id="kt_app_toolbar_container"
         class="app-container container-fluid d-flex align-items-center justify-content-between w-100">

        <h3 class="mb-0">Booking List</h3>

        <div class="d-flex gap-2 ms-auto">
            @can('read multiple room booking')
                <a href="{{ route('multiple_booking') }}" class="btn btn-sm btn-primary">+ New Booking</a>
            @endcan
            <a href="{{ route('booking.list.pdf', ['from_date' => $from, 'to_date' => $to]) }}"
   id="bkPdfBtn" class="btn btn-sm btn-danger" target="_blank">
    Summary PDF
</a>
<a href="{{ route('booking.list.detail.pdf', ['from_date' => $from, 'to_date' => $to]) }}"
   id="bkDetailPdfBtn" class="btn btn-sm btn-dark" target="_blank">
    Detail PDF
</a>

            
        </div>
    </div>
</div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">

            <div class="bk-wrap">
               <div class="bk-top">
    <div class="d-flex flex-wrap align-items-end gap-3">

        <form method="GET" action="{{ route('booking.index') }}"
              class="d-flex flex-wrap align-items-end gap-3 mb-0">
            <div>
                <label class="form-label fs-7 mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ $from }}" class="form-control form-control-sm" required>
            </div>
            <div>
                <label class="form-label fs-7 mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ $to }}" class="form-control form-control-sm" required>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('booking.index') }}" class="btn btn-sm btn-light">Reset</a>
        </form>

        <div class="ms-auto">
            <label class="form-label fs-7 mb-1 d-block">Search</label>
            <input type="text" id="bkSearch" class="form-control form-control-sm" style="width:320px"
                   placeholder="Search booking no, customer, mobile, room...">
        </div>
    </div>
</div>

                <div class="table-responsive">
                    <table class="bk-table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Booking</th>
                                <th>Customer</th>
                                <th>Rooms</th>
                                <th class="num">Net Total</th>
                                <th class="num">Paid</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th class="num">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $bookingNo => $group)
                                @php
                                    $first    = $group->first();
                                    $gross    = $group->sum('total_amount');
                                    $discount = (float) ($first->discount_amount ?? 0);
                                    $net      = $gross - $discount;
                                    $paid     = (float) $first->payments->sum('amount');
                                    $due      = max($net - $paid, 0);
                                    $isPaid   = ($net - $paid) <= 0;
                                    $rooms    = $group->map(fn($b) => $b->room->room_number ?? '')->filter()->implode(', ');
                                    $search   = strtolower($bookingNo . ' ' . ($first->customer->customer_name ?? '') . ' ' . ($first->customer->customer_mobile ?? '') . ' ' . $rooms);
                                @endphp

                                {{-- Main row --}}
                                <tr class="bk-row" data-search="{{ $search }}" data-id="{{ $loop->index }}">
                                    <td class="bk-toggle" data-target="d{{ $loop->index }}"><span class="arrow">&#9654;</span></td>
                                    <td>
                                        <div class="bk-no">{{ $bookingNo }}</div>
                                        <div class="bk-sub">{{ optional($first->created_at)->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $first->customer->customer_name ?? '-' }}</div>
                                        <div class="bk-sub">{{ $first->customer->customer_mobile ?? '' }}</div>
                                    </td>
                                    <td>
                                        {{ $rooms ?: '-' }}
                                        <div class="bk-sub">{{ count($group) }} room</div>
                                    </td>
                                    <td class="num">{{ number_format($net) }}</td>
                                    <td class="num">{{ number_format($paid) }}</td>
                                    <td>
                                        @if ($isPaid)
                                            <span class="badge-soft badge-paid">Paid</span>
                                        @else
                                            <span class="badge-soft badge-due">Due {{ number_format($due) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm bk-status s{{ $first->Booking_status }}"
                                            data-booking-no="{{ $bookingNo }}">
                                            <option value="0" {{ $first->Booking_status == 0 ? 'selected' : '' }}>Pending</option>
                                            <option value="1" {{ $first->Booking_status == 1 ? 'selected' : '' }}>Approved</option>
                                            <option value="2" {{ $first->Booking_status == 2 ? 'selected' : '' }}>Canceled</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="act">
                                            <a class="btn btn-sm btn-light-dark p-2 px-3" href="{{ route('booking.invoice', $bookingNo) }}" target="_blank">Invoice</a>
                                            <a class="btn btn-sm btn-light-success p-2 px-3" href="{{ route('payment.edit', $bookingNo) }}">Payment</a>

                                            @can('edit booking')
                                                <a class="btn btn-sm btn-light-primary p-2 px-3" href="{{ route('booking.edit', $bookingNo) }}">Edit</a>
                                            @endcan

                                            @can('delete booking')
                                                <form action="{{ route('booking.delete', $bookingNo) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light-danger p-2 px-3">Delete</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>

                                {{-- Expandable details --}}
                                <tr class="bk-detail" id="d{{ $loop->index }}" data-search="{{ $search }}">
                                    <td colspan="9">
                                        <table class="rooms-table">
                                            <thead>
                                                <tr>
                                                    <th>Room</th>
                                                    <th>Check-in</th>
                                                    <th>Check-out</th>
                                                    <th>Nights</th>
                                                    <th class="num">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($group as $booking)
                                                    <tr>
                                                        <td>{{ $booking->room->room_number ?? '-' }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d-m-Y') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d-m-Y') }}</td>
                                                        <td>{{ $booking->total_days }}</td>
                                                        <td class="num">{{ number_format($booking->total_amount, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <div class="mini-sum">
                                            <div><small>Total</small><b>{{ number_format($gross, 2) }}</b></div>
                                            <div><small>Discount</small><b>{{ number_format($discount, 2) }}</b></div>
                                            <div><small>Net Payable</small><b>{{ number_format($net, 2) }}</b></div>
                                            <div><small>Paid</small><b>{{ number_format($paid, 2) }}</b></div>
                                            <div><small>Due</small><b>{{ number_format($due, 2) }}</b></div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="bk-empty">No bookings found.</td></tr>
                            @endforelse

                            <tr id="bkNoResult" style="display:none;">
                                <td colspan="9" class="bk-empty">No matching booking found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-default-layout>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ---- Expand / collapse room details ----
    document.querySelectorAll('.bk-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = document.getElementById(this.dataset.target);
            row.classList.toggle('show');
            this.classList.toggle('open');
        });
    });

    // ---- Live search ----
    document.getElementById('bkSearch').addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        let visible = 0;

        document.querySelectorAll('tr.bk-row').forEach(function (row) {
            const show = row.dataset.search.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;

            // hide the expanded detail together with its row
            const detail = document.getElementById('d' + row.dataset.id);
            if (!show) {
                detail.style.display = 'none';
            } else {
                detail.style.display = '';
            }
        });

        document.getElementById('bkNoResult').style.display = visible === 0 ? '' : 'none';
    });

    // ---- Booking status update ----
    document.querySelectorAll('.bk-status').forEach(function (dropdown) {

        function updateColor(el) {
            el.classList.remove('s0', 's1', 's2');
            el.classList.add('s' + el.value);
        }
        updateColor(dropdown);

        dropdown.addEventListener('change', function () {
            const el = this;

            fetch("{{ route('update.booking.status') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    booking_no: el.dataset.bookingNo,
                    booking_status: el.value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateColor(el);
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success',
                        title: 'Booking status updated', showConfirmButton: false, timer: 1800 });
                } else {
                    Swal.fire({ icon: 'error', title: 'Update failed!' });
                }
            })
            .catch(() => Swal.fire({ icon: 'error', title: 'Something went wrong!' }));
        });
    });
});

const pdfBtns = ['bkPdfBtn', 'bkDetailPdfBtn'].map(id => document.getElementById(id));
const baseHrefs = pdfBtns.map(b => b.getAttribute('href'));

document.getElementById('bkSearch').addEventListener('input', function () {
    const q = encodeURIComponent(this.value.trim());
    pdfBtns.forEach((btn, i) => {
        btn.href = baseHrefs[i] + (q ? '&q=' + q : '');
    });
});
</script>