<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{   
    public function viewcomplaints(){
        return view('common.complaints');
    }

    public function filecomplaint(){
        return view('customer.complaint');
    }

    public function index(){
        $complaint = Complaint::all();
        return response()->json($complaint);
    }

    public function store(string $id,Request $request){

        $validated = $request->validate([
            'product_id' => 'required|integer',
            'body' => 'required|string'
        ]);
        $validated['user_id'] = $id;
        Complaint::create($validated);

        return redirect('/welcome')->with('done','complaint registered successfully !');
    }
}
