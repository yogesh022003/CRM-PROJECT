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
        <div class="welcome">UPDATE YOUR PROFILE</div>

        <div class="product-info">
           <form class="form" method="post" action="/update">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="name">Name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" value="{{old('name',session('customer')['name'])}}">
                </div>
                <div class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" value="{{old('email',session('customer')['email'])}}">
                </div>
                <div class="label">
                    <label class="label-child" for="region">Region</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="region" value="{{old('region',session('customer')['region'])}}">
                </div>
                <div class="label">
                    <label class="label-child" for="animal">Fav animal</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="animal" value="{{old('animal',session('customer')['animal'])}}">
                </div>
                <div class="label">
                    <label class="label-child" for="car">Fav car</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="car" value="{{old('car',session('customer')['car'])}}">
                </div>
                <div class="button">
                    
                    <button class="button-child" type="submit">Save</button>
                 </div>
            </form>

            <div class="password-button">
                <form  class="button" method="get" action="/ChangePassword">
                    <button class="button-child-password">Change Password</button>
                </form> 
            </div>
                
            
        </div>

        

        
    </div>
 </div>


    
</body>
</html>