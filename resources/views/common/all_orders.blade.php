<!DOCTYPE html>
<html lang="en">
<head>
     @vite('resources/js/all_orders.js')
     @vite('resources/css/admin-staff/all-orders.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

@include('common.header')

<div class="content">

    @include('common.sidebar')

    <div class="main-content">
        <div class="welcome">All Orders</div>
        <div class="product-info"  >
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="region">Search Order Id </label>
                    <input id="order-id-input" class="search-input" type="text" name="region" placeholder="..Order Id">
                    
                </form>
            </div>
            <div class="filter">
                <form id="role"  >
                @csrf
                    <label class="search-label" for="role">Search Customer Id </label>
                    <input id="customer-id-input" class="search-input" type="text" name="role" placeholder="..Customer Id">
                    
                </form>
            </div>
            
        </div>
        <div id="loop">
            
        </div>
        </div>
    </div>
   
</body>
</html>