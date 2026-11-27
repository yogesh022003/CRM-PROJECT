<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class Customer extends Authenticatable
{
    use HasApiTokens,Notifiable,HasFactory;

    protected $primaryKey = 'customer_id';
    protected $fillable = ['name','email','password','region','animal','car'];
    protected $casts = ['created_at' => 'datetime:d-m-Y'];
}
