<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/customers.js')
    @vite('resources/css/admin-staff/customers.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="layout">    
<div class="header">
    <div style="margin-left: 20px; font-size:30px">
        Staff Panel
    </div>
</div>

<div class="content">
    <div class="side-bar">
        <form  action="{{route('Wstaff')}}" >    
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="home-button" src="/images/home-button.png">
                </div>
                <div class="side-text">Home</div>
            </button>
        </form>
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
        <form  action="{{route('staff.logout')}}" method="post">
            <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                <div class="side-icon">
                    <img class="side-logout-logo" src="/images/logout-logo.png">
                </div>
                <div class="side-text">Logout</div>
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="welcome">ALL CUSTOMERS</div>
        <div class="filter">
                <form id="region"  >
                
                    <label class="search-label" for="id"> Search Customer Id </label>
                    <input id="id-input" class="search-input" type="number" name="id" placeholder="..Customer id">
                    
                </form>
                
        </div>
        <div class="filter">
                <form id="region"  >
                
                    <label class="search-label" for="email"> Search Customer Email </label>
                    <input id="email-input" class="search-input" type="text" name="id" placeholder="..Customer email">
                    
                </form>
                
        </div>
        <div id="loop">

        </div>       
    </div>
</div>
</div>    
</body>
</html>