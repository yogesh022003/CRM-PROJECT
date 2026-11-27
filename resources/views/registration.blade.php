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
           WELCOME TO MY CRM SYSTEM
        </div>
        
</div>

<div class="content">
    

    <div class="main-content">
        <div class="welcome">CREATE NEW ACCOUNT</div>

        <div class="product-info">
           <form class="form" method="post" action="{{route('customer.register')}}">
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
                 <div id="f" class="label">
                    <label class="label-child" for="region">Region</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="region" placeholder="..Enter your region">
                </div>
                <div class="label">
                    <label class="label-child" for="animal">Favourite animal</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="animal" placeholder="..Your favourite animal">
                </div>
                <div class="label">
                    <label class="label-child" for="car">Favourite car</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="car" placeholder="..Your favourite car">
                </div>
                <div class="button">
                    <button class="button-child" type="submit">Create account</button>
                </div>
            </form>

            
                
            
        </div>

        

        
    </div>
 </div>

</body>
</html>