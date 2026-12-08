<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function wallet(string $id){
        $customer = User::query()->where([
            'role' => 'customer',
            'id'   => $id
        ])->get();
        return view('customer.wallet',compact('customer'));
    }

    public function store (Request $request){
        $customer = User::query()->where([
            'role' => 'customer',
            'id'  => Auth::user()->id
        ])->first();
        $amount = $request->amount;
        $customer->increment('balance',$amount);
        $customer->refresh();
        session(['customer' => $customer]);
        return redirect('/welcome')->with('deposite','amount deposited successfully !');
    }
}
