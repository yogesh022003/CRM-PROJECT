<?php
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommonController;
use Illuminate\Support\Facades\Route;



Route::group(['middleware' => ["role:admin"], "prefix" => "admin"], function(){
    
    Route::get  ('/NewEmployee',               [CommonController::class,'newemployee'    ]);
    Route::get  ('/Employees',                 [CommonController::class,'members'        ]);
    Route::get  ('/ViewProducts',              [CommonController::class,'ViewProducts'   ]);
    Route::post ('/hired',                     [CommonController::class,'S_register'     ]);
    Route::get  ('/staff',                     [CommonController::class,'staff'          ]);
    Route::get  ('/products',                  [CommonController::class,'products'       ]);

});

Route::group(['middleware' => ["role:customer"]], function(){
    
    Route::get  ('/profile/{id}',             [CustomerController::class,'profile'       ]);
    Route::get  ('/UpdateProfile',            [CustomerController::class,'UpdateProfile' ]);
    Route::post ('/update',                   [CustomerController::class,'update'        ]);
    Route::get  ('/ChangePassword',           [CustomerController::class,'ChangePassword']);
    Route::get  ('/password',                 [CustomerController::class,'Password'      ]);
    Route::post ('/VerifyPassword',           [CustomerController::class,'verifypassword']);
    Route::post ('/NewPassword',              [CustomerController::class,'newpassword'   ]);
    Route::get  ('/welcome',                  [CustomerController::class,'welcome'       ]);
    Route::get  ('/products',                 [CustomerController::class,'products'      ]);
    Route::get  ('/purchase',                 [CustomerController::class,'purchase'      ]);
    Route::post ('/range',                    [CustomerController::class,'range'         ]);
    Route::post ('/OrderProduct/{ip}/{ic}',   [CustomerController::class,'OrderProduct'  ]);
    Route::get  ('/orders/{id}',              [CustomerController::class,'history'       ]);
    Route::get  ('/CancelOrder/{id}',         [CustomerController::class,'CancelOrder'   ]);
    Route::get  ('/FileComplaint',            [CustomerController::class,'FileComplaint' ]);
    Route::post ('/complaint/{id}',           [CustomerController::class,'complaint'     ]);
    Route::get  ('/wallet/{id}',              [CustomerController::class,'wallet'        ]);
    Route::post ('/deposite',                 [CustomerController::class,'deposite'      ]);
     
});

Route::group(['middleware' => ['role:admin:staff'] , 'prefix' => 'common'],function(){

    Route::get  ('/dashboard',                [CommonController::class, 'dashboard'      ]);
    Route::get  ('/Customers',                [CommonController::class, 'ViewCustomers'  ]);
    Route::get  ('/ViewOrders',               [CommonController::class, 'ViewOrders'     ]);
    Route::get  ('/orders',                   [CommonController::class, 'orders'         ]);
    Route::get  ('/OrderDetails',             [CommonController::class, 'orderDetails'   ]);
    Route::get  ('/ViewStocks',               [CommonController::class, 'ViewStocks'     ]);
    Route::get  ('/stocks',                   [CommonController::class, 'stocks'         ]);
    Route::post ('/AddStocks/{id}',           [CommonController::class, 'AddStocks'      ]);
    Route::get  ('/NewProduct',               [CommonController::class, 'NewProduct'     ]);
    Route::get  ('/ViewComplaints',           [CommonController::class, 'ViewComplaints' ]);
    Route::get  ('/complaints',               [CommonController::class, 'complaints'     ]);
    Route::get  ('/customers',                [CommonController::class, 'customers'      ]);
    Route::get  ('/Profile/{id}',             [CommonController::class, 'Profile'        ]);
});

Route::group(['name' => "auth"], function(){
    Route::get  ('/Signup',                   [AuthController::class,'SignupPage'        ]);
    Route::get  ('/',                         [AuthController::class,'LoginPage'         ]);
    Route::get  ('/ForgetPassword',           [AuthController::class,'ForgetPassword'    ]);
    Route::post ('/ResetPassword',            [AuthController::class,'resetpassword'     ]);
    Route::get  ('/MakePassword/{id}',        [AuthController::class,'MakePassword'      ]);
    Route::post ('/SetPassword/{id}',         [AuthController::class,'setpassword'       ]);
    Route::post ('/signup',                   [AuthController::class, "signup"           ]);
    Route::post ('/login',                    [AuthController::class, "login"            ]);
    Route::get  ('/CheckRole',                [AuthController::class, "CheckRole"        ]);
    Route::get  ('/logout',                   [AuthController::class, "logout"           ]);
});