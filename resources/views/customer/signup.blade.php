<!DOCTYPE html>
<html lang="en">
<head>
     
    @vite('resources/css/customer/Clogin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account · CRM System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-guest crm-theme-registration crm-theme-signup">
    
    <div class="header">
        <div style="margin-left: 20px; font-size:30px">
           WELCOME TO MY CRM SYSTEM
        </div>
        
        
    </div>

<div class="content">
    

    <div class="main-content">
        <div class="welcome">CREATE NEW ACCOUNT</div>

        <div class="product-info">
           <form class="form" method="post" action="/signup">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="name">Name</label>
                    <input id="name" class="input-child" type="text" name="name" placeholder="..Enter your name">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="email">Email</label>
                    <input id="email" class="input-child" type="text" name="email" placeholder="..Enter your email">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="password">Password</label>
                    <input id="password" class="input-child" type="password" name="password" placeholder="..Enter a password">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="region">Region</label>
                    <input id="region" class="input-child" type="text" name="region" placeholder="..Enter your region">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="animal">Favourite Animal</label>
                    <input id="animal" class="input-child" type="text" name="animal" placeholder="..Enter your Favourite Animal">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="car">Favourite Car</label>
                    <input id="car" class="input-child" type="text" name="car" placeholder="..Enter your Favourite Car">
                </div>
                @if ($errors->any())
                <div id="msg" class="input crm-signup-errors" role="alert">
                    @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                </div>
                @endif
                <div class="button">
                    <button class="button-child" type="submit">Create</button>
                </div>
            </form>

        </div>

    </div>
 </div>
   
</body>
</html>