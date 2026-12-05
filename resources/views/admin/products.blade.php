<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/products.js')
    @vite('resources/css/admin/products.css')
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
        <div class="welcome">PRODUCTS</div>
         <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Search Product Id </label>
                    <input id="id-input" class="search-input" type="text" name="name" placeholder="..product id">
                    
                </form>
            </div>
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="region">Search Product name </label>
                    <input id="name-input" class="search-input" type="text" name="region" placeholder="..product name">
                    
                </form>
            </div>
        <div id="loop">

        </div>
    </div>
</div>
</div>    
    
    
</body>
</html>