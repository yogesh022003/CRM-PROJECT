<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $primaryKey = 'complaint_no';
    protected $fillable = ['product_id','customer_id','body'];

    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }

    public function customer(){
        return $this->belongsTo(Customer::class,'customer_id');
    }

    protected $casts = ['created_at' => 'datetime:d-m-Y'];
}
