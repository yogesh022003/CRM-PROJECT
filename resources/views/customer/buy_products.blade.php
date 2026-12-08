<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/buy_products.js')
    @vite('resources/css/customer/purchase.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products · CRM System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite('resources/css/crm-theme.css')
</head>
</head>
<body class="body crm-theme crm-theme-workspace">
    <div id="cid" hidden>{{session('customer')['id']}}</div>
    @include('customer.header', ['pageLabel' => 'Products'])

<div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])
    <div class="main-content">
        <div class="welcome">Buy Products</div>
        
        <div class="product-info">
            <form class="filter">
                <input id="product-name" class="search-input" type="text" name="name" placeholder="..Name of Product">
            </form>
            <form id="range" class="filter" method="post" action="/filter">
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