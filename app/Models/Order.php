<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = ['customer_id','product_id','quantity'];

    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }

    protected $casts = ['created_at' => 'datetime:d-m-Y  h:i A'];
}
