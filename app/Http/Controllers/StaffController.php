<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Http\Resources\customerResource;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Pest\Arch\Support\ReflectionClassForFunction;

class StaffController extends Controller
{
    public function login (StaffRequest $request){

        $validated = $request->validated();
       
        $verify = Auth::guard('staff')->attempt($validated);
        Auth::guard('customer')->logout();
        
        
        if(!$verify){
            return response()->json([
                'ERROR' => 'please check your credentials', 
            ]);
        }
        $customers = Customer::count();
        $orders = Order::count();
        $products = Product::count();
        $complaints = Complaint::count();
        $staff = Auth::guard('staff')->user();
        Auth::guard('staff')->login($staff);
        session(['staff' => $staff , 'cus' => $customers , 'ord' => $orders , 'pro' => $products , 'com' => $complaints]);
        
        return redirect()->route('Wstaff');
    }

    public function logout(Request $request){

        Auth::guard('staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return view('stafflogin');        
    }

    public function all_customers(){

        $customers = Customer::all();

        return response()->json($customers);
    }

    public function C_profile(string $id){

        $profile = Customer::find($id);
        $order = Order::with('product')->where('customer_id',$id)->latest()->get();
        $complaint = Complaint::with('customer')->where('customer_id',$id)->latest()->get();

        return view('C_profile',compact('profile','order','complaint'));
    }

    public function orders(){

        $orders = Order::latest()->get();
         
        return response()->json($orders);
    }

    public function quantity(){
        $orders = Order::orderBy('quantity','desc')->get();
        
        return response()->json($orders);
    }

    public function orderDetails(string $cid, string $pid , string $oid){

            $order = Order::findorfail($oid);
            $customer = Customer::findorfail($cid);
            $product = Product::findorfail($pid);

            return view('order_details',compact('order','customer','product'));
    }

    public function stocks(){

        $product = Product::all();

        return response()->json($product);
    }

    public function add_stocks(Request $request , string $id){
        $validated = $request->validate([
            'quantity' => 'integer|required|min:1'
        ]);

        $quantity = $validated['quantity']; 

        $product = Product::findorfail($id);

        $product->increment('units_remaining',$quantity);
        $product->refresh();
        $product->save();

        return redirect()->route('Wstaff');
    }

    public function Pregister(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:1',
            'description' =>'required|string|min:1',
            'CP' => 'required|integer',
            'SP' => 'required|integer',
            'units_sold' => 'required|integer',
            'units_remaining' => 'required|integer'
        ]);

        Product::create($validated);

        return redirect()->route('Wstaff')->with('register','product registered successfully !');
    }

    public function complaint(){
        $complaint = Complaint::all();
        return view('/staff/complaints',compact('complaint'));
    }
}
