<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommonController extends Controller
{

    public function dashboard(){
        return view('common.Wstaff');
    }

    public function newemployee(){
        return view('admin.Rstaff');
    }

    public function members(){
        return view('admin.staff_members');
    }

    public function ViewProducts(){
        return view('admin.products');
    }

    public function ViewCustomers(){
        return view('common.all_customers');
    }

    public function ViewOrders(){
        return view('common.all_orders');
    }

    public function ViewStocks(){
        return view('common.stocks');
    }

    public function NewProduct(){
        return view('common.P_register');
    }

    public function ViewComplaints(){
        return view('common.complaints');
    }

    public function S_register(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'salaray' => 'required|integer|min:4',
            'region' => 'required|string|min:2',
            'role' => 'required|string|min:2'
        ]);

        $validated['password'] = bcrypt($request->password);
        $role = strtolower($request->role);
        $validated['role'] = $role;
        User::create($validated);
        return redirect('/common/dashboard')->with('success',' staff member registered successfully !');
        

        
    }

    public function fire(string $id){
            
        $staff = User::findorfail($id);
        $staff->delete();
        $staff->refresh();

        return redirect()->route('')->with('fired','staff member fired successfully !');
    }

    public function bysalary(){

        $staff = User::whereNotNull('salaray')->orderBy('salaray','desc')->get();

        return response()->json($staff);
    }

    public function staff(){
        
        $staff = User::Where(['role' => 'staff'])->get();
        
        return response()->json($staff);
        

    }


    public function products(){

        $products = Product::all();

        return response()->json($products);
    }

    public function P_remove(string $id){

        $product = Product::findorfail($id);
        $product->delete();
        $product->refresh();
        $pro = Product::count();
        session(['pro' => $pro]);
        return redirect()->route('')->with('removed','product has been removed successfully !');
    }

    public function customers(){

        $customers = User::Where(['role' => 'customer'])->get();

        return response()->json($customers);
    }

    public function Profile(string $id){

        $profile = User::find($id);
        $order = Order::with('product')->where('user_id',$id)->latest()->get();
        $complaint = Complaint::with('customer')->where('user_id',$id)->latest()->get();

        return view('common.C_profile',compact('profile','order','complaint'));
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
        $customer = User::findorfail($cid);
        $product = Product::findorfail($pid);
        return view('common.order_details',compact('order','customer','product'));
    }

    public function stocks(){

        $product = Product::all();

        return response()->json($product);
    }

    public function AddStocks(Request $request , string $id){
        $validated = $request->validate([
            'quantity' => 'integer|required|min:1'
        ]);

        $quantity = $validated['quantity']; 

        $product = Product::findorfail($id);

        $product->increment('units_remaining',$quantity);
        $product->refresh();
        $product->save();

        return redirect('/common/dashboard')->with('added','Stocks added Successfully!');
    }

    public function RegisterProduct(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:1',
            'description' =>'required|string|min:1',
            'CP' => 'required|integer',
            'SP' => 'required|integer',
            'units_sold' => 'required|integer',
            'units_remaining' => 'required|integer'
        ]);

        Product::create($validated);

        return redirect('/common/dashboard')->with('registered','product registered successfully !');
    }

    public function complaints(){
        $complaint = Complaint::all();
        
        return response()->json($complaint);
    }

}
