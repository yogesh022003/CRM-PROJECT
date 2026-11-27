<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/welcome.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        <div id="msg" class="popup">
          
            @if(session('cancel'))
            {{session('cancel')}}
        <script>
            setTimeout(function(){
                document.getElementById('msg').remove();
            },5000);
        </script>
        @endif
         @if(session('deposite'))
        {{session('deposite')}}
        <script>
            setTimeout(function(){
                document.getElementById('msg').remove();
            },5000);
        </script>
         @endif
         @if(session('done'))
        {{session('done')}}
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
        @if(session('failed'))
        {{session('failed')}}
        <script>
            setTimeout(function(){
                document.getElementById('msg').remove();
            },5000);
        </script>
        @endif
        </div>
        <form class="profile" method="get"  action="{{route('customer.profile',session('customer')['customer_id'])}}" >
            <button class="profile-button">
            
                <img class="profile-logo" src="/images/profile-logo-1.png">
            
            </button>
        </form>
</div>

<div class="content">
    <div class="side-bar">

        <form  action="{{route('welcome')}}" method="get">
                  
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
        
        <form action="{{route('customer.history',session('customer')['customer_id'])}}" method="get" >
        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-cart-logo" src="/images/cart-logo.png">
            </div>
            <div class="side-text">Your Orders</div>
        </button>
        </form>
        

        <form action="{{route('complaint')}}" method="get" >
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
        <div class="welcome">WELCOME {{session('customer')['name']}}</div>

        <div class="info">

            <form class="all-product" id="info" action="{{route('customer.wallet',session('customer')['customer_id'])}}" method="get">
                <button class="all-product" id="info" type="submit">    
                <div class="icon">
                    <img class="product-logo" src="/images/wallet-logo.png">
                </div>
                <div class="text">Manage Wallet</div>
                </button>
             </form>
            
             <form class="all-product" id="info" action="{{route('buy_products')}}" method="get">
                <button class="all-product" id="info" type="submit">    
                <div class="icon">
                    <img class="product-logo" src="/images/product-logo.png">
                </div>
                <div class="text">Buy Products</div>
                </button>
             </form>
             
            <form action="{{route('customer.history',session('customer')['customer_id'])}}" method="get" class="all-order" id="info">
                <button class="all-order" id="info">
                <div class="icon">
                    <img class="cart-logo" src="/images/cart-logo.png">
                </div>
                <div class="text">Your Orders</div>
                </button>
            </form>
            <form action="{{route('complaint')}}" method="get" class="all-complaint" id="info">
                <button class="all-complaint" id="info" type="submit"> 
                <div class="icon">
                    <img class="complaint-logo" src="/images/complaint-logo.png">
                </div>
                <div class="text">Report an Issue</div>
                </button>
            </form>
        </div>

        

        
    </div>
 </div>






</body>
</html>