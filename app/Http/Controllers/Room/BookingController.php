<?php
namespace App\Http\Controllers\Room;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\PaymentDetail;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
 use App\Models\PaymentMethod;
 use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
private function getDateRange(Request $request): array
{
    // Default start date = 1 October (October ekhono na ashle gelo bochhorer)
    $defaultFrom = Carbon::create(now()->year, 10, 1);
    if ($defaultFrom->isFuture()) {
        $defaultFrom->subYear();
    }

    $from = $request->from_date ?: $defaultFrom->toDateString();
    $to   = $request->to_date   ?: now()->toDateString();

    return [$from, $to];
}

private function getBookingList(?string $q, string $from, string $to)
{
    $bookings = Booking::with(['customer', 'room', 'payments'])
        ->get()
        ->groupBy('booking_no')
        ->filter(function ($group) use ($from, $to) {
            $createdOn = \Carbon\Carbon::parse($group->min('created_at'))->toDateString();
            return $createdOn >= $from && $createdOn <= $to;
        });

    if ($q) {
        $q = strtolower(trim($q));

        $bookings = $bookings->filter(function ($group, $bookingNo) use ($q) {
            $first = $group->first();
            $rooms = $group->map(fn($b) => $b->room->room_number ?? '')->filter()->implode(', ');

            $haystack = strtolower(
                $bookingNo . ' ' .
                ($first->customer->customer_name ?? '') . ' ' .
                ($first->customer->customer_mobile ?? '') . ' ' .
                $rooms
            );

            return str_contains($haystack, $q);
        });
    }

    return $bookings->sortByDesc(function ($group) {
    return $group->max('created_at');
});
}

public function index(Request $request)
{
    [$from, $to] = $this->getDateRange($request);

    $bookings = $this->getBookingList(null, $from, $to);

    return view('pages.room.booking.index', compact('bookings', 'from', 'to'));
}

