<!DOCTYPE html>
<html lang="en">
<head>
    
    @vite('resources/css/welcome.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

@include('common.header')

<div class ="content">

    @include('common.sidebar')

    <div class="main-content">

        <div class="welcome">
            @if(Auth::user()->role == 'admin')
                welcome  {{session('admin')['name']}} !
            @endif
            @if(Auth::user()->role == 'staff')
                welcome {{session('staff')['name']}} !
            @endif    
        </div>

        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
            
            <div class="info">

                <div class="all-customer">
                    <div class="icon">
                        <img class="cus-logo" src="/images/customer-logo.png" >
                    </div>
                    <div class="text"> <span class="count"> {{session('cus')}} </span> Total customers</div>
                </div>

                <div class="all-product">
                    <div class="icon">
                        <img class="product-logo" src="/images/product-logo.png">
                    </div>
                    <div class="text"> <span class="count"> {{session('pro')}} </span> Total Products</div>
                </div>

                <div class="all-order">
                    <div class="icon">
                        <img class="cart-logo" src="/images/cart-logo.png">
                    </div>
                    <div class="text"> <span class="count"> {{session('ord')}} </span> Total Orders</div>
                </div>

                <div class="all-complaint">
                    <div class="icon">
                        <img class="complaint-logo" src="/images/complaint-logo.png">
                    </div>
                    <div class="text"> <span class="count"> {{session('com')}} </span> Total Complaint</div>
                </div>

            </div>

        @endif

        <div class="action">
            <div class="quick-text">Quick Actions</div>
            <div class="action-button">
                @if(Auth::user()->role == 'admin')    
                    <form class="action-button" action="/admin/NewEmployee" method="get">
                        <button id="a" class="quick-button" type="submit">
                            <div class="button-icon">
                                <img class="add-staff-logo" src="/images/add-staff.png">
                            </div>
                            <div class="button-text">Add Staff</div>
                        </button>
                    </form>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
                    <form class="action-button" action="/common/NewProduct" >
                        <button id="b" class="quick-button" type="submit">
                            <div class="button-icon">
                                <img class="add-product-logo" src="/images/product-logo.png">
                            </div>
                            <div class="button-text">Add Product</div>
                        </button>
                    </form>

                    <form class="action-button" action="/common/ViewOrders" >
                        <button id="c" class="quick-button" type="submit">
                            <div class="button-icon">
                                <img class="orders-logo" src="/images/cart-logo.png">
                            </div>
                            <div class="button-text">View Orders</div>
                        </button>
                    </form>

                    <form class="action-button" action="/common/ViewStocks" >
                        <button id="d" class="quick-button" type="submit">
                            <div class="button-icon">
                                <img class="stock-logo" src="/images/stock-logo.png" >
                            </div>
                            <div class="button-text">Check Stocks</div>
                        </button>
                    </form>
                @endif    
            </div>
        </div>

        <div class="extra"></div>
    </div>
 </div>    
</body>
</html>