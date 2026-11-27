<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/view_staff.js')
    @vite('resources/css/admin/staff-members.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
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
        <form action="{{route('view_customers')}}" >    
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
        <div class="welcome">Staff Members</div>
        <div class="product-info"  >
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name">Search for name </label>
                    <input id="name-input" class="search-input" type="text" name="name" placeholder="..Name">
                    
                </form>
            </div>
            <div class="filter">
                <form id="region" action="{{route('admin.region')}}" method="post" >
                @csrf
                    <label class="search-label" for="region">Search for a region </label>
                    <input id="region-input" class="search-input" type="text" name="region" placeholder="..Region">
                    
                </form>
            </div>
            <div class="filter">
                <form id="role" action="{{route('admin.role')}}" method="post" >
                @csrf
                    <label class="search-label" for="role">Search for a role </label>
                    <input id="role-input" class="search-input" type="text" name="role" placeholder="..Role">
                    
                </form>
            </div>
            
        </div>
        <div id="loop">
            
        </div>
        </div>
    </div>

    
</body>
</html>