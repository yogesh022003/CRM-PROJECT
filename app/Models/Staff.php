<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Staff extends Authenticatable
{
    use HasApiTokens,HasFactory,Notifiable;
    protected $primaryKey = 'Staff_id';
    protected $fillable = ['name','email','password','salaray','region','role'];
    protected $casts = ['created_at' => 'datetime:d-m-Y'];
}
