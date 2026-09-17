<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetails extends Model
{
    use HasFactory;
    protected $fillable = ['purchase_id','product_specification_id','qty','price','subtotal'];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function productSpecification()
    {
        return $this->belongsTo(ProductSpecification::class);
    }
}
