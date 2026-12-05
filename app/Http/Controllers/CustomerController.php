<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\isEmpty;

class CustomerController extends Controller
{

    public function welcome(){
        return view('customer.welcome');
    }

    public function products(){
        return view('customer.buy_products');
    }

    public function FileComplaint(){
        return view('customer.complaint');
    }

    public function UpdateProfile(){
        return view('customer.update');
    }

    public function ChangePassword(){
        return view('customer.changepassword');
    }

    public function Password(){
        return view('customer.newpassword');
    }


    public function wallet(string $id){
        $customer = User::findorfail($id);
        return view('customer.wallet',compact('customer'));
    }

    public function OrderProduct(string $ip,string $ic, Request $request){

        $Pinfo = Product::findorfail($ip);
        $customer = User::findorfail($ic);
        $quantity =  $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        $q = $quantity['quantity'];
        $amount = ($Pinfo->SP)*($q);
        if($customer->balance >= $amount) 
        {
            Order::create([
            'user_id' => $customer->id,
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

            return redirect('/welcome')->with('success','order placed successfully !');
        }
        else{
            return redirect('/welcome')->with('failed', 'purchase failed : not sufficient balance !');
        }
    }

    

    public function purchase(){

        $products = Product::all();

        return response()->json($products);


    }

    public function history(string $id){
       
        $orders = Order::with('product')->where('user_id',$id)->latest()->get();
        
        return view('customer.order_history',compact('orders'));
    }

    public function complaint(string $id,Request $request){

        $validated = $request->validate([
            'product_id' => 'required|integer',
            'body' => 'required|string'
        ]);
        $validated['user_id'] = $id;
        Complaint::create($validated);

        return redirect('/welcome')->with('done','complaint registered successfully !');
    }

    public function deposite (Request $request){
        $customer = User::findorfail(session('customer')['id']);
        $amount = $request->amount;
        $customer->increment('balance',$amount);
        $customer->refresh();
        $customer->save();
        session(['customer' => $customer]);
        return redirect('/welcome')->with('deposite','amount deposited successfully !');
    }

    public function CancelOrder(string $id){

        $order = Order::findorfail($id);
        $product = Product::findorfail($order->product_id);
        $customer = User::findorfail($order->user_id);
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
        
        return redirect('/welcome')->with('cancel','your order is cancelled successfully and 75% amount has been returned !');
    }


    public function range(Request $request){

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

        $profile = User::findorfail($id);

        return view('customer.profile',compact('profile'));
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
            $customer = Auth::user();
           
            $customer->update($validated);
            $customer->refresh();
            session(['customer' => $customer]);
            return redirect('/welcome')->with('updated','credentail updated successfully');
        }    
        
    }

    public function verifypassword(Request $request){

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
            ]);
        $verify = Auth::attempt($validated);

        if(!$verify){
            return redirect('/ChangePassword')->with('incorrect','credentials were incorrect!');
        }

        return redirect('/password');
    }

    public function newpassword(Request $request){
        
        $validated = $request->validate(['password' => 'required|confirmed|min:8']);
        $validated['password'] = Hash::make($request->password);
        $customer = User::findorfail(session('customer')['id']);
        $customer->update($validated);
        $customer->refresh();
        $customer->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('changed','password changed successfully !');

    }
}
