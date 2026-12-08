<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function ViewStocks(){
        return view('common.stocks');
    }

    public function index(){

        $product = Product::all();
        return response()->json($product);
    }

    public function store(Request $request , string $id){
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
}
