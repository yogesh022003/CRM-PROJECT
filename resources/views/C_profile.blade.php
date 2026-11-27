<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/customer-profile.css')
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
        <form  action="{{route('admin.staff')}}" method="get">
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
        <div class="welcome">{{$profile->name}} Profile</div>
        <div class="topic">Account Info</div>
        <div class="product-info">
           <div class="detail">NAME : {{$profile->name}}</div>
           <div class="detail">EMAIL : {{$profile->email}}</div>
           <div class="detail">ACCOUNT CREATED ON : {{$profile->created_at}}</div>
        </div>
        <div class="topic">Orders</div>
        @foreach($order as $o)
        <div class="product-info">
            <div class="detail">ORDER ID : {{$o->id}}</div>
            <div class="detail">PRODUCT ID : {{$o->product['product_id']}}</div>
            <div class="detail">PRODUCT NAME : {{$o->product['name']}}</div>
            <div class="detail">PRICE : {{$o->product['SP']}}</div>
            <div class="detail">PURCHASED ON : {{$o->created_at}}</div>
            <div class="detail">QUANTITY : {{$o->quantity}}</div>
        </div>
        @endforeach
        <div class="topic">Complaints</div>
        @foreach($complaint as $c)
        <div class="product-info">
            <div class="detail">COMPLAINT NO : {{$c->complaint_no}}</div>
            <div class="detail">PRODUCT ID : {{$c->product_id}}</div>
            <div class="detail">ISSUE : {{$c->body}}</div>
            <div class="detail">COMPLAINT REGISTERED ON : {{$c->created_at}}</div>
        </div>
        @endforeach
    </div>
</div>
</div>    
</body>

</html>