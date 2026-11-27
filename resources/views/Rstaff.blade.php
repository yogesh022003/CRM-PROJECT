<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin/register-staff.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">

<div class="layout">    
<div class="header">
    <div style="margin-left: 20px; font-size:30px">
        Staff Panel
    </div>
</div>

<div class="content">
    <div class="side-bar">
        
        <form  action="{{route('Wstaff')}}" >    
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="home-button" src="/images/home-button.png">
                </div>
                <div class="side-text">Home</div>
            </button>
        </form>
        @if(auth('admin')->check())
        <form  action="{{route('register_staff')}}" method="get">
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-staff-logo" src="/images/add-staff.png">
                </div>
                <div class="side-text">Register New Staff</div>
            </button>
        </form>
        <form action="{{route('admin.staff')}}" method="get">
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cus-logo" src="/images/customer-logo.png">
                </div>
                <div class="side-text">View Staff Members</div>
            </button>
        </form>
        <form  action="{{route('view_products')}}" method="get">    
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-product-logo" src="/images/product-logo.png">
                </div>
                <div class="side-text">View Products</div>
            </button>
        </form>
        @endif
        <form  action="{{route('view_customers')}}" >    
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cus-logo" src="/images/customer-logo.png">
                </div>
                <div class="side-text">Customers</div>
            </button>
        </form>
        <form  action="{{route('all_orders')}}" >    
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-cart-logo" src="/images/cart-logo.png">
                </div>
                <div class="side-text">All Orders</div>
            </button>
        </form>
        <form  action="{{route('view_stocks')}}" >    
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-stock-logo" src="/images/stock-logo.png">
                </div>
                <div class="side-text">Check Stocks</div>
            </button>
        </form>
        <form  action="{{route('Pregister')}}" >
            <button class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-product-logo" src="/images/product-logo.png">
                </div>
                <div class="side-text">Register New Product</div>
            </button>
        </form>
        <form  action="{{route('staff.complaint')}}" method="get" >
            <button id="sep" class="side-content" type="submit">
                <div class="side-icon">
                    <img class="side-complaint-logo" src="/images/complaint-logo.png">
                </div>
                <div class="side-text">View Complaints</div>
            </button>
        </form>
        <form  action="{{route('staff.logout')}}" method="post">
            <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                <div class="side-icon">
                    <img class="side-logout-logo" src="/images/logout-logo.png">
                </div>
                <div class="side-text">Logout</div>
            </button>
        </form>
    </div>

    <div class="main-content">
        <div id="error">
            @if($errors->any())
                @foreach($errors->all() as $error)
                    <p1>{{$error}}</p1><br>
                @endforeach
            @endif 
        </div>
        <div class="welcome">New Staff Member</div>
        <div class="product-info">
            <form class="form" method="post" action="{{route('admin.staff.register')}}">
                @csrf
                <div id="f" class="label">
                    <label class="label-child" for="name">Name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" placeholder=" Enter Name">
                </div>
                <div class="label">
                    <label class="label-child" for="email">Email</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="email" placeholder=" Enter Email">
                </div>
                <div class="label">
                    <label class="label-child" for="password">password</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="password" placeholder=" Enter Password">
                </div>
                <div class="label">
                    <label class="label-child" for="salaray">Salary</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="SP" placeholder=" Enter Salary">
                </div>
                <div class="label">
                    <label class="label-child" for="region">Region</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="region" placeholder="Enter Region">
                </div>
                <div class="label">
                    <label class="label-child" for="role">Role</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="role" placeholder="Enter Role">
                </div>
                <div class="button">
                    <button class="button-child">Register</button>
                 </div>
                
            </form>
        </div>
        
        
    </div>
 </div>
</div>    
   
<script>
    setTimeout(function(){
        document.getElementById('error').remove();
    },3000);
</script>

    
   
    
</body>
</html>