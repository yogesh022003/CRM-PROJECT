<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

route::get('/test',function(){
    return view('/admin/test');
})->name('test');



//Admin controller routes

Route::post('/Alogin',[AdminController::class,'login'])->name('admin.login');

route::get('/Alogin',function(){
    return view('Alogin');
})->name('Alogin');

Route::middleware(['admin'])->group(function(){


route::get('/register_member',function(){
    return view('Rstaff');
})->name('register_staff');



Route::get('/staff_members',function(){
    return view('/admin/staff_members');
})->name('admin.staff');

Route::get('/all_products',function(){
    return view('/admin/products');
})->name('view_products');


Route::post('/Alogout',[AdminController::class,'logout'])->name('admin.logout');


Route::post('/register',[AdminController::class,'S_register'])->name('admin.staff.register');

Route::get('/fire/{id}',[AdminController::class,'fire'])->name('admin.fire');
Route::get('/bysalary',[AdminController::class,'bysalary'])->name('admin.bysalary');
Route::get('/region',[AdminController::class,'region'])->name('admin.region');
Route::post('/role',[AdminController::class,'role'])->name('admin.role');
Route::get('/products',[AdminController::class,'product'])->name('admin.product');
Route::get('/removeProduct/{id}',[AdminController::class,'P_remove'])->name('admin.P_remove');


});


//staff contoller routes
    Route::post('/Slogin',[StaffController::class,'login'])->name('S.login');

    Route::get('/Slogin',function(){
        return view('stafflogin');
    })->name('s.login');

Route::middleware(['staff','admin'])->group(function(){

    
    Route::get('/Wstaff',function(){
       return view('Wstaff');
    })->name('Wstaff');

    Route::get('/all_orders',function(){
        return view('all_orders');
    })->name('all_orders');

    Route::get('/register_product',function(){
        return view('P_register');
    })->name('Pregister');

    Route::get('/view_stocks',function(){
        return view('stocks');
    })->name('view_stocks');

    Route::get('/customers',function(){
        return view('all_customers');
    })->name('view_customers');
    
    Route::post('/add_stocks/{id}',[StaffController::class,'add_stocks'])->name('staff.add_stocks');
    Route::post('/Slogout',[StaffController::class,'logout'])->name('staff.logout');
    Route::get('/C_profile/{id}',[StaffController::class,'C_profile'])->name('C_profile');
    Route::get('/all_customers',[StaffController::class,'all_customers'])->name('all_customers');
    Route::get('/orders',[StaffController::class,'orders'])->name('staff.orders');
    Route::get('/quantity',[StaffController::class,'quantity'])->name('staff.quantity');
    Route::get('/details/{cid}/{pid}/{oid}',[StaffController::class,'orderDetails'])->name('staff.orderDetails');
    Route::get('/stocks',[StaffController::class,'stocks'])->name('staff.stocks');
    Route::post('/Pregister',[StaffController::class,'Pregister'])->name('staff.Pregister');
    Route::get('/all_complaints',[StaffController::class,'complaint'])->name('staff.complaint');
    

});



//customer controller routes

Route::get('/welcome',function(){
    return view('/customer/welcome');
})->name('welcome');

Route::get('/signup',function(){
    return view('registration');
})->name('c.signup');


Route::get('/',function(){
    return view('Clogin');
})->name('c.login');

Route::get('/forgetpassword',function(){
    return view('/customer/forgetpass');
})->name('forgetpass');

Route::get('/setpassword/{id}',function($id){
    return view('/customer/setpassword',compact('id'));
})->name('setpassword');

 
Route::post('/resetpassword',[CustomerController::class,'resetpassword'])->name('customer.resetpassword');
Route::post('/setpassword/{id}',[CustomerController::class,'setpassword'])->name('customer.setpassword');
Route::post('/signup',[CustomerController::class,'register'])->name('customer.register');
Route::post('/Clogin',[CustomerController::class,'login'])->name('customer.login');

Route::middleware(['customer'])->group(function(){

   Route::get('/buy_products',function(){
        return view('buy_products');
    })->name('buy_products');


    Route::get('/Update',function(){
        return view('/customer/update');
    })->name('update');

    Route::get('/changepassword',function(){
        return view('/customer/changepassword');
    })->name('changepassword');

    Route::get('/newpassword',function(){
        return view('/customer/newpassword');
    })->name('newpassword');

    Route::get('/complaints',function(){
        return view('complaint');
    })->name('complaint');

    Route::get('/purchase',[CustomerController::class,'products'])->name('customer.products');
    Route::get('/Wallet/{id}',[CustomerController::class,'wallet'])->name('customer.wallet');
    Route::post('/order/{ip}/{ic}',[CustomerController::class,'order'])->name('customer.order');
    Route::get('/history/{id}',[CustomerController::class,'history'])->name('customer.history');
    Route::post('/complaint/{id}',[CustomerController::class,'complaint'])->name('customer.complaint'); 
    Route::post('/logout',[CustomerController::class,'logout'])->name('customer.logout');   
    Route::post('/deposited',[CustomerController::class,'deposite'])->name('customer.deposite');
    Route::get('/cancel/{id}',[CustomerController::class,'cancel'])->name('customer.cancel');
    Route::post('/search',[CustomerController::class,'search'])->name('customer.search');
    Route::get('/filter',[CustomerController::class,'filterPrice'])->name('customer.filterPrice');
    Route::post('/prange',[CustomerController::class,'prange'])->name('customer.prange');
    Route::get('/profile/{id}',[CustomerController::class,'profile'])->name('customer.profile');
    Route::post('/update',[CustomerController::class,'update'])->name('customer.update');
    Route::post('/verifypassword',[CustomerController::class,'verifypassword'])->name('customer.verifypassword');
    Route::post('/newpassword',[CustomerController::class,'newpassword'])->name('customer.newpassword');
});


















