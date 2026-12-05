<!DOCTYPE html>
<html lang="en">
<head>
     
    @vite('resources/css/customer/Clogin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
</head>
<body class="body">
    
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        <form class="head-signup" method="get" action="/Signup">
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
                <div id="f" class="label">
                    <label class="label-child" for="role">Role</label>
                </div>
                <div class="input">
                    <select class="input-child" name="role">
                        <option value="">Select role</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                        <option value="customer">Customer</option>
                    </select>
                </div> 
                <div id="msg" class="input">
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    @endif
                </div> 
                <div class="button">
                    <button class="button-child" type="submit">Login</button>
                </div>
            </form>
            <form class="form" action="/ForgetPassword" method="get">
                <div class="button">
                <button class="button-child" type="submit">forget password</button>
                </div>
            </form>
            
                
            
        </div>

        

        
    </div>
 </div>
   
</body>
</html>