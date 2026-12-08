<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class ChangePasswordController extends Controller
{
    public function changepassword(){
        return view('customer.changepassword');
    }

    public function password(){
        return view('customer.newpassword');
    }

    public function verifypassword(Request $request){

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
            ]);
        $verify = Auth::attempt($validated);

        if(!$verify){
            return back()->withErrors('email or password is wrong');
        }    

        return redirect('/password');
    }

    public function newpassword(Request $request){
        
        $validated = $request->validate(['password' => 'required|confirmed|min:8']);
        $validated['password'] = Hash::make($request->password);
        $customer = User::query()->where([
            'role' => 'customer',
            'id'   => Auth::user()->id  
        ])->get();
        $customer->update($validated);
        $customer->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('changed','password changed successfully !');

    }
}
