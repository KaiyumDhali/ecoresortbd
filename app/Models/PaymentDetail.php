<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    // Note: when $fillable is set, $guarded is ignored, so only $fillable is kept.
    protected $fillable = [
        'booking_no',
        'amount',
        'payment_method_id',
        'transaction_id',
        'sender_number',
        'payment_date',
        'received_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_no');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}