<!DOCTYPE html>
<html lang="en">
<head>
     
     @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in · CRM System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-guest">
    
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        <form class="head-signup" method="get" >
            <button class="signup-button" type="submit">Signup</button>
        </form>
        
</div>

<div class="content">
    

    <div class="main-content">
        <div class="welcome">LOGIN</div>

        <div class="product-info">
           <form class="form" method="post" action="/login">
                @csrf
                 <div id="f" class="label">
                    <label class="label-child" for="name">Name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" placeholder="..Enter your name">
                </div>
                <div id="f" class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" placeholder="..Enter your email">
                </div>
                 <div id="f" class="label">
                    <label class="label-child" for="password">Password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="password" placeholder="..Enter a password">
                </div>
                 
                <div class="button">
                    <button class="button-child" type="submit">Login</button>
                </div>
            </form>

            
            <form class="form" action="{{route('forgetpass')}}" method="get">
                <div class="button">
                <button class="button-child" type="submit">forget password</button>
                </div>
            </form>
            
                
            
        </div>

        

        
    </div>
 </div>
   
</body>
</html>