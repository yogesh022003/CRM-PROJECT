<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/customer-profile.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="layout">    

    @include('common.header')

<div class="content">
    
    @include('common.sidebar')

    <div class="main-content">
        <div class="welcome">{{$profile->name}} Profile</div>
        <div class="topic">Account Info</div>
        <div class="product-info">
           <div class="detail">NAME : {{$profile->name}}</div>
           <div class="detail">EMAIL : {{$profile->email}}</div>
           <div class="detail">ACCOUNT CREATED ON : {{$profile->created_at}}</div>
        </div>
        <div class="topic">Orders</div>
        @foreach($order as $o)
        <div class="product-info">
            <div class="detail">ORDER ID : {{$o->id}}</div>
            <div class="detail">PRODUCT ID : {{$o->product['product_id']}}</div>
            <div class="detail">PRODUCT NAME : {{$o->product['name']}}</div>
            <div class="detail">PRICE : {{$o->product['SP']}}</div>
            <div class="detail">PURCHASED ON : {{$o->created_at}}</div>
            <div class="detail">QUANTITY : {{$o->quantity}}</div>
        </div>
        @endforeach
        <div class="topic">Complaints</div>
        @foreach($complaint as $c)
        <div class="product-info">
            <div class="detail">COMPLAINT NO : {{$c->complaint_no}}</div>
            <div class="detail">PRODUCT ID : {{$c->product_id}}</div>
            <div class="detail">ISSUE : {{$c->body}}</div>
            <div class="detail">COMPLAINT REGISTERED ON : {{$c->created_at}}</div>
        </div>
        @endforeach
    </div>
</div>
</div>    
</body>

</html>