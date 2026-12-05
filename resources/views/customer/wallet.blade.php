<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/wallet.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">
    @include('customer.header')

 <div class="content">
    @include('customer.sidebar')
    <div class="main-content">
        <div class="welcome"> YOUR BACLANCE : {{session('customer')['balance']}}Rs</div>

        <div class="product-info">
            <form class="deposite" method="post" action="/deposite" >
                <div class="label">
                    <label class="label-child" for="amount">Add Money to wallet</label>
                </div>
                <div class="input">
                    <input class="input-child" type="number" name="amount" placeholder="..Enter the amount">
                </div>
                <div class="button">
                    <button class="button-child" type="submit" onclick="return confirm('confirm transaction')">Deposite</button>
                </div>
            </form>

        </div>

        

        
    </div>
 </div>


</body>
</html>