<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify password · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-registration">
    

    @include('customer.header', ['pageLabel' => 'Verify password'])

 <div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">VERIFICATION</div>

        <div class="product-info">
           <form class="form" method="post" action="/password/verify">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="email">Email</label>
                    <input id="email" class="input-child" type="text" name="email" placeholder="..Enter your email">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="password">Verify old password</label>
                    <input id="password" class="input-child" type="password" name="password" placeholder="..Enter your old password">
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