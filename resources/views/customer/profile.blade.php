<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/profile.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">
    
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
        <div class="welcome"> YOUR PROFILE</div>

        <div class="product-info">
           <div class="label">ID : {{$profile->customer_id}}</div>
           <div class="label">NAME : {{$profile->name}}</div>
           <div class="label">EMAIL : {{$profile->email}}</div>
           <div class="label">REGION : {{$profile->region}}</div>
           <div class="label">FAV ANIMAL : {{$profile->animal}}</div>
           <div class="label">FAV CAR : {{$profile->car}}</div>
           <div class="label">ACCOUNT CREATED ON : {{$profile->created_at->format('d-m-Y h:i A')}}</div>
           <form class="button" method="get" action="{{route('update')}}">
            <button class="button-child" type="submit">Change credentials</button>
           </form>
        </div>

        

        
    </div>
 </div>


</body>
</html>