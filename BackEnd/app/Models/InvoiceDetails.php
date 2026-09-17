<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceDetails extends Model
{
    use HasFactory;
     protected $fillable = [
        'invoice_id',
        'product_specification_id',
        'qty',
        'price',
        'subtotal'
    ];

     public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function productSpecification()
    {
        return $this->belongsTo(ProductSpecification::class);
    }
}
