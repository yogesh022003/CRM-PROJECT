<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

    @include('customer.header')

 <div class="content">
    @include('customer.sidebar')
    <div class="main-content">
        <div class="welcome">NEW PASSWORD</div>

        <div class="product-info">
           <form class="form" method="post" action="/NewPassword">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="password">New Password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password" placeholder="..Enter new password">
                    
                </div>
                <div class="label">
                    <label class="label-child" for="password_confirmation">Confirm Password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password_confirmation" placeholder="..Confirm new password">
                </div>
                <div id="msg">
                    @if($errors->any())
                    @foreach ($errors->all() as $error )
                        {{ $error }}     
                    @endforeach
                    @endif
                </div>
                <div class="button">
                    <button class="button-child" type="submit">Submit</button>
                </div>
            </form>

        </div>

    </div>
 </div>
</body>
</html>