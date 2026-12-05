<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\MockObject\Stub\ReturnReference;

class AuthController extends Controller
{
    public function SignupPage(){
        return view('customer.signup');
    }

    public function LoginPage(){
        if(!Auth::check()){
            return view('common.loginpage');
        }
        return redirect('/CheckRole');
    }

    public function ForgetPassword(){
        return view('customer.forgetpass');
    }
    
    public function MakePassword(string $id){
        return view('customer.setpassword',compact('id'));
    }

    public function signup(Request $request){
         $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'region' => 'required|string|',
            'animal' => 'required|string|',
            'car' => 'required|string|',
            'role' => 'required|string'
            
        ]);
        
            $password = Hash::make($request->password);
            $validated['password'] = $password;
            User::create($validated);
            return redirect('/');
           
    }


    public function login(Request $request) {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' =>'required|string|min:8',
            'role' =>'required|string'
        ]);
        if(!Auth::attempt($validated)){
            return back()->withErrors([
                'invalid' => 'credentials were incorrect'
            ]);
        }
        return redirect('CheckRole');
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

        return redirect("/MakePassword/{$customer->id}");
    }

    public function setpassword(Request $request , string $id){
        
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

    public function logout(){
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    }

}
