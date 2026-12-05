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
        <div class="welcome">VERIFICATION</div>

        <div class="product-info">
           <form class="form" method="post" action="/VerifyPassword">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" placeholder="..Enter your email">
                </div>
                <div class="label">
                    <label class="label-child" for="password">Verify old password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password" placeholder="..Enter your old password">
                </div>
                <div id="incorrect">
                    @if(session('incorrect'))
                        {{session('incorrect')}}
                        <script>
                            setTimeout(function(){
                            document.getElementById('incorrect').remove();
                            },3000);
                        </script>
                    @endif
                </div>
                <div class="button">
                    <button class="button-child" type="submit">Verify</button>
                </div>
            </form>

            
                
            
        </div>

        

        
    </div>
 </div>

</body>
</html>