<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $primaryKey = 'complaint_no';
    protected $fillable = ['product_id','user_id','body'];

    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }

    public function customer(){
        return $this->belongsTo(User::class,'id');
    }

    protected $casts = ['created_at' => 'datetime:d-m-Y h:i A'];
}
