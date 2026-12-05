<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/orders.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
</head>
</head>
<body class="body">
    
@include('customer.header')

<div class="content">
    @include('customer.sidebar')
    <div class="main-content">
        <div class="welcome">YOUR ORDERS</div>
        @foreach($orders as $o)
        <div class="product-info">
              
            <div class="detail">ORDER ID : {{$o->id}}</div>
            <div class="detail">NAME : {{$o->product['name']}}</div>
            <div class="detail">PRODUCT ID : {{$o->product['product_id']}}</div>
            <div class="detail">PRICE : {{$o->product['SP']}}</div>
            <div class="detail">QUANTITY : {{$o->quantity}}</div>
            <div class="detail">ORDER PLACED ON : {{$o->created_at}}</div>
            <form class="detail" method="get" action="/CancelOrder/{{$o->id}}">
                <button class="button" type="submit" onclick="confirm('do u want to cancel this order ?')">Cancel this order</button>
            </form>
        </div>    
        @endforeach
    </div>


</div>

</body>
</html>