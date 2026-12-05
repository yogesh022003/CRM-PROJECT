<!DOCTYPE html>
<html lang="en">
<head>
     @vite('resources/css/admin-staff/NewProduct.css')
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
        <div class="welcome">Register New Product</div>
        <div class="product-info">
            <form class="form" method="post" action="/common/registered">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="name">Product name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" placeholder=" Enter Product Name">
                </div>
                <div class="label">
                    <label class="label-child" for="description">Description</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="description" placeholder=" Enter Product Descrption">
                </div>
                <div class="label">
                    <label class="label-child" for="CP">Cost Price</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="CP" placeholder=" Enter Cost Price">
                </div>
                <div class="label">
                    <label class="label-child" for="SP">Selling Price</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="SP" placeholder=" Enter Selling Price">
                </div>
                <div class="label">
                    <label class="label-child" for="units_sold">Units Sold</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="units_sold" placeholder=" Units Sold">
                </div>
                <div class="label">
                    <label class="label-child" for="units_remaining">Units Remaining</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="units_remaining" placeholder=" Units Remaining">
                </div>
                <div class="button">
                    <button class="button-child">Register</button>
                 </div>
                
            </form>
        </div>
        
        
    </div>
 </div>
</div>    
   
</body>
</html>