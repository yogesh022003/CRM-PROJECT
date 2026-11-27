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
        <form class="profile" method="get"  action="{{route('customer.profile',session('customer')['customer_id'])}}" >
            <button>
            <div class="profile-logo">
                <img class="profile-logo" src="/images/profile-logo.png">
            </div>
            </button>
        </form>
    </div>

 <div class="content">
    <div class="side-bar">

        <form  action="{{route('welcome')}}" method="get">
                  
        <button  class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/home-button.png">
            </div>
            <div class="side-text">Home</div>
        </button>
        </form>    

        <form  action="{{route('buy_products')}}" method="get">
                  
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/product-logo.png">
            </div>
            <div class="side-text">Buy Products</div>
        </button>
        </form>
        
        <form action="{{route('customer.history',session('customer')['customer_id'])}}" method="get"  >
        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-cart-logo" src="/images/cart-logo.png">
            </div>
            <div class="side-text">Your Orders</div>
        </button>
        </form>
        

        <form action="{{route('complaint')}}" method="get"  >
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-complaint-logo" src="/images/complaint-logo.png">
            </div>
            <div class="side-text">Register Complaints</div>
        </button>
        </form>
        <form  action="{{route('customer.logout')}}" method="post">
        <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
            <div class="side-icon">
                <img class="side-logout-logo" src="/images/logout-logo.png">
            </div>
            <div class="side-text">Logout</div>
        </button>
        </form>
    </div>

    <div class="main-content">
        <div class="welcome">UPDATE YOUR PROFILE</div>

        <div class="product-info">
           <form class="form" method="post" action="{{route('customer.update')}}">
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
                <form  class="button" method="get" action="{{route('changepassword')}}">
                    <button class="button-child-password">Change Password</button>
                </form> 
            </div>
                
            
        </div>

        

        
    </div>
 </div>


    
</body>
</html>