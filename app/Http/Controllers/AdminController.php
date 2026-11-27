<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Http\Client\StrayRequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\StaticAnalysisCacheNotConfiguredException;

class AdminController extends Controller
{
    public function login(Request $request){
        
        
        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'admin_key' => 'required|string|min:4',
        ]);
        $credentials = $request->only('email','password');
        $verify = Auth::guard('admin')->attempt($credentials);

        if(!$verify){
            return response()->json('credentials were incorrect !');
        }
        
        $admin = Auth::guard('admin')->user();
        Auth::guard('admin')->login($admin);
        
        $customers = Customer::count();
        $orders = Order::count();
        $products = Product::count();
        $complaints = Complaint::count();
        session(['admin' => $admin , 'cus' => $customers , 'ord' => $orders , 'pro' => $products , 'com' => $complaints]);
        
        return redirect()->route('Wstaff');
    }

    public function logout(Request $request){
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return view('Alogin');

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

        if($validated){
            $validated['password'] = bcrypt($request->password);
            Staff::create($validated);
            return redirect()->route('Wstaff')->with('success',' staff member registered successfully !');
        }

        return false;
    }

   

    

    public function fire(string $id){

        $staff = Staff::findorfail($id);
        $staff->delete();
        $staff->refresh();

        return redirect()->route('Wstaff')->with('fired','staff member fired successfully !');
    }

    public function bysalary(){

        $staff = Staff::orderBy('salaray','desc')->get();

        return response()->json($staff);
    }

    public function region(){
        
        $staff = Staff::all();
        
        return response()->json($staff);
        

    }

     public function role(Request $request){
        
        $role = $request->role;
        $staff = Staff::where(['role' => $role])->get();

        if($staff->isEmpty()){

            return redirect()->route('notfound')->with('role','no members of this role');
        }

        return view('/admin/staff_role',compact('staff','role'));

    }

    public function product(){

        $products = Product::all();

        return response()->json($products);
    }

    public function P_remove(string $id){

        $product = Product::findorfail($id);
        $product->delete();
        $product->refresh();

        return redirect()->route('Wstaff')->with('removed','product has been removed successfully !');
    }

}
