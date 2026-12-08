<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/wallet.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-wallet">
    @include('customer.header', ['pageLabel' => 'Wallet'])

 <div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])
    <div class="main-content">
        <div class="welcome"> YOUR BACLANCE : {{session('customer')['balance']}}Rs</div>

        <div class="product-info">
            <form class="deposite" method="post" action="/deposite" >
                <div class="crm-registration-field">
                    <label class="label-child" for="amount">Add Money to wallet</label>
                    <input id="amount" class="input-child" type="number" name="amount" placeholder="..Enter the amount">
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