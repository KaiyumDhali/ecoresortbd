<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\FrontendBookings;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontendBookingController extends Controller
{
    /**
     * Public booking request. Always created as "pending" (0); staff confirm it in the admin panel.
     * Disabled unless FRONTEND_BOOKING_ENABLED=true (the site currently takes reservations by phone).
     */
    public function frontendbookRoom(Request $request)
    {
        abort_unless(config('resort.frontend_booking_enabled'), 404);

        $data = $request->validate([
            'room_id'          => ['required', 'integer', 'exists:rooms,id'],
            'customer_name'    => ['required', 'string', 'max:120'],
            'customer_phone'   => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'customer_address' => ['required', 'string', 'max:255'],
            'arrival_date'     => ['required', 'date', 'after_or_equal:today'],
            'departure_date'   => ['required', 'date', 'after_or_equal:arrival_date'],
        ], [
            'customer_phone.regex' => 'Please enter a valid Bangladeshi mobile number (01XXXXXXXXX).',
        ]);

        $in  = Carbon::parse($data['arrival_date'])->startOfDay();
        $out = Carbon::parse($data['departure_date'])->startOfDay();

        try {
            $bookingNumber = DB::transaction(function () use ($data, $in, $out) {
                $room = Room::where('id', $data['room_id'])->where('status', 1)->lockForUpdate()->first();
                if (!$room) {
                    abort(422, 'This room is not available.');
                }

                // Same inclusive-date overlap rule used by search(); cancelled (2) bookings are ignored.
                $taken = FrontendBookings::where('room_id', $room->id)
                    ->where('Booking_status', '!=', 2)
                    ->where('check_in_date', '<=', $out->toDateString())
                    ->where('check_out_date', '>=', $in->toDateString())
                    ->lockForUpdate()
                    ->exists();
                if ($taken) {
                    abort(409, 'taken');
                }

                $customer = Customer::firstOrCreate(
                    ['customer_mobile' => $data['customer_phone']],
                    ['customer_name' => $data['customer_name'], 'customer_address' => $data['customer_address']]
                );

                $counter = DB::table('invoiceno')->lockForUpdate()->first('booking_no');
                $next = (int) $counter->booking_no;
                DB::table('invoiceno')->update(['booking_no' => $next + 1]);
                $bookingNo = 'BO' . str_pad($next, 6, '0', STR_PAD_LEFT);

                $days = $out->diffInDays($in) + 1;

                FrontendBookings::create([
                    'room_id'        => $room->id,
                    'customer_id'    => $customer->id,
                    'total_days'     => $days,
                    'total_amount'   => $room->price_per_night * $days,
                    'Booking_status' => 0,
                    'booking_no'     => $bookingNo,
                    'check_in_date'  => $in->toDateString(),
                    'check_out_date' => $out->toDateString(),
                ]);

                return $bookingNo;
            });
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            if ($e->getStatusCode() === 409) {
                return back()->withInput()->withErrors(['room_id' => 'Sorry, this room was just booked for those dates. Please pick other dates.']);
            }
            throw $e;
        }

        return back()->with('success', "Booking request received! Reference: {$bookingNumber}. We will call you to confirm.");
    }
}
