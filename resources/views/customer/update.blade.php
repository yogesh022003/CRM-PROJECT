<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/update.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit profile · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-registration">

     @include('customer.header', ['pageLabel' => 'Edit profile'])

 <div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">UPDATE YOUR PROFILE</div>

        <div class="product-info">
           <form class="form" method="post" action="/update">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="name">Name</label>
                    <input id="name" class="input-child" type="text" name="name" value="{{old('name',session('customer')['name'])}}">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="email">Email</label>
                    <input id="email" class="input-child" type="text" name="email" value="{{old('email',session('customer')['email'])}}">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="region">Region</label>
                    <input id="region" class="input-child" type="text" name="region" value="{{old('region',session('customer')['region'])}}">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="animal">Fav animal</label>
                    <input id="animal" class="input-child" type="text" name="animal" value="{{old('animal',session('customer')['animal'])}}">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="car">Fav car</label>
                    <input id="car" class="input-child" type="text" name="car" value="{{old('car',session('customer')['car'])}}">
                </div>
                <div class="button">
                    
                    <button class="button-child" type="submit">Save</button>
                 </div>
            </form>

            <div class="password-button">
                <form  class="button" method="get" action="/password/update">
                    <button class="button-child-password">Change Password</button>
                </form> 
            </div>
                
            
        </div>

        

        
    </div>
 </div>


    
</body>
</html>