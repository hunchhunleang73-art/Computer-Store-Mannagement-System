<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSpecification extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'cpu_id',
        'ram_id',
        'storage_id',
        'price',
        'qty'
    ];
    public function Product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function cpu()
    {
        return $this->belongsTo(Cpu::class,'cpu_id');
    }
    public function ram()
    {
        return $this->belongsTo(Ram::class, 'ram_id');
    }
    public function storage()
    {
        return $this->belongsTo(Storage::class,'storage_id');
    }
    public function Invoicedetail(){
        return $this->hasMany(InvoiceDetails::class);
    }
    public function PurchaseDetail(){
        return $this->hasMany(PurchaseDetails::class);
    }
}
