<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/Clogin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot password · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-guest">

<div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        
</div>

<div class="content">
    

    <div class="main-content">
        <div class="welcome">ANSWER THE FOLLOWING </div>

        <div class="product-info">
           <form class="form" method="post" action="/password/reset">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" placeholder="..Enter your email">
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