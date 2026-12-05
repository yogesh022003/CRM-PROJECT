<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/complaint.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">
    
@include('customer.header')

<div class="content">
    
    @include('customer.sidebar')

    <div class="main-content">
        <div class="welcome">FILE COMPLAINT</div>
        
        <div class="product-info">
            <form class="form" method="post" action="/complaint/{{session('customer')['id']}}">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="product_id">Product Id</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="product_id" placeholder=".Product Id">
                </div>
                <div class="label">
                    <label class="label-child" for="body">Issue</label>
                </div>
                <div class="input">
                    <textarea class="input-child" id="textarea" type="text" name="body" placeholder="..Enter the issue"></textarea>
                </div>
                <div class="input">
                    <button class="button" type="submit" >Submit</button>
                </div>
            </form>
        </div>    
        
    </div>


</div>




    
</body>
</html>