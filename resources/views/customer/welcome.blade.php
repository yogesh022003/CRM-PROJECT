<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/welcome.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

@include('customer.header')

<div class="content">
    
    @include('customer.sidebar')

    <div class="main-content">
        <div class="welcome">WELCOME {{session('customer')['name']}}</div>
        <div class="info">
            <form class="all-product" id="info" action="/wallet/{{session('customer')['id']}}" method="get">
                <button class="all-product" id="info" type="submit">    
                    <div class="icon">
                        <img class="product-logo" src="/images/wallet-logo.png">
                    </div>
                    <div class="text">Manage Wallet</div>
                </button>
            </form>
            
            <form class="all-product" id="info" action="/products" method="get">
                <button class="all-product" id="info" type="submit">    
                    <div class="icon">
                        <img class="product-logo" src="/images/product-logo.png">
                    </div>
                    <div class="text">Buy Products</div>
                </button>
            </form>
             
            <form action="/orders/{{session('customer')['id']}}" method="get" class="all-order" id="info">
                <button class="all-order" id="info">
                    <div class="icon">
                        <img class="cart-logo" src="/images/cart-logo.png">
                    </div>
                    <div class="text">Your Orders</div>
                </button>
            </form>
            
            <form action="/FileComplaint" method="get" class="all-complaint" id="info">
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