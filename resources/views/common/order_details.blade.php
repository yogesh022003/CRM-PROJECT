<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/order-details.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order details · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

<div class="layout">    

    @include('common.header', ['pageLabel' => 'Order details'])

<div class="content">
    
    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">ORDER DETAILS</div>
        <div class="topic">CUSTOMER INFO</div>
        <div class="product-info">
           <div class="detail">ID : {{$customer->customer_id}}</div>
           <div class="detail">NAME : {{$customer->name}}</div>
           <div class="detail">EMAIL : {{$customer->email}}</div>
        </div>
        <div class="topic">PRODUCT INFO</div>
        
        <div class="product-info">
            <div class="detail">ID : {{$product->product_id}}</div>
            <div class="detail">NAME : {{$product->name}}</div>
            <div class="detail">DESCRIPTION : {{$product->description}}</div>
            <div class="detail">PRICE : ₹ {{$product->SP}}</div>
            
        </div>
        
        <div class="topic">ORDER INFO</div>
        
        <div class="product-info">
            <div class="detail">ORDER ID : {{$order->id}}</div>
            <div class="detail">QUANTITY : {{$order->quantity}}</div>
            <div class="detail">ORDER PLACED ON : {{$order->created_at}}</div>
            
        </div>
        
        <div class="topic" id="amount">Net Amount :  ₹ {{($product->SP)*($order->quantity)}}</div>
    </div>
</div>
</div>    


    
    <h1> </h1>
    


    
    
</body>
</html>
