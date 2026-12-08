<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function forget(){
        return view('customer.forgetpass');
    }
    
    public function MakePassword(string $id){
        return view('customer.setpassword',compact('id'));
    }

    public function resetpassword(Request $request){

        $request->validate([
            'email' => 'required|string',
            'animal' => 'required|string',
            'car' => 'required|string'
        ]);

        $customer = User::where([
            'email' => $request->email,
            'animal' => $request->animal,
            'car' => $request->car,
            'role' => 'customer'
        ])->first();
        if(!$customer){
            
            return back()->withErrors("Cant't find matching records!");
        }

        return redirect("/password/set/{$customer->id}");
    }

    public function password(Request $request , string $id){
        
        $validated = $request->validate([
            'password' => 'required|confirmed|min:8'
        ]);
        $customer = User::findorfail($id);
        $validated['password'] = Hash::make($request->password);
        $customer->update($validated);
        $customer->refresh();   
        $customer->save();
        
        return redirect('/')->with('reset','password reset was successfull !');
    }  
}
