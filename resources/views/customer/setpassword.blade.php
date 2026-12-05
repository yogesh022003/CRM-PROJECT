<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/Clogin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        
    </div>

 <div class="content">
        <div class="main-content">
       
        <div class="welcome">RESET PASSWORD</div>

        <div class="product-info">
           <form class="form" method="post" action="/SetPassword/{{$id}}">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="password">New Password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password" placeholder="..Enter new password">
                </div>
                <div class="label">
                    <label class="label-child" for="password_confirmation">Confirm password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password_confirmation" placeholder="..Confirm new password">
                </div>
                <div id="msg" class="input">
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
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