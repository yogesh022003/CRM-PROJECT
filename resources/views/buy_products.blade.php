<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/buy_products.js')
    @vite('resources/css/customer/purchase.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
</head>
</head>
<body class="body">
    <div id="cid" hidden>{{session('customer')['customer_id']}}</div>
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        <form class="profile" method="get"  action="{{route('customer.profile',session('customer')['customer_id'])}}" >
            <button>
            <div class="profile-logo">
                <img class="profile-logo" src="/images/profile-logo.png">
            </div>
            </button>
        </form>
    </div>

<div class="content">
    <div class="side-bar">

        <form action="{{route('welcome')}}" method="get">
                  
        <button  class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/home-button.png">
            </div>
            <div class="side-text">Home</div>
        </button>
        </form>    
        
        <form  action="{{route('buy_products')}}" method="get">
                  
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/product-logo.png">
            </div>
            <div class="side-text">Buy Products</div>
        </button>
        </form>
        
        <form action="{{route('customer.history',session('customer')['customer_id'])}}" method="get"  >
        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-cart-logo" src="/images/cart-logo.png">
            </div>
            <div class="side-text">Your Orders</div>
        </button>
        </form>
        

        <form action="{{route('complaint')}}" method="get"  >
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-complaint-logo" src="/images/complaint-logo.png">
            </div>
            <div class="side-text">Register Complaints</div>
        </button>
        </form>
        <form  action="{{route('customer.logout')}}" method="post">
        <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
            <div class="side-icon">
                <img class="side-logout-logo" src="/images/logout-logo.png">
            </div>
            <div class="side-text">Logout</div>
        </button>
        </form>
    </div>

    <div class="main-content">
        <div class="welcome">Buy Products</div>
        
        <div class="product-info">
            <form class="filter">
                <input id="product-name" class="search-input" type="text" name="name" placeholder="..Name of Product">
            </form>
            <form id="range" class="filter" method="post" action="{{route('customer.prange')}}">
                <input class="range" type="number" name="from" placeholder=".. Price From">
                <input class="range" type="number" name="to" placeholder="..To">
                <button class="search-button" type="submit" >Apply</button>
            </form>        
            

        </div>

        <div id="loop">
            
        </div>
    </div>


</div>

    
</body>
</html>