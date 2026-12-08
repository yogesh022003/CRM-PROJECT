<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ManageCustomerController extends Controller
{
    public function viewcustomers(){
        return view('common.all_customers');
    }

    public function updateprofile(){
        return view('customer.update');
    }

    public function signup(){
        return view('customer.signup');
    }

    public function index(){

        $customers = User::Where(['role' => 'customer'])->get();
        return response()->json($customers);
    }

    public function store(Request $request){
         $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'region' => 'required|string|',
            'animal' => 'required|string|',
            'car' => 'required|string|',
            
        ]);
        
            $password = Hash::make($request->password);
            $validated['password'] = $password;
            $validated['role'] = 'customer';
            User::create($validated);
            return redirect('/');
           
    }

    public function profile(string $id){

        if(Auth::user()->role == 'customer'){
            $profile = User::query()->where([
            'role' => 'customer',
            'id'   =>  $id
            ])->first();
            return view('customer.profile',compact('profile'));
        }

        else{

            $profile = User::query()->where([
            'role' => 'customer',
            'id'   =>  $id
            ])->get();
            $order = Order::with('product')->where('user_id',$id)->latest()->get();
            $complaint = Complaint::with('customer')->where('user_id',$id)->latest()->get();
    
            return view('common.C_profile',compact('profile','order','complaint'));
        }
        
    }

    public function update(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|email',
            'region' => 'required|string|',
            'animal' => 'required|string|',
            'car' => 'required|string|',
        ]);
        if($validated){
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->update($validated);
            return redirect('/welcome')->with('updated','profile updated successfully!');
        }    

        return back()->withErrors('please enter valid credentials!');
    }
}
