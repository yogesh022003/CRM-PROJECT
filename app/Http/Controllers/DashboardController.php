<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(){
        return view('common.Wstaff');
    }

    public function welcome(){
        return view('customer.welcome');
    }
}
