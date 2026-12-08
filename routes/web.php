<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ManageCustomerController;
use App\Http\Controllers\ManageStaffController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;



Route::group(['middleware' => ["role:admin"], "prefix" => "admin"], function(){
    
    Route::get  ('/staff',                    [ManageStaffController::class,'index'             ]);
    Route::get  ('/employee/register',        [ManageStaffController::class,'newemployee'    ]);
    Route::get  ('/employee',                 [ManageStaffController::class,'members'        ]);
    Route::post ('/hired',                    [ManageStaffController::class,'store'          ]);
    Route::get  ('/fire/{id}',                [ManageStaffController::class,'delete'         ]); 

});

Route::group(['middleware' => ["role:customer"]], function(){
    
    Route::get  ('/profile/update',           [ManageCustomerController::class,'updateprofile' ]);
    Route::get  ('/profile/{id}',             [ManageCustomerController::class,'profile'       ])->whereNumber('id');
    Route::post ('/update',                   [ManageCustomerController::class,'update'        ]);
    Route::get  ('/password/update',          [ChangePasswordController::class,'changepassword']);
    Route::get  ('/password',                 [ChangePasswordController::class,'password'      ]);
    Route::post ('/password/verify',          [ChangePasswordController::class,'verifypassword']);
    Route::post ('/password/new',             [ChangePasswordController::class,'newpassword'   ]);
    Route::get  ('/welcome',                  [DashboardController::class,'welcome'            ]);
    Route::get  ('/products',                 [ProductController::class,'products'             ]);
    Route::get  ('/purchase',                 [ProductController::class,'index'                ]);
    Route::post ('/range',                    [ProductController::class,'filter'               ]);
    Route::post ('/product/order/{ip}/{ic}',  [OrderController::class,'store'                  ]);
    Route::get  ('/orders',                   [OrderController::class,'index'                  ]);
    Route::get  ('/order/cancel/{id}',        [OrderController::class,'delete'                 ]);
    Route::get  ('/complaint/file',           [ComplaintController::class,'filecomplaint'      ]);
    Route::post ('/complaint/{id}',           [ComplaintController::class,'store'              ]);
    Route::get  ('/wallet/{id}',              [WalletController::class,'wallet'                ]);
    Route::post ('/deposite',                 [WalletController::class,'store'                 ]);
     
});

Route::group(['middleware' => ['role:admin:staff'] , 'prefix' => 'common'],function(){

    Route::get  ('/dashboard',                          [DashboardController::class, 'dashboard'          ]);
    Route::get  ('/orders/view',                        [OrderController::class, 'vieworders'             ]);
    Route::get  ('/orders',                             [OrderController::class, 'index'                  ]);
    Route::get  ('/order/details/{cid}/{pid}/{oid}',    [OrderController::class, 'details'                ]);
    Route::get  ('/stocks/view',                        [StockController::class, 'ViewStocks'             ]);
    Route::get  ('/stocks',                             [StockController::class, 'index'                  ]);
    Route::post ('/stocks/add/{id}',                    [StockController::class, 'store'                  ]);
    Route::get  ('/product/view',                       [ProductController::class,'ViewProducts'          ]);
    Route::get  ('/product/add',                        [ProductController::class, 'newproduct'           ]);
    Route::post ('/product/registered',                 [ProductController::class,'store'                 ]);
    Route::get  ('/products',                           [ProductController::class,'index'                 ]);
    Route::get  ('/product/remove/{id}',                [ProductController::class,'index'                 ]);
    Route::get  ('/complaints/view',                    [ComplaintController::class, 'viewcomplaints'     ]);
    Route::get  ('/complaints',                         [ComplaintController::class, 'index'              ]);
    Route::get  ('/customers/view',                     [ManageCustomerController::class,'viewcustomers'  ]);
    Route::get  ('/customers',                          [ManageCustomerController::class, 'index'         ]);
    Route::get  ('/customer/profile/{id}',              [ManageCustomerController::class, 'Profile'       ]);
});

Route::group(['name' => "auth"], function(){
    Route::get  ('/signup',                   [ManageCustomerController::class,'signup'         ]);
    Route::get  ('/',                         [AuthController::class,'LoginPage'                ]);
    Route::get  ('/password/forget',          [ResetPasswordController::class,'forget'          ]);
    Route::post ('/password/reset',           [ResetPasswordController::class,'resetpassword'   ]);
    Route::get  ('/password/set/{id}',        [ResetPasswordController::class,'MakePassword'    ]);
    Route::post ('/password/{id}',            [ResetPasswordController::class,'password'                 ]);
    Route::post ('/signup',                   [ManageCustomerController::class, "store"         ]);
    Route::post ('/login',                    [AuthController::class, "login"                   ]);
    Route::get  ('/CheckRole',                [AuthController::class, "CheckRole"               ]);
    Route::get  ('/logout',                   [AuthController::class, "logout"                  ]);
});