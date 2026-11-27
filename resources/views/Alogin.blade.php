<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           ADMIN PANEL
        </div>
        
        
</div>

<div class="content">
    

    <div class="main-content">
        <div class="welcome">LOGIN</div>

        <div class="product-info">
           <form class="form" method="post" action="{{route('admin.login')}}">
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
                    <input class="input-child" type="password" name="password" placeholder="..Enter your password">
                </div>
                <div id="f" class="label">
                    <label class="label-child" for="admin_key">Admin Key
                </div>
                <div class="input">
                    <input class="input-child" type="password" name="admin_key" placeholder="..Enter your key">
                </div> 
                <div class="button">
                    <button class="button-child" type="submit">Login</button>
                </div>
            </form>

            
            
            
                
            
        </div>

        

        
    </div>
 </div>
    
    
</div>
</body>
</html>