public function bookingListPdf(Request $request)
{
    [$from, $to] = $this->getDateRange($request);

    $statusMap = [0 => 'Pending', 1 => 'Approved', 2 => 'Canceled'];

    $rows = $this->getBookingList($request->q, $from, $to)->map(function ($group, $bookingNo) use ($statusMap) {
        $first    = $group->first();
        $gross    = (float) $group->sum('total_amount');
        $discount = (float) ($first->discount_amount ?? 0);
        $net      = $gross - $discount;
        $paid     = (float) $first->payments->sum('amount');

        return (object) [
            'booking_no'  => $bookingNo,
            'booked_on'   => optional($first->created_at)->format('d M Y'),
            'customer'    => $first->customer->customer_name ?? '-',
            'mobile'      => $first->customer->customer_mobile ?? '',
            'rooms'       => $group->map(fn($b) => $b->room->room_number ?? '')->filter()->sort()->implode(', '),
            'room_count'  => $group->count(),
            'check_in'    => $group->min('check_in_date'),
            'check_out'   => $group->max('check_out_date'),
            'net'         => $net,
            'paid'        => $paid,
            'due'         => max($net - $paid, 0),
            'status_code' => (int) $first->Booking_status,
            'status'      => $statusMap[(int) $first->Booking_status] ?? '-',
        ];
    })->values();

    $grandNet  = $rows->sum('net');
    $grandPaid = $rows->sum('paid');
    $grandDue  = $rows->sum('due');
    $search    = $request->q;

    $pdf = Pdf::loadView(
        'pages.room.booking.booking_list_pdf',
        compact('rows', 'grandNet', 'grandPaid', 'grandDue', 'search', 'from', 'to')
    )->setPaper('a4', 'potrait');

    // return $pdf->download("booking-list_{$from}_to_{$to}.pdf");
    return $pdf->stream('booking-list_{$from}_to_{$to}.pdf');

    
}
    public function create()
    {
        // Return a view for creating a new room
        // $allRoomType = RoomType::pluck('type_name', 'id')->all();
        // $customer_mobile='01913865989';
        // $customer = Customer::where('customer_mobile', $customer_mobile)->first();
        // dd($customer);
        // $startDate='2024-01-09';
        // $endDate='2024-01-09';
        // $bookingSearch = DB::connection()->select("CALL sp_GetBookingCheck(?, ?)", array($startDate, $endDate));
        // dd($bookingSearch);
        $room = Room::where('status', 1)->get();
        // dd($room);
        // return view('pages.room.booking.add',compact('room'));
        return view('pages.room.booking.booking_room_list', compact('room'));
    }
    public function multipleBookingRoomList()
    {
        $room          = Room::where('status', 1)->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        // dd($room);
        return view('pages.room.booking.multiple_booking_room_list', compact('room', 'customerTypes'));
    }
    public function create2($id, $date)
    {
        // Return a view for creating a new room
        // $allRoomType = RoomType::pluck('type_name', 'id')->all();
        $room          = Room::where('status', 1)->get();
        $roomList      = Room::where('status', 1)->pluck('room_number', 'id')->all();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        // dd($room);
        return view('pages.room.booking.add', compact('room', 'customerTypes', 'roomList'))->with('selectedRoomId', $id)->with('date', $date);
        // return view('pages.room.booking.booking_room_list',compact('room'));
    }
    public function bookingSearch($startDate, $endDate)
{
    $rows = collect(
        DB::connection()->select("CALL sp_GetBookingCheck_2(?, ?)", [$startDate, $endDate])
    );

    // Procedure-er shorto-i hubohu: status filter nei, shudhu canceled (2) bad
    $bookings = Booking::with('customer')
        ->where('Booking_status', '!=', 2)
        ->where('check_in_date', '<=', $endDate)
        ->where('check_out_date', '>', $startDate)
        ->get()
        ->groupBy('room_id');

    $rows = $rows->map(function ($row) use ($bookings) {
        $row->booking = null;

        if (($row->is_booked ?? '') !== 'Booked') {
            return $row;
        }

        $date = Carbon::parse($row->date)->toDateString();

        $found = ($bookings[$row->room_id] ?? collect())->first(function ($b) use ($date) {
            return Carbon::parse($b->check_in_date)->toDateString() <= $date
                && Carbon::parse($b->check_out_date)->toDateString() > $date;
        });

        if ($found) {
            $row->booking = [
                'booking_no'     => $found->booking_no,
                'customer_name'  => $found->customer->customer_name ?? '',
                'mobile'         => $found->customer->customer_mobile ?? '',
                'check_in'       => Carbon::parse($found->check_in_date)->format('d/m/Y'),
                'check_out'      => Carbon::parse($found->check_out_date)->format('d/m/Y'),
                'total_days'     => $found->total_days,
                'payment_status' => $found->payment_status ? 'Paid' : 'Due',
            ];
        }

        return $row;
    });

    return response()->json($rows->values());
}
    public function roomBookingSearch($id, $startDate, $endDate)
    {
        $roomBookingSearch = DB::connection()->select("CALL sp_GetRoomAvailability(?, ?, ?)", [$id, $startDate, $endDate]);
        return response()->json($roomBookingSearch);
    }
    // public function bookingSearch(Request $request)
    // {
    //     $startDate = $request->query('startDate');
    //     $endDate = $request->query('endDate');
    //     // Validate the input dates
    //     if (!$startDate || !$endDate) {
    //         return redirect()->back()->withErrors(['error' => 'Both start and end dates are required.']);
    //     }
    //     if (!strtotime($startDate) || !strtotime($endDate)) {
    //         return redirect()->back()->withErrors(['error' => 'Invalid date format.']);
    //     }
    //     // Fetch bookings within the date range
    //     $bookingSearch = DB::connection()->select("CALL sp_GetBookingCheck(?, ?)", array($startDate, $endDate));
    //     // Return the results
    //     return view('pages.room.booking.booking_room_list', compact('bookingSearch'));
    // }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $room_id = $request->input('room_id');
        // Validate the incoming request
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_mobile'  => 'required|string|max:15',
            'customer_address' => 'required|string|max:500',
            'room_id'          => 'required|integer|exists:rooms,id',
            'check_in_date'    => 'required|date|after_or_equal:today',
            'check_out_date'   => 'required|date|after_or_equal:check_in_date',
            // 'status' => 'required|integer',
            'paid_amount'      => 'nullable|numeric',
            // 'payment_status' => 'required|integer',
        ]);

         // get sales_no
         $bookingNo     = DB::table('invoiceno')->first('booking_no');
         $getBookingNo  = $bookingNo->booking_no;
         $bookingNumber = 'BO' . str_pad($getBookingNo, 6, '0', STR_PAD_LEFT);
         DB::table('invoiceno')->update([
             'booking_no' => $getBookingNo + 1,
         ]);


        $input        = $request->all();
        $checkInDate  = Carbon::parse($input['check_in_date']);
        $checkOutDate = Carbon::parse($input['check_out_date']);
        $total_days   = $checkOutDate->diffInDays($checkInDate) + 1;
        // $book_data = Booking::where('status', 1)->where('room_id', $room_id)->with(['room', 'customer'])->first();
        $room            = Room::find($room_id);
        $total_room_rent = $room->price_per_night;
        $total_amount    = $total_room_rent * $total_days;
        // $total_room_rent = $book_data->room?->price_per_night;
        // $total_room_rent = $book_data->room?->price_per_night ?? 0;
        // $total_amount = $total_room_rent * $total_days;

        if ($request->paid_amount < $total_amount) {
            $paymentStatus = 0;
        } elseif ($request->paid_amount >= $total_amount) {
            $paymentStatus = 1;
        }

        $customer = Customer::updateOrCreate(
            [
                'customer_type'    => $request->customer_type,
                'customer_name'    => $request->customer_name,
                'nid_number'       => $request->nid_number,
                'customer_mobile'  => $request->customer_mobile,
                'customer_address' => $request->customer_address,
            ]
        );
        $lastCustomerId = $customer->id;
        $booking        = Booking::create([
            'customer_id'    => $lastCustomerId,
            'room_id'        => $request->room_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_days'     => $total_days,
            'total_amount'   => $total_amount,
            'status'         => $request->status,
            'payment_status' => $paymentStatus,
            'Booking_status' => 0,
            'booking_no' => $bookingNumber,
        ]);
        $lastBookingId = $booking->id;
        $payment       = PaymentDetail::create([
            'booking_id' => $lastBookingId,
            'amount'     => $request->paid_amount,
        ]);
        // dd($payment);
        return redirect()->route('booking.create')->with([
            'message'    => 'Successfully Booked!',
            'alert-type' => 'success',
        ]);
    }

  public function multipleBookingStore(Request $request)
{
    $request->validate([
        'customer_name'        => 'required|string|max:255',
        'customer_mobile'      => 'required|string|max:15',
        'customer_address'     => 'required|string|max:500',
        'paid_amount'          => 'nullable|numeric',
        'discount_amount'      => 'nullable|numeric',
        'table_room_id'        => 'required|array|min:1',
        'table_check_in_date'  => 'required|array',
        'table_check_out_date' => 'required|array',
        'payment_method_id'    => 'required|exists:payment_methods,id',
        'transaction_id'       => 'nullable|string|max:100',
        'sender_number'        => 'nullable|string|max:30',
        'submit_token'         => 'required|uuid',
    ]);

    // ==========================
    // 1. Duplicate submit check (same token = same form submission)
    // ==========================
    $already = DB::table('booking_submissions')
        ->where('token', $request->submit_token)
        ->first();

    if ($already) {
        return redirect()->route('multiple_booking')->with([
            'message'    => 'Already booked! Booking No: ' . ($already->booking_no ?? ''),
            'alert-type' => 'success',
        ]);
    }

    // ==========================
    // 2. Payment method checks
    // ==========================
    $paidAmount = (float) ($request->paid_amount ?? 0);
    $method     = PaymentMethod::active()->find($request->payment_method_id);

    if (!$method) {
        return back()->withInput()->withErrors([
            'payment_method_id' => 'The selected payment method is not available.',
        ]);
    }

    $transactionId = $method->type === 'cash' ? null : (trim((string) $request->transaction_id) ?: null);
    $senderNumber  = $method->type === 'mobile_banking' ? (trim((string) $request->sender_number) ?: null) : null;

    if ($paidAmount > 0 && $method->requires_reference) {
        if (!$transactionId) {
            return back()->withInput()->withErrors([
                'transaction_id' => "Transaction / reference number is required for {$method->name} payments.",
            ]);
        }

        $duplicate = PaymentDetail::where('payment_method_id', $method->id)
            ->where('transaction_id', $transactionId)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'transaction_id' => "This {$method->name} transaction ID has already been recorded.",
            ]);
        }
    }

    // ==========================
    // 3. Save everything atomically
    // ==========================
    try {
        $bookingNumber = DB::transaction(function () use ($request, $paidAmount, $method, $transactionId, $senderNumber) {

            // (a) Token age insert. Duto request ek shathe ashle 2nd-ta
            //     unique index-e wait kore, 1st commit holei duplicate error pay.
            DB::table('booking_submissions')->insert([
                'token'      => $request->submit_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // (b) Room lock + availability check
            //     ID sort kore lock kora hoy, jate duto request-e deadlock na hoy.
            $roomIds = collect($request->input('table_room_id'))->unique()->sort()->values()->all();
            Room::whereIn('id', $roomIds)->orderBy('id')->lockForUpdate()->get();

            foreach ($request->input('table_room_id') as $k => $roomId) {
                $in  = Carbon::parse($request->table_check_in_date[$k])->toDateString();
                $out = Carbon::parse($request->table_check_out_date[$k])->addDay()->toDateString();

                $conflict = Booking::where('room_id', $roomId)
                    ->where('status', 1)
                    ->where('Booking_status', '!=', 2)   // canceled bad
                    ->where('check_in_date', '<', $out)
                    ->where('check_out_date', '>', $in)
                    ->exists();

                if ($conflict) {
                    $roomNo = Room::find($roomId)->room_number ?? $roomId;
                    throw ValidationException::withMessages([
                        'table_room_id' => "Room {$roomNo} is already booked for the selected dates.",
                    ]);
                }
            }
 
            // (c) Generate booking number
            $invoice       = DB::table('invoiceno')->lockForUpdate()->first();
            $getBookingNo  = $invoice->booking_no;
            $bookingNumber = 'BO' . str_pad($getBookingNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'booking_no' => $getBookingNo + 1,
            ]);

            // (d) Create or update customer
            $customer = Customer::updateOrCreate([
                'customer_type'    => $request->customer_type,
                'customer_name'    => $request->customer_name,
                'nid_number'       => $request->nid_number,
                'customer_mobile'  => $request->customer_mobile,
                'customer_address' => $request->customer_address,
                'status'           => 1,
            ]);

            // (e) Save all room bookings
            foreach ($request->input('table_room_id') as $key => $room_id) {
                $checkInDate  = Carbon::parse($request->input('table_check_in_date')[$key]);
                $checkOutDate = Carbon::parse($request->input('table_check_out_date')[$key]);
                $total_days   = $checkOutDate->diffInDays($checkInDate) + 1;
                $checkOutDate = $checkOutDate->addDay();

                $room         = Room::find($room_id);
                $total_amount = $room->price_per_night * $total_days;

                $multipleBooking = new Booking();
                $multipleBooking->discount_amount = $request->discount_amount;
                $multipleBooking->room_id         = $room_id;
                $multipleBooking->check_in_date   = date('Y-m-d', strtotime($checkInDate));
                $multipleBooking->check_out_date  = date('Y-m-d', strtotime($checkOutDate));
                $multipleBooking->total_amount    = $total_amount;
                $multipleBooking->total_days      = $total_days;
                $multipleBooking->payment_status  = $request->paid_amount < $total_amount ? 0 : 1;
                $multipleBooking->customer_id     = $customer->id;
                $multipleBooking->booking_no      = $bookingNumber;
                $multipleBooking->Booking_status  = 1;
                $multipleBooking->save();
            }

            // (f) Payment (only when money was actually received)
            if ($paidAmount > 0) {
                PaymentDetail::create([
                    'booking_no'        => $bookingNumber,
                    'amount'            => $paidAmount,
                    'payment_method_id' => $method->id,
                    'transaction_id'    => $transactionId,
                    'sender_number'     => $senderNumber,
                    'payment_date'      => now()->toDateString(),
                    'received_by'       => Auth::id(),
                ]);
            }

            // (g) Token-e booking_no boshao
            DB::table('booking_submissions')
                ->where('token', $request->submit_token)
                ->update(['booking_no' => $bookingNumber]);

            return $bookingNumber;
        });
    } catch (QueryException $e) {
        // Same token-e dwitiyo request: already booked
        $existing = DB::table('booking_submissions')
            ->where('token', $request->submit_token)
            ->first();

        if ($e->getCode() === '23000' && $existing) {
            return redirect()->route('multiple_booking')->with([
                'message'    => 'Already booked! Booking No: ' . ($existing->booking_no ?? ''),
                'alert-type' => 'success',
            ]);
        }

        throw $e;
    }

    // ==========================
    // 4. SMS Message Construction
    // ==========================
    $customerName = $request->customer_name;

    $extraBedCount    = 0;
    $normalRooms      = [];
    $allCheckInDates  = [];
    $allCheckOutDates = [];

    foreach ($request->table_room_id as $key => $roomId) {
        $room = Room::with('room_type')->find($roomId);
        if (!$room) continue;

        $checkIn  = Carbon::parse($request->table_check_in_date[$key]);
        $checkOut = Carbon::parse($request->table_check_out_date[$key])->addDay();

        $allCheckInDates[]  = $checkIn->format('Y-m-d');
        $allCheckOutDates[] = $checkOut->format('Y-m-d');

        if ($room->roomtype_id == 4) {
            $extraBedCount++;
        } else {
            $normalRooms[] = $room->room_number . "(" . $room->room_type->type_name . ")";
        }
    }

    $singleDate   = (count(array_unique($allCheckInDates)) === 1 && count(array_unique($allCheckOutDates)) === 1);
    $checkInDate  = Carbon::parse($allCheckInDates[0]);
    $checkOutDate = Carbon::parse($allCheckOutDates[0]);

    $roomLine = '';
    if (!empty($normalRooms)) {
        $roomLine .= implode('/', $normalRooms);
    }
    if ($extraBedCount > 0) {
        if (!empty($roomLine)) $roomLine .= '/';
        $roomLine .= $extraBedCount . " Extra Bed";
    }

    if ($singleDate) {
        $roomText = "Room: {$roomLine}. In: " . $checkInDate->format('d/m/Y') . " Out: " . $checkOutDate->format('d/m/Y') . " before 11.00 am\n\n";
    } else {
        $roomText = '';
        foreach ($request->table_room_id as $key => $roomId) {
            $room = Room::with('room_type')->find($roomId);
            if (!$room) continue;

            $checkIn  = Carbon::parse($request->table_check_in_date[$key]);
            $checkOut = Carbon::parse($request->table_check_out_date[$key])->addDay();

            if ($room->roomtype_id == 4) {
                $roomText .= "1 Extra Bed. In: " . $checkIn->format('d/m/Y') . " Out: " . $checkOut->format('d/m/Y') . " before 11.00 am\n";
            } else {
                $roomText .= "Room: {$room->room_type->type_name}({$room->room_number}). In: " . $checkIn->format('d/m/Y') . " Out: " . $checkOut->format('d/m/Y') . " before 11.00 am\n";
            }
        }
    }

    // Total amounts
    $grandTotal = 0;
    foreach ($request->table_room_id as $key => $roomId) {
        $room = Room::find($roomId);
        if (!$room) continue;

        $checkIn  = Carbon::parse($request->table_check_in_date[$key]);
        $checkOut = Carbon::parse($request->table_check_out_date[$key])->addDay();
        $days     = $checkOut->diffInDays($checkIn);
        $grandTotal += $room->price_per_night * $days;
    }

    $discount   = $request->discount_amount ?? 0;
    $dueAmount  = ($grandTotal - $discount) - $paidAmount;
    $methodLine = $paidAmount > 0 ? " via {$method->name}" : '';

    $smsMessage =
        "{$customerName}\n\n" .
        "{$roomText}" .
        "Booking No: {$bookingNumber}\n" .
        "Total: {$grandTotal} tk\n" .
        "Advance: {$paidAmount} tk{$methodLine}\n" .
        "Due: {$dueAmount} tk\n" .
        "Beach Valley Eco Resort\n" .
        "Saint Martin Island\n" .
        "Hotline: +8801883685638";

    // ==========================
    // 5. SMS response-er PORE pathao (user wait korbe na)
    // ==========================
    $customerPhone = $this->formatBDPhone($request->customer_mobile);

    dispatch(function () use ($customerPhone, $smsMessage, $bookingNumber) {
        if (!$this->sendSMS($customerPhone, $smsMessage)) {
            \Log::error('Booking SMS failed', [
                'booking_no' => $bookingNumber,
                'phone'      => $customerPhone,
            ]);
        }
    })->afterResponse();

   return redirect()->route('booking.invoice', [
    'booking_no' => $bookingNumber,
    'print'      => 1,
]);
}

