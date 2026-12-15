<?php

namespace App\Http\Controllers\Room;


use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomType;
use validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\CustomerLedger;
use Auth;
use Carbon\Carbon;


class PaymentDetailController extends Controller
{

    public function index()
    {
        //
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'booking_no'        => 'required|string|max:50',
            'amount'            => 'required|numeric|min:1',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'transaction_id'    => 'nullable|string|max:100',
            'sender_number'     => 'nullable|string|max:30',
        ]);

        $bookingNo = $request->booking_no;
        $amount    = round((float) $request->amount, 2);

        DB::transaction(function () use ($request, $bookingNo, $amount) {

            // ---- Payment method ----
            $method = PaymentMethod::active()->find($request->payment_method_id);
            if (!$method) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'The selected payment method is not available.',
                ]);
            }

            $transactionId = $method->type === 'cash' ? null : (trim((string) $request->transaction_id) ?: null);
            $senderNumber  = $method->type === 'mobile_banking' ? (trim((string) $request->sender_number) ?: null) : null;

            if ($method->requires_reference) {
                if (!$transactionId) {
                    throw ValidationException::withMessages([
                        'transaction_id' => "Transaction / reference number is required for {$method->name} payments.",
                    ]);
                }

                $duplicate = PaymentDetail::where('payment_method_id', $method->id)
                    ->where('transaction_id', $transactionId)
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'transaction_id' => "This {$method->name} transaction ID has already been recorded.",
                    ]);
                }
            }

            // ---- Booking totals (locked so two users can't overpay at the same time) ----
            $bookings = Booking::where('booking_no', $bookingNo)->lockForUpdate()->get();
            if ($bookings->isEmpty()) {
                throw ValidationException::withMessages(['booking_no' => 'Booking not found.']);
            }

            $discount   = (float) ($bookings->first()->discount_amount ?? 0);
            $netPayable = (float) $bookings->sum('total_amount') - $discount;
            $received   = (float) PaymentDetail::where('booking_no', $bookingNo)->sum('amount');
            $due        = round($netPayable - $received, 2);

            if ($due <= 0) {
                throw ValidationException::withMessages(['amount' => 'This booking is already fully paid.']);
            }

            if ($amount > $due) {
                throw ValidationException::withMessages([
                    'amount' => 'Amount cannot be more than the due amount (' . number_format($due, 2) . ').',
                ]);
            }

            // ---- Save payment ----
            PaymentDetail::create([
                'booking_no'        => $bookingNo,
                'amount'            => $amount,
                'payment_method_id' => $method->id,
                'transaction_id'    => $transactionId,
                'sender_number'     => $senderNumber,
                'payment_date'      => now()->toDateString(),
                'received_by'       => Auth::id(),
            ]);

            // ---- Mark as paid when nothing is left (discount included) ----
            if (round($due - $amount, 2) <= 0) {
                DB::table('bookings')
                    ->where('booking_no', $bookingNo)
                    ->update(['payment_status' => 1]);
            }
        });

        return redirect()->back()->with([
            'message' => 'Successfully Paid!',
            'alert-type' => 'success'
        ]);
    }


    public function show(PaymentDetail $paymentDetail)
    {
        //
    }

    public function edit($id)
    {
        $bookingNo = $id;

        $booking = Booking::where('booking_no', $id)->with('customer', 'room')->get()->groupBy('booking_no');
        abort_if($booking->isEmpty(), 404);

        $firstBooking = $booking[$id]->first() ?? null;
        $bookingTotalSum = Booking::where('booking_no', $id)->sum('total_amount');
        $bookingTotalAmount = $bookingTotalSum;
        $discount = $firstBooking->discount_amount ?? 0;
        $totalReceivedSum = PaymentDetail::where('booking_no', $id)->sum('amount');
        $totalReceived = PaymentDetail::with(['paymentMethod', 'receiver'])
            ->where('booking_no', $id)
            ->orderBy('id')
            ->get();

        $dueAmount = round($bookingTotalSum - $discount - $totalReceivedSum, 2);
        $paymentMethods = PaymentMethod::active()->get();

        return view('pages.room.payment.payment-add', compact(
            'bookingNo', 'bookingTotalSum', 'firstBooking', 'booking', 'bookingTotalAmount',
            'totalReceived', 'totalReceivedSum', 'discount', 'dueAmount', 'paymentMethods'
        ));
    }

    public function receipt($id)
    {
        $payment = PaymentDetail::with(['paymentMethod', 'receiver'])->findOrFail($id);
        $bookingNo = $payment->booking_no;

        $bookings = Booking::where('booking_no', $bookingNo)->with('customer', 'room')->get();
        $firstBooking = $bookings->first();

        $bookingTotalSum = $bookings->sum('total_amount');
        $discount = $firstBooking->discount_amount ?? 0;

        // Ei payment dhore ekhon porjonto mot paid
        $paidTillNow = PaymentDetail::where('booking_no', $bookingNo)
            ->where('id', '<=', $payment->id)
            ->sum('amount');

        $dueAmount = $bookingTotalSum - $discount - $paidTillNow;

        return view('pages.room.payment.money-receipt', compact(
            'payment', 'bookingNo', 'bookings', 'firstBooking',
            'bookingTotalSum', 'discount', 'paidTillNow', 'dueAmount'
        ));
    }

    public function update(Request $request, $id) {}


    public function destroy(PaymentDetail $paymentDetail)
    {
        //
    }
}