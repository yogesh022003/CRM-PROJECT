<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManageStaffController extends Controller
{

    public function members(){
        return view('admin.staff_members');
    }

    public function newemployee(){
        return view('admin.Rstaff');
    }

    public function index(){
        
        $staff = User::Where(['role' => 'staff'])->get();
        return response()->json($staff);
    }

    public function store(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'salaray' => 'required|integer|min:4',
            'region' => 'required|string|min:2',
            'role' => 'required|string|min:2'
        ]);

        $validated['password'] = Hash::make($request->password);
        $role = strtolower($request->role);
        $validated['role'] = $role;
        User::create($validated);
        return redirect('/common/dashboard')->with('success',' staff member registered successfully !');
    }

    public function delete(string $id){
            
        $staff = User::query()->where([
            'role' => 'staff',
            'id'  =>    $id   ])->delete();
        return redirect('/common/dashboard')->with('fired','staff member fired successfully !');
    }
}
