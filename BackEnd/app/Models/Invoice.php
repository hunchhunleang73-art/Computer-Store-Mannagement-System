<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [

        'invoice_no',
        'user_id',
        'customer_id',
        'invoice_date',

        'subtotal',
        'discount_percent',
        'discount_amount',
        'total_amount',

        'status',

        // Payment
        'payment_method',
        'payment_currency',
        'payment_amount',
        'payment_reference',
        'payment_transaction_id',
        'payment_md5',
        'payment_qr',
        'paid_at',
    ];
        protected $casts = [

        'invoice_date' => 'date',

        'subtotal' => 'decimal:2',

        'discount_percent' => 'decimal:2',

        'discount_amount' => 'decimal:2',

        'total_amount' => 'decimal:2',

        'payment_amount' => 'decimal:2',

        'paid_at' => 'datetime',

    ];

     public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function invoiceDetails()
    {
        return $this->hasMany(InvoiceDetails::class);
    }

        public function user()
    {
        return $this->belongsTo(User::class);
    }
}

