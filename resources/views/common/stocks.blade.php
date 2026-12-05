<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/stocks.js')
    @vite('resources/css/admin-staff/stocks.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">
    
@include('common.header')

<div class="content">
    
    @include('common.sidebar')

    <div class="main-content">
        <div class="welcome">STOCKS</div>
        <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Search Product Id </label>
                    <input id="id-input" class="search-input" type="text" name="name" placeholder="..product id">
                    
                </form>
            </div>
            
        <div id="loop">

        </div>
    </div>
</div>
    

</body>
</html>