<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    public function vieworders(){
        return view('common.all_orders');
    }
    
    public function index(){

        if(Auth::user()->role == 'customer'){
            $orders = Order::with('product')->where('user_id', Auth::user()->id)->latest()->get();
            return view('customer.order_history',compact('orders'));
        }

        else{
            $orders = Order::latest()->get();
            return response()->json($orders);   
        }
        
    }

    public function store(string $ip,string $ic, Request $request){

        return DB::transaction(function () use ($ip, $ic, $request) {
            $Pinfo = Product::query()->lockForUpdate()->findOrFail($ip);
            $customer = User::query()->lockForUpdate()->findOrFail($ic);
            $quantity = $request->validate([
                'quantity' => 'required|integer|min:1'
            ]);
            $q = $quantity['quantity'];
            $amount = ($Pinfo->SP)*($q);
            if($customer->balance >= $amount){

                if($Pinfo->units_remaining >= $q ){
                    Order::create([
                        'user_id' => $customer->id,
                        'product_id' => $Pinfo->product_id,
                        'quantity' => $q
                    ]);
                    $Pinfo->increment('units_sold',$q);
                    $Pinfo->decrement('units_remaining',$q);
                    $customer->decrement('balance',$amount);
                    $customer->refresh();
                    session(['customer'=> $customer]);
                    $Pinfo->refresh();
                    return redirect('/welcome')->with('success','order placed successfully !');
                }

                return back()->withErrors('insufficient stock to buy ');
            }

            else{
                return redirect('/welcome')->with('failed', 'purchase failed : not sufficient balance !');
            }
        });
    }

    public function delete(string $id){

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

    public function details(string $cid, string $pid , string $oid){

        $order = Order::findorfail($oid);
        $customer = User::findorfail($cid);
        $product = Product::findorfail($pid);
        return view('common.order_details',compact('order','customer','product'));
    }
}
