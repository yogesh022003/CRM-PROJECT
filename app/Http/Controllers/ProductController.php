<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function products(){
        return view('customer.buy_products');
    }

    public function newproduct(){
        return view('common.P_register');
    }

     public function ViewProducts(){
        return view('admin.products');
    }

    public function index(){

        if(Auth::user()->role == 'customer'){
            $product = Product::query()->select('product_id','name','description','SP')->get();
            return response()->json($product);
        }

        else{
            $product = Product::all();
            return response()->json($product);
        }
        
    }

    public function store(Request $request){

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

    public function delete(string $id){

        $product = Product::findorfail($id);
        $product->delete();
        $pro = Product::count();
        session(['pro' => $pro]);
        return redirect('/common/dashboard')->with('removed','product has been removed successfully !');
    }

    public function filter(Request $request){

        $from = $request->from;
        $to = $request->to;

        if($request->filled('from') && $request->filled('to')){
            $product = Product::where('SP','>',($from-1))->where('SP','<',($to+1))->get();
            return response()->json($product);
        }

        $product = Product::all();
        return response()->json($product);

        
    }
}
