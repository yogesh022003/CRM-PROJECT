<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function LoginPage(){
        if(!Auth::check()){
            return view('common.loginpage');
        }
        return redirect('/CheckRole');
    }

    public function login(Request $request) {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' =>'required|string|min:8',
        ]);
        $verify = Auth::attempt($validated);
        if(!$verify){
            return back()->withErrors([
                'invalid' => 'credentials were incorrect'
            ]);
        }
        return $this->CheckRole();
    }

    public function CheckRole(){
        $user = Auth::user();
        $currentRole = strtolower($user->role);
        
        //checking roles       
        switch ($currentRole){
            case "admin":
                $customers = User::where(['role' => 'customer'])->count();
                $orders = Order::count();
                $products = Product::count();
                $complaints = Complaint::count();
                session(['admin' => $user , 'cus' => $customers , 'ord' => $orders , 'pro' => $products , 'com' => $complaints]);
                return redirect('/common/dashboard');
            case "staff": 
                $customers = User::where(['role' => 'customer'])->count();
                $orders = Order::count();
                $products = Product::count();
                $complaints = Complaint::count();
                session(['staff' => $user , 'cus' => $customers , 'ord' => $orders , 'pro' => $products , 'com' => $complaints]);
                return redirect('/common/dashboard');
            case "customer":
                Auth::login($user);
                session(['customer' => $user]);
                return redirect('/welcome');   
            default:
                return back()->withErrors('no such role exists');
        }
    }

    public function logout(){
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    }

}