private function formatBDPhone($phone)
{
    $phone = preg_replace('/\D/', '', $phone); // non-digit remove

    // Already 880
    if (substr($phone, 0, 3) == '880') return $phone;

    // 0 diye start
    if (substr($phone, 0, 1) == '0') return '880' . substr($phone, 1);

    // Invalid number
    return null;
}

private function sendSMS($phone, $message)
{
    if (!$phone) {
        \Log::error('Invalid phone number', ['phone' => $phone]);
        return false;
    }

    // Remove non-digit characters
    $phone = preg_replace('/\D/', '', $phone);

    // Convert to BD format
    if (substr($phone, 0, 1) === '0') {
        $phone = '88' . $phone;
    }

    // Validate BD mobile number
    if (!preg_match('/^8801[3-9][0-9]{8}$/', $phone)) {
        \Log::error('Invalid phone number', ['phone' => $phone]);
        return false;
    }

    $apiUrl = env('BULKSMSBD_URL');
    $apiKey = env('BULKSMSBD_API_KEY');
    $sender = env('BULKSMSBD_SENDER_ID'); // numeric approved sender

    $messageEncoded = urlencode($message);

    $url = "$apiUrl?api_key=$apiKey&type=text&number=$phone&senderid=$sender&message=$messageEncoded";

    try {
        $response = Http::timeout(10)->get($url);   // timeout dewa holo
        $body     = $response->body();

        \Log::info('SMS API Response', ['phone' => $phone, 'response' => $body]);

        // BulkSMSBD returns: "success" when SMS queued
        if (stripos($body, 'success') !== false) {
            return true;
        }

        \Log::error('SMS sending failed', ['phone' => $phone, 'response' => $body]);
        return false;

    } catch (\Exception $e) {
        \Log::error('SMS Exception', ['phone' => $phone, 'error' => $e->getMessage()]);
        return false;
    }
}





    // public function multipleBookingStore(Request $request)
    // {
    //     $request->validate([
    //         'customer_name' => 'required|string|max:255',
    //         'customer_mobile' => 'required|string|max:15',
    //         'customer_address' => 'required|string|max:500',
    //         'paid_amount' => 'nullable|numeric',
    //         'payment_status' => 'required|integer',
    //     ]);

    //     // Create or update customer
    //     $customer = Customer::updateOrCreate(
    //         [
    //             'customer_type' => $request->customer_type,
    //             'customer_name' => $request->customer_name,
    //             'nid_number' => $request->nid_number,
    //             'customer_mobile' => $request->customer_mobile,
    //             'customer_address' => $request->customer_address,
    //         ]
    //     );
    //     $lastCustomerId = $customer->id;

    //     // Validate array data before looping
    //     $tableRoomIds = $request->get('table_room_id');
    //     $tableCheckInDates = $request->input('table_check_in_date');
    //     $tableCheckOutDates = $request->input('table_check_out_date');
    //     $paymentStatuses = $request->input('payment_status');

    //     if (
    //         !$tableRoomIds || !is_array($tableRoomIds) ||
    //         count($tableRoomIds) !== count($tableCheckInDates) ||
    //         count($tableRoomIds) !== count($tableCheckOutDates) ||
    //         count($tableRoomIds) !== count($paymentStatuses)
    //     ) {
    //         return back()->withErrors(['error' => 'Invalid booking data provided.']);
    //     }

    //     foreach ($tableRoomIds as $key => $room_id) {
    //         $checkInDate = Carbon::parse($tableCheckInDates[$key]);
    //         $checkOutDate = Carbon::parse($tableCheckOutDates[$key]);

    //         $room = Room::find($tableRoomIds);
    //         if (!$room) {
    //             return back()->withErrors(['error' => 'Room not found.']);
    //         }

    //         $total_days = $checkOutDate->diffInDays($checkInDate);
    //         $room_rent = $room->price_per_night;
    //         $total_amount = $room_rent * $total_days;

    //         $multipleBooking = Booking::create([
    //             'room_id' => $room_id,
    //             'check_in_date' => $checkInDate->format('Y-m-d'),
    //             'check_out_date' => $checkOutDate->format('Y-m-d'),
    //             'total_amount' => $total_amount,
    //             'total_days' => $total_days,
    //             'payment_status' => $request->input('payment_status'),
    //             'customer_id' => $lastCustomerId,
    //         ]);

    //         // Store payment details
    //         PaymentDetail::create([
    //             'booking_id' => $multipleBooking->id,
    //             'amount' => $request->paid_amount,
    //         ]);
    //     }

    //     return redirect()->route('multiple_booking')->with([
    //         'message' => 'Successfully Booked!',
    //         'alert-type' => 'success'
    //     ]);
    // }

    public function show(Room $room)
    {
        return view('pages.room.booking.show', compact('room'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        return view('pages.room.booking.update', compact('room'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'room_name' => 'required|string|max:255',
        //     'room_type_id' => 'required|exists:room_types,id',
        //     'status' => 'required|in:available,unavailable',
        // ]);
        $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms')->ignore($id),
            ],
        ]);
        $room = Room::find($id);
        // dd($room);
        $room->update($request->all());
        return redirect()->route('booking.index')->with([
            'message'    => 'Successfully updated!',
            'alert-type' => 'info',
        ]);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $room->delete();
        return back()->with([
            'message'    => 'Successfully deleted!',
            'alert-type' => 'danger',
        ]);
    }
    public function getCustomer($customer_mobile)
    {
        $customer = Customer::where('customer_mobile', $customer_mobile)->first();
        // return response()->json($customer);
        if ($customer) {
            return response()->json($customer);
        } else {
            return response()->json(['error' => 'Customer not found'], 404);
        }
    }
    // Fetch lock statuses for rooms
    public function updateStatus(Request $request)
{
    $request->validate([
        'booking_no'     => 'required|exists:bookings,booking_no',
        'booking_status' => 'required|in:0,1,2'
    ]);

    Booking::where('booking_no', $request->booking_no)
        ->update(['Booking_status' => $request->booking_status]);

    return response()->json(['success' => true]);
}
   
 public function editBooking1($booking_no)
{
    $bookingGroup = Booking::with(['customer', 'room'])
        ->where('booking_no', $booking_no)
        ->orderBy('id')
        ->get();
 
    if ($bookingGroup->isEmpty()) {
        return redirect()->route('booking.index')
            ->with(['message' => 'Booking not found', 'alert-type' => 'danger']);
    }
 
    $firstBooking = $bookingGroup->first();
 
    $totalAmount = $bookingGroup->sum('total_amount');
    $discount    = (float) ($firstBooking->discount_amount ?? 0);
 
    // Every payment received so far (with its method)
    $payments  = PaymentDetail::with('paymentMethod')
        ->where('booking_no', $booking_no)
        ->orderBy('id')
        ->get();
    $totalPaid = (float) $payments->sum('amount');
 
    $customerTypes  = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
    $paymentMethods = PaymentMethod::active()->get();
 
    return view('pages.room.booking.booking-edit', compact(
        'bookingGroup', 'firstBooking', 'totalAmount', 'totalPaid', 'discount',
        'customerTypes', 'payments', 'paymentMethods'
    ));
}
 
 
public function updateBooking(Request $request, $booking_no)
{
    $bookingGroup = Booking::where('booking_no', $booking_no)->get();
 
    if ($bookingGroup->isEmpty()) {
        return redirect()->route('booking.index')
            ->with(['message' => 'Booking not found', 'alert-type' => 'danger']);
    }
 
    $request->validate([
        'customer_type'          => 'required',
        'customer_name'          => 'required|string|max:255',
        'customer_mobile'        => 'required|string|max:15',
        'customer_address'       => 'required|string|max:500',
        'nid_number'             => 'nullable|string|max:50',
        'discount_amount'        => 'nullable|numeric|min:0',
        'table_room_id'          => 'required|array|min:1',
        'table_room_id.*'        => 'required|integer',
        'table_booking_id'       => 'nullable|array',
        'table_check_in_date'    => 'required|array',
        'table_check_in_date.*'  => 'required|date',
        'table_check_out_date'   => 'required|array',
        'table_check_out_date.*' => 'required|date',
        'table_room_price'       => 'required|array',
        'table_room_price.*'     => 'required|numeric|min:0',
        'extra_amount'           => 'nullable|numeric|min:0',
        'payment_method_id'      => 'nullable|exists:payment_methods,id',
        'transaction_id'         => 'nullable|string|max:100',
        'sender_number'          => 'nullable|string|max:30',
    ], [
        'table_room_id.required' => 'Please keep at least one room in the booking.',
        'table_room_id.min'      => 'Please keep at least one room in the booking.',
    ]);
 
    $bookingIds = $request->input('table_booking_id', []);
    $roomIds    = $request->input('table_room_id', []);
    $checkIns   = $request->input('table_check_in_date', []);
    $checkOuts  = $request->input('table_check_out_date', []);
    $prices     = $request->input('table_room_price', []);
 
    // ==========================
    // 1) Validate every row first (nothing is saved yet)
    // ==========================
    $errors = [];
    $rows   = [];
 
    foreach ($roomIds as $i => $roomId) {
 
        // An existing row can only belong to THIS booking, and its room can't be swapped
        $existing = !empty($bookingIds[$i])
            ? $bookingGroup->firstWhere('id', (int) $bookingIds[$i])
            : null;
        if ($existing) {
            $roomId = $existing->room_id;
        }
 
        $room = Room::find($roomId);
        if (!$room) {
            $errors[] = "Room #{$roomId} was not found.";
            continue;
        }
        $label = $room->room_number;
 
        $checkIn  = Carbon::parse($checkIns[$i])->startOfDay();
        $checkOut = Carbon::parse($checkOuts[$i])->startOfDay();
 
        // check-out must be AFTER check-in (same day = 0 nights)
        if ($checkOut->lte($checkIn)) {
            $errors[] = "Room {$label}: check-out date must be after the check-in date.";
            continue;
        }
 
        $nights = (int) abs($checkIn->diffInDays($checkOut));
 
        // Overlap with other bookings (this booking is excluded)
        $conflict = Booking::where('room_id', $roomId)
            ->where('booking_no', '!=', $booking_no)
            ->where('check_in_date', '<', $checkOut->toDateString())
            ->where('check_out_date', '>', $checkIn->toDateString())
            ->exists();
 
        if ($conflict) {
            $errors[] = "Room {$label} is already booked in the selected dates.";
            continue;
        }
 
        // Overlap between two rows of the same room inside this form
        foreach ($rows as $r) {
            if ($r['room_id'] == $roomId && $r['check_in']->lt($checkOut) && $r['check_out']->gt($checkIn)) {
                $errors[] = "Room {$label} is added twice with overlapping dates.";
                continue 2;
            }
        }
 
        $price  = (float) $prices[$i];
        $rows[] = [
            'booking_id' => $existing->id ?? null,
            'room_id'    => $roomId,
            'check_in'   => $checkIn,
            'check_out'  => $checkOut,
            'nights'     => $nights,
            'price'      => $price,
            'amount'     => $price * $nights,
        ];
    }
 
    // Additional payment (optional)
    $extra         = round((float) $request->input('extra_amount', 0), 2);
    $method        = null;
    $transactionId = null;
    $senderNumber  = null;
 
    if ($extra > 0) {
        $method = PaymentMethod::active()->find($request->payment_method_id);
 
        if (!$method) {
            $errors[] = 'Please select a valid payment method.';
        } else {
            $transactionId = $method->type === 'cash' ? null : (trim((string) $request->transaction_id) ?: null);
            $senderNumber  = $method->type === 'mobile_banking' ? (trim((string) $request->sender_number) ?: null) : null;
 
            if ($method->requires_reference) {
                if (!$transactionId) {
                    $errors[] = "Transaction / reference number is required for {$method->name} payments.";
                } elseif (PaymentDetail::where('payment_method_id', $method->id)
                    ->where('transaction_id', $transactionId)->exists()) {
                    $errors[] = "This {$method->name} transaction ID has already been recorded.";
                }
            }
        }
    }
 
    if (!empty($errors)) {
        return back()->withErrors($errors)->withInput();
    }
 
    // ==========================
    // 2) Save everything atomically
    // ==========================
    DB::transaction(function () use (
        $request, $booking_no, $bookingGroup, $rows, $extra, $method, $transactionId, $senderNumber
    ) {
        Booking::where('booking_no', $booking_no)->lockForUpdate()->get();
 
        $gross      = collect($rows)->sum('amount');
        $discount   = min(max((float) $request->input('discount_amount', 0), 0), $gross);
        $netPayable = $gross - $discount;
        $received   = (float) PaymentDetail::where('booking_no', $booking_no)->sum('amount');
        $due        = round($netPayable - $received, 2);
 
        if ($extra > 0 && $extra > max($due, 0)) {
            throw ValidationException::withMessages([
                'extra_amount' => 'Additional payment cannot be more than the due amount (' . number_format(max($due, 0), 2) . ').',
            ]);
        }
 
        // ---- Customer ----
        // Customers are shared between bookings with identical details, so we never
        // edit the shared record; we find/create the matching one and point this booking to it.
        $customer = Customer::firstOrCreate([
            'customer_type'    => $request->customer_type,
            'customer_name'    => $request->customer_name,
            'nid_number'       => $request->nid_number,
            'customer_mobile'  => $request->customer_mobile,
            'customer_address' => $request->customer_address,
            'status'           => 1,
        ]);
 
        // ---- Rooms ----
        $keepIds = [];
        foreach ($rows as $r) {
            $payload = [
                'check_in_date'   => $r['check_in']->toDateString(),
                'check_out_date'  => $r['check_out']->toDateString(),
                'total_days'      => $r['nights'],
                'price_per_night' => $r['price'],
                'total_amount'    => $r['amount'],
                'discount_amount' => $discount,
            ];
 
            $existing = $r['booking_id'] ? $bookingGroup->firstWhere('id', $r['booking_id']) : null;
 
            if ($existing) {
                // Booking_status is NOT touched, so a checked-in / checked-out booking keeps its status
                $existing->update($payload);
                $keepIds[] = $existing->id;
            } else {
                $new = Booking::create($payload + [
                    'booking_no'     => $booking_no,
                    'customer_id'    => $customer->id,
                    'room_id'        => $r['room_id'],
                    'Booking_status' => 1,
                ]);
                $keepIds[] = $new->id;
            }
        }
 
        // Rooms removed from the form
        Booking::where('booking_no', $booking_no)->whereNotIn('id', $keepIds)->delete();
 
        Booking::where('booking_no', $booking_no)->update(['customer_id' => $customer->id]);
 
        // ---- Additional payment: always a NEW row, old payments are never overwritten ----
        if ($extra > 0) {
            PaymentDetail::create([
                'booking_no'        => $booking_no,
                'amount'            => $extra,
                'payment_method_id' => $method->id,
                'transaction_id'    => $transactionId,
                'sender_number'     => $senderNumber,
                'payment_date'      => now()->toDateString(),
                'received_by'       => Auth::id(),
            ]);
            $received += $extra;
        }
 
        // ---- Payment status always matches the new totals ----
        Booking::where('booking_no', $booking_no)->update([
            'payment_status' => round($netPayable - $received, 2) <= 0 ? 1 : 0,
        ]);
    });
 
    return redirect()->route('booking.index')
        ->with(['message' => 'Booking updated successfully', 'alert-type' => 'success']);
}

public function deleteRoom($id)
{
    $booking = Booking::findOrFail($id);
    $bookingNo = $booking->booking_no;
    $booking->delete();

    return redirect()->route('booking.edit', $bookingNo)
        ->with(['message' => 'Room deleted', 'alert-type' => 'success']);
}


public function deleteBooking($booking_no)
{
    PaymentDetail::where('booking_no', $booking_no)->delete();
    Booking::where('booking_no', $booking_no)->delete();

    return redirect()->route('booking.index')
        ->with(['message' => 'Booking deleted', 'alert-type' => 'danger']);
} 

private function getBookingDetails(Request $request): array
{
    $from = $request->from_date ?: now()->toDateString();
    $to   = $request->to_date   ?: now()->toDateString();

    // Room-wise rows
    $rooms = DB::table('bookings as b')
        ->leftJoin('rooms as r', 'b.room_id', '=', 'r.id')
        ->whereDate('b.created_at', '>=', $from)
        ->whereDate('b.created_at', '<=', $to)
        ->where('b.status', 1)
        ->select(
            'b.booking_no',
            'r.room_number',
            'b.check_in_date',
            'b.check_out_date',
            'b.total_days',
            'b.total_amount',
            'b.discount_amount'
        )
        ->orderBy('b.booking_no')
        ->orderBy('r.room_number')
        ->get();

    // Booking-wise payment
    $paidMap = DB::table('payment_details')
        ->whereIn('booking_no', $rooms->pluck('booking_no')->unique())
        ->select('booking_no', DB::raw('SUM(amount) as paid'))
        ->groupBy('booking_no')
        ->pluck('paid', 'booking_no');

    // Booking-wise group
    $bookings = $rooms->groupBy('booking_no')->map(function ($group, $bookingNo) use ($paidMap) {
        $gross    = (float) $group->sum('total_amount');
        $discount = (float) $group->max('discount_amount');   // booking-level discount
        $net      = max($gross - $discount, 0);
        $paid     = (float) ($paidMap[$bookingNo] ?? 0);

        return (object) [
            'booking_no'      => $bookingNo,
            'rooms'           => $group->values(),
            'total_days'      => (int) $group->sum('total_days'),   // room-nights
            'gross_amount'    => $gross,
            'discount_amount' => $discount,
            'total_amount'    => $net,                               // discount-er pore
            'paid_amount'     => $paid,
            'due_amount'      => max($net - $paid, 0),
        ];
    })->values();

    $grandDays     = $bookings->sum('total_days');
    $grandDiscount = $bookings->sum('discount_amount');
    $grandTotal    = $bookings->sum('total_amount');
    $grandPaid     = $bookings->sum('paid_amount');
    $grandDue      = $bookings->sum('due_amount');

    return compact(
        'bookings', 'from', 'to',
        'grandDays', 'grandDiscount', 'grandTotal', 'grandPaid', 'grandDue'
    );
}

public function bookingDetails(Request $request)
{
    return view('pages.room.booking.booking_details', $this->getBookingDetails($request));
}

public function bookingDetailsPdf(Request $request)
{
    $data = $this->getBookingDetails($request);

    $pdf = Pdf::loadView('pages.room.booking.booking_details_pdf', $data)
        ->setPaper('a4', 'landscape');

    return $pdf->stream('booking-report.pdf');
}

private function getFinanceData($from, $to)
{
    $payments = DB::table('payment_details')
        ->select('booking_no', DB::raw('SUM(amount) as paid_amount'))
        ->groupBy('booking_no');

    $bookings = DB::table('bookings as b')
        ->leftJoinSub($payments, 'p', 'b.booking_no', '=', 'p.booking_no')
        ->leftJoin('rooms as r', 'b.room_id', '=', 'r.id')
        ->whereDate('b.created_at', '>=', $from)
        ->whereDate('b.created_at', '<=', $to)
        ->where('b.status', 1)
        ->groupBy('b.booking_no', 'p.paid_amount')
        ->select(
            'b.booking_no',
            DB::raw('GROUP_CONCAT(r.room_number ORDER BY r.room_number ASC SEPARATOR ", ") as room_numbers'),
            DB::raw('SUM(b.total_amount) as total_amount'),
            DB::raw('IFNULL(p.paid_amount, 0) as paid_amount')
        )
        ->get()
        ->map(function ($b) {
            $b->extra = max($b->paid_amount - $b->total_amount, 0);
            $b->due   = max($b->total_amount - $b->paid_amount, 0);
            return $b;
        });

    $totalAmount = $bookings->sum('total_amount');
    $totalPaid   = $bookings->sum('paid_amount');
    $totalExtra  = $bookings->sum('extra');
    $totalDue    = $bookings->sum('due');

    $expenses = DB::table('finance_transactions')
        ->whereDate('transaction_date', '>=', $from)
        ->whereDate('transaction_date', '<=', $to)
        ->where('status', 0)
        ->where('type', 'CP')
        ->where('balance_type', 'Dr')
        ->orderBy('transaction_date')
        ->get();

    $income  = $totalPaid;
    $expense = $expenses->sum('amount');
    $profit  = $income - $expense;

    return compact(
        'bookings', 'expenses', 'from', 'to',
        'totalAmount', 'totalPaid', 'totalExtra', 'totalDue',
        'income', 'expense', 'profit'
    );
}

public function financeReport(Request $request)
{
    // Default: ajker date
    $from = $request->from_date ?: now()->toDateString();
    $to   = $request->to_date   ?: now()->toDateString();

    return view('pages.room.booking.finance_report', $this->getFinanceData($from, $to));
}

public function financeReportPdf(Request $request)
{
    $request->validate([
        'from_date' => 'required|date',
        'to_date'   => 'required|date|after_or_equal:from_date',
    ]);

    $from = $request->from_date;
    $to   = $request->to_date;

    $pdf = Pdf::loadView('pages.room.booking.finance-report-pdf', $this->getFinanceData($from, $to))
        ->setPaper('A4', 'portrait');

    return $pdf->stream("finance-report-{$from}-to-{$to}.pdf");
}



public function invoice($booking_no)
{
    $bookings = Booking::with(['customer', 'room.room_type'])
        ->where('booking_no', $booking_no)
        ->orderBy('id')
        ->get();

    if ($bookings->isEmpty()) {
        return redirect()->route('booking.index')
            ->with(['message' => 'Booking not found', 'alert-type' => 'danger']);
    }

    $first = $bookings->first();

    $payments = PaymentDetail::with('paymentMethod')
        ->where('booking_no', $booking_no)
        ->orderBy('id')
        ->get();

    $gross    = (float) $bookings->sum('total_amount');
    $discount = (float) ($first->discount_amount ?? 0);   // discount proti row-e same, tai first() nilam
    $net      = $gross - $discount;
    $paid     = (float) $payments->sum('amount');
    $due      = max($net - $paid, 0);

    return view('pages.room.booking.invoice', compact(
        'booking_no', 'bookings', 'first', 'payments',
        'gross', 'discount', 'net', 'paid', 'due'
    ));
}


public function bookingDetailPdf(Request $request)
{
    [$from, $to] = $this->getDateRange($request);

    $statusMap = [0 => 'Pending', 1 => 'Approved', 2 => 'Canceled'];

    $bookings = $this->getBookingList($request->q, $from, $to)
        ->map(function ($group, $bookingNo) use ($statusMap) {
            $first    = $group->first();
            $gross    = (float) $group->sum('total_amount');
            $discount = (float) ($first->discount_amount ?? 0);
            $net      = $gross - $discount;
            $paid     = (float) $first->payments->sum('amount');

            return (object) [
                'booking_no' => $bookingNo,
                'booked_on'  => optional($first->created_at)->format('d M Y'),
                'customer'   => $first->customer->customer_name ?? '-',
                'mobile'     => $first->customer->customer_mobile ?? '',
                'status'     => $statusMap[(int) $first->Booking_status] ?? '-',
                'items'      => $group->map(fn($b) => (object) [
                    'room'      => $b->room->room_number ?? '-',
                    'check_in'  => $b->check_in_date,
                    'check_out' => $b->check_out_date,
                    'nights'    => $b->total_days,
                    'amount'    => (float) $b->total_amount,
                ])->values(),
                'gross'    => $gross,
                'discount' => $discount,
                'net'      => $net,
                'paid'     => $paid,
                'due'      => max($net - $paid, 0),
            ];
        })->values();

    $grandNet  = $bookings->sum('net');
    $grandPaid = $bookings->sum('paid');
    $grandDue  = $bookings->sum('due');
    $search    = $request->q;

    $pdf = Pdf::loadView(
        'pages.room.booking.booking_detail_pdf',
        compact('bookings', 'grandNet', 'grandPaid', 'grandDue', 'search', 'from', 'to')
    )->setPaper('a4', 'portrait');

    return $pdf->stream("booking-detail_{$from}_to_{$to}.pdf");
}

}
