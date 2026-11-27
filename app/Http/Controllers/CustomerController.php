<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isEmpty;

class CustomerController extends Controller
{
    public function register(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'region' => 'required|string|min:2',
            'animal' => 'required|string|min:2',
            'car' => 'required|string|min:2'
        ]);
        if($validated){
            $validated['password'] = bcrypt($request->password);
            Customer::create($validated);
            return redirect()->route('c.login')->with('registered','account created successfully !');
        }    
    }

    public function login(StaffRequest $request){

        $validated = $request->validated();

        $verify = Auth::guard('customer')->attempt($validated);
        Auth::guard('staff')->logout();
        
        
        if(!$verify){
            return redirect()->route('c.login')->with('failed','credentials were incorrect !');
            
        }

        $customer = Auth::guard('customer')->user();
        Auth::guard('customer')->login($customer);
        session(['customer' => $customer]);
        return redirect()->route('welcome');

    }

    public function logout(Request $request){

        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return view('Clogin');
    }

    public function wallet(string $id){
        $customer = Customer::findorfail($id);
        return view('/customer/wallet',compact('customer'));
    }

    public function order(string $ip,string $ic, Request $request){

        $Pinfo = Product::findorfail($ip);
        $customer = Customer::findorfail($ic);
        $quantity =  $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        $q = $quantity['quantity'];
        $amount = ($Pinfo->SP)*($q);
        if($customer->balance >= $amount) 
        {
            Order::create([
            'customer_id' => $customer->customer_id,
            'product_id' => $Pinfo->product_id,
            'quantity' => $q
            ]);
            $Pinfo->increment('units_sold',$q);
            $Pinfo->decrement('units_remaining',$q);
            $customer->decrement('balance',$amount);
            $customer->refresh();
            $customer->save();
            session(['customer'=> $customer]);
            $Pinfo->refresh();
            $Pinfo->save();

            return redirect()->route('welcome')->with('success','order placed successfully !');
        }
        else{
            return redirect()->route('welcome')->with('failed', 'purchase failed : not sufficient balance !');
        }
    }

    public function products(){

        $products = Product::all();

        return response()->json($products);


    }

    public function history(string $id){
       
        $orders = Order::with('product')->where('customer_id',$id)->latest()->get();
        
        return view('order_history',compact('orders'));
    }

    public function complaint(string $id,Request $request){

        $validated = $request->validate([
            'product_id' => 'required|integer',
            'body' => 'required|string'
        ]);
        $validated['customer_id'] = $id;
        Complaint::create($validated);

        return redirect()->route('welcome')->with('done','complaint registered successfully !');
    }

    public function deposite (Request $request){
        $customer = Customer::findorfail(session('customer')['customer_id']);
        $amount = $request->amount;
        $customer->increment('balance',$amount);
        $customer->refresh();
        $customer->save();
        session(['customer' => $customer]);
        return redirect()->route('welcome')->with('deposite','amount deposited successfully !');
    }

    public function cancel(string $id){

        $order = Order::findorfail($id);
        $product = Product::findorfail($order->product_id);
        $customer = Customer::findorfail($order->customer_id);
        $refund = (($product->SP)*($order->quantity))*(3/4);
        $customer->increment('balance',$refund);
        $customer->refresh();
        $customer->save();
        session(['customer' => $customer]);
        $product->increment('units_remaining',$order->quantity);
        $product->decrement('units_sold',$order->quantity);
        $product->refresh();
        $product->save();
        $order->delete();
        $order->refresh();
        
        return redirect()->route('welcome')->with('cancel','your order is cancelled successfully and 75% amount has been returned !');
    }

    public function search(Request $request){

        $request->validate([
            'search' => 'required|string|min:1'
        ]);
        $name = $request->search;
        $cid = session('customer')['customer_id'];
        $product = Product::where('name',$name)->first();

        if($product){
            return response()->json(['product' => $product,'id' => $cid]);
        }
        
        return response()->json(['error' => 'sorry product not found !']);

    }

    public function filterPrice(){
        
        $cid = session('customer')['customer_id'];
        $products = Product::orderBy('SP')->get();

        return response()->json(['products' => $products,'id' => $cid]);
        
    }

    public function prange(Request $request){

        $from = $request->from;
        $to = $request->to;

        if($request->filled('from') && $request->filled('to')){
            $product = Product::where('SP','>',($from-1))->where('SP','<',($to+1))->get();
            return response()->json($product);
        }

        $product = Product::all();
        return response()->json($product);

        
    }

    public function profile(string $id){

        $profile = Customer::findorfail($id);

        return view('/customer/profile',compact('profile'));
    }

    public function update(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|email',
            'region' => 'required|string|min:2',
            'animal' => 'required|string|min:2',
            'car' => 'required|string|min:2'
        ]);
        if($validated){
            /** @var \App\Models\Customer $customer */
            $customer = Auth::guard('customer')->user();
           
            $customer->update($validated);
            $customer->refresh();
            session(['customer' => $customer]);
            return redirect()->route('welcome')->with('updated','credentail updated successfully');
        }    
        
    }

    public function resetpassword(Request $request){

         $request->validate([
            'email' => 'required|string',
            'animal' => 'required|string',
            'car' => 'required|string'
        ]);

        $customer = Customer::where([
            'email' => $request->email,
            'animal' => $request->animal,
            'car' => $request->car
        ])->first();

        return redirect()->route('setpassword',$customer->customer_id);
    }

    public function setpassword(Request $request , string $id){
        
        $validated = $request->validate([
            'password' => 'required|confirmed|min:8'
        ]);
        $customer = Customer::findorfail($id);
        $validated['password'] = bcrypt($request->password);
        $customer->update($validated);
        $customer->refresh();   
        $customer->save();
        
        return redirect()->route('c.login')->with('reset','password reset was successfull !');
    }  

    public function verifypassword(Request $request){

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
            ]);
        $verify = Auth::guard('customer')->attempt($validated);

        if(!$verify){
            return redirect()->route('changepassword')->with('incorrect','password was incorrect!');
        }

        return redirect()->route('newpassword');
    }

    public function newpassword(Request $request){

        $validated = $request->validate(['password' => 'required|confirmed|min:8']);

        $validated['password'] = bcrypt($request->password);
         /** @var \App\Models\Customer $customer */
        $customer = Auth::guard('customer')->user();
        $customer->update($validated);
        $customer->refresh();
        $customer->save();

        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('c.login')->with('changed','password changed successfully !');

    }
}
