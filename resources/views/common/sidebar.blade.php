<style>
    .side-bar{
    position: fixed;
    margin-top: 60px;
    background-color: #1E2437;
    display: flex;
    flex-direction: column;
    width: 250px;
    color: white;
    height: 100%;
    z-index: 0.9;
    

}



.side-content{
    color: white;
    background-color: #1E2437;
    border-style: none;
    height: 60px;
    display: flex;
    transition: background-color , 0.3s;
    border-bottom-left-radius:20px ;
    width: 100%;
    
}


.side-content:hover{
    background-color: chocolate;
    cursor: pointer;
}

.home-button{
    width: 20px;
    transform: scale(2);
}
.side-product-logo{
    width: 20px;
    transform:scale(1.5);
}
.side-cus-logo{
    
    width: 20px;
    transform:scale(4.2);
}
.side-stock-logo{
    
    width: 20px;
    transform:scale(2.3);
}
.side-logout-logo{
    
    width: 20px;
    transform:scale(1.5);
}
.side-complaint-logo{
    
    width: 20px;
    transform:scale(2);
}
.side-staff-logo{
    
    width: 20px;
    transform:scale(1.6);
}
.side-cart-logo{
    
    width: 20px;
    transform:scale(2);
}

.side-icon{
    
    width: 30%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.side-text{
    display: flex;
    align-items: center;
    justify-content: center;
}

#sep{
    height: 65px;
    border-bottom: 2px solid black;
    border-bottom-left-radius: 20px;

}

#active:active{
    background-color: chocolate;
}

</style>

<div class="side-bar">

        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')

            <form  action="/common/dashboard" >    
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="home-button" src="/images/home-button.png">
                    </div>
                    <div class="side-text">Home</div>
                </button>
            </form>

        @endif    

        @if(Auth::user()->role == 'admin')

            <form  action="/admin/NewEmployee" method="get">
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-staff-logo" src="/images/add-staff.png">
                    </div>
                    <div class="side-text">Register New Staff</div>
                </button>
            </form>

            <form  action="/admin/Employees" method="get">
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-cus-logo" src="/images/customer-logo.png">
                    </div>
                    <div class="side-text">View Staff Members</div>
                </button>
            </form>

            <form  action="/admin/ViewProducts" method="get">    
                <button id="active" id="sep" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-product-logo" src="/images/product-logo.png">
                    </div>
                    <div class="side-text">View Products</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
       
            <form  action="/common/ViewCustomers" method="get">
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-cus-logo" src="/images/customer-logo.png">
                    </div>
                    <div class="side-text">Customers</div>
                </button>
            </form>

            <form  action="/common/ViewOrders" method="get" >
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-cart-logo" src="/images/cart-logo.png">
                    </div>
                    <div class="side-text">All Orders</div>
                </button>
            </form>

            <form  action="/common/ViewStocks" method="get" >
                <button id="active" id="sep" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-stock-logo" src="/images/stock-logo.png">
                    </div>
                    <div class="side-text">Check Stocks</div>
                </button>
            </form>

            <form  action="/common/NewProduct" >
                <button id="active" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-product-logo" src="/images/product-logo.png">
                    </div>
                    <div class="side-text">Register New Product</div>
                </button>
            </form>

            <form  action="/common/ViewComplaints" method="get" >
                <button id="sep" class="side-content" type="submit">
                    <div class="side-icon">
                        <img class="side-complaint-logo" src="/images/complaint-logo.png">
                    </div>
                    <div class="side-text">View Complaints</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'admin')
            
            <form  action="/logout" method="get">    
                <button id="active" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                    <div class="side-icon">
                        <img class="side-logout-logo" src="/images/logout-logo.png">
                    </div>
                    <div class="side-text">Logout</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'staff')
            <form  action="/logout" method="get">
                <button id="active" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                    <div class="side-icon">
                        <img class="side-logout-logo" src="/images/logout-logo.png">
                    </div>
                    <div class="side-text">Logout</div>
                </button>
            </form>
        @endif

    </div>