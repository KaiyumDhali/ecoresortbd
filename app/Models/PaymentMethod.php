<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',               // cash | bank | mobile_banking
        'account_name',
        'account_number',
        'requires_reference',
        'opening_balance',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'requires_reference' => 'boolean',
        'status'             => 'boolean',
    ];

    public function payments()
    {
        return $this->hasMany(PaymentDetail::class, 'payment_method_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order');
    }

    /**
     * Current balance of this account = opening balance + all received payments.
     */
    public function getBalanceAttribute(): float
    {
        return (float) $this->opening_balance + (float) $this->payments()->sum('amount');
    }
}