<!DOCTYPE html>
<html lang="en">
<head>
    
    @vite('resources/css/welcome.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

   

@if(auth('admin')->check())
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Admin Panel
        </div>
        <div id="msg" class="popup">
            @if(session('fired'))
            {{session('fired')}}
        <script>
        setTimeout(function(){
            document.getElementById('msg').remove();
        },5000);
        </script>
        @endif
         @if(session('removed'))
            {{session('removed')}}
        <script>
            setTimeout(function(){
                document.getElementById('msg').remove();
            },5000);
            </script>
            @endif
         @if(session('success'))
            {{session('success')}}
            <script>
        setTimeout(function(){
            document.getElementById('msg').remove();
        },5000);
            </script>
        @endif
        </div>
    </div>
@endif
@if(auth('staff')->check())
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           Staff Panel
        </div>
        
    </div>
@endif

<div class ="content">

    <div class="side-bar">
    @if(auth('admin')->check() || auth('staff')->check())
    <form  action="{{route('Wstaff')}}" >    
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="home-button" src="/images/home-button.png">
                </div>
                <div class="side-text">Home</div>
            </button>
        </form>
    @endif    

    @if(auth('admin')->check())
        
        <form  action="{{route('register_staff')}}" method="get">
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-staff-logo" src="/images/add-staff.png">
                </div>
                <div class="side-text">Register New Staff</div>
            </button>
        </form>

        <form  action="{{route('admin.staff')}}" method="get">
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cus-logo" src="/images/customer-logo.png">
                </div>
                <div class="side-text">View Staff Members</div>
            </button>
        </form>

        <form  action="{{route('view_products')}}" method="get">    
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-product-logo" src="/images/product-logo.png">
                </div>
                <div class="side-text">View Products</div>
            </button>
        </form>
    @endif

    @if(auth('admin')->check() || auth('staff')->check())
       
        <form  action="{{route('view_customers')}}" >
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cus-logo" src="/images/customer-logo.png">
                </div>
                <div class="side-text">Customers</div>
            </button>
        </form>

        <form  action="{{route('all_orders')}}" >
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cart-logo" src="/images/cart-logo.png">
                </div>
                <div class="side-text">All Orders</div>
            </button>
        </form>

        <form  action="{{route('view_stocks')}}" >
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-stock-logo" src="/images/stock-logo.png">
                </div>
                <div class="side-text">Check Stocks</div>
            </button>
        </form>

        <form  action="{{route('Pregister')}}" >
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-product-logo" src="/images/product-logo.png">
                </div>
                <div class="side-text">Register New Product</div>
            </button>
        </form>

        <form  action="{{route('staff.complaint')}}" method="get" >
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-complaint-logo" src="/images/complaint-logo.png">
                </div>
                <div class="side-text">View Complaints</div>
            </button>
        </form>    
    @endif
    @if(auth('admin')->check())
        <form  action="{{route('admin.logout')}}" method="post">    
            <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                <div class="side-icon">
                    <img class="side-logout-logo" src="/images/logout-logo.png">
                </div>
                <div class="side-text">Logout</div>
            </button>
        </form>    
    @endif
    @if(auth('staff')->check())
        <form  action="{{route('staff.logout')}}" method="post">
            <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                <div class="side-icon">
                    <img class="side-logout-logo" src="/images/logout-logo.png">
                </div>
                <div class="side-text">Logout</div>
            </button>
        </form>
    @endif        
    </div>

    <div class="main-content">
        <div class="welcome">
            @if(session()->has('admin'))
                welcome  {{session('admin')['name']}} !
            @endif
            @if(session()->has('staff'))
                welcome {{session('staff')['name']}} !
            @endif    
        </div>

    @if(auth('admin')->check() || auth('staff')->check())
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
            @if(auth('admin')->check())    
                <form class="action-button" action="{{route('register_staff')}}" method="get">
                    <button id="a" class="quick-button" type="submit">
                        <div class="button-icon">
                            <img class="add-staff-logo" src="/images/add-staff.png">
                        </div>
                        <div class="button-text">Add Staff</div>
                    </button>
                </form>
            @endif

            @if(auth('admin')->check() || auth('staff')->check())
                <form class="action-button" action="{{route('Pregister')}}" >
                    <button id="b" class="quick-button" type="submit">
                        <div class="button-icon">
                            <img class="add-product-logo" src="/images/product-logo.png">
                        </div>
                        <div class="button-text">Add Product</div>
                    </button>
                </form>

                <form class="action-button" action="{{route('all_orders')}}" >
                    <button id="c" class="quick-button" type="submit">
                        <div class="button-icon">
                            <img class="orders-logo" src="/images/cart-logo.png">
                        </div>
                        <div class="button-text">View Orders</div>
                    </button>
                </form>

                <form class="action-button" action="{{route('view_stocks')}}" >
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

        <div class="extra">extra</div>
    </div>
 </div>



    @auth('customer')
    @if(session('updated'))
        <h1 id="updated" style="text-align: center;">{{session('updated')}}</h1>
        <script>
            setTimeout(function(){
                document.getElementById('updated').remove();
            },5000);
        </script>
    @endif
    @endauth

    @auth('customer')
    @if(session('failed'))
        <h1 id="failed" style="text-align: center;">{{session('failed')}}</h1>
        <script>
            setTimeout(function(){
                document.getElementById('failed').remove();
            },5000);
        </script>
    @endif
    @endauth

    
</body>
</html>