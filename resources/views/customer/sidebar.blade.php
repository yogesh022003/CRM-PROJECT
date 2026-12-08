<style>
    .side-bar{
    background-color: #1E2437;
    display: flex;
    flex-direction: column;
    width: 250px;
    color: white;
    margin-top: 85px;
    position: fixed;
    height: 100%;

    

}

.side-content{
    color: white;
    background-color: #1E2437;
    border-style: none;
    height: 65px;
    display: flex;
    transition: background-color , 0.3s;    
    width: 100%;
}

.side-content:hover{
    background-color: chocolate;
    cursor: pointer;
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

</style>

<div class="side-bar">
    @if ($showWorkspaceBrand ?? false)
        <div class="crm-sidebar-brand"><span><x-sidebar-icon name="dashboard" /></span> CRM System</div>
    @endif

    <form  action="/welcome" method="get">
        <button @if (request()->is('welcome')) aria-current="page" @endif  class="side-content" type="submit">
            <div class="side-icon">
                <x-sidebar-icon name="home" />
            </div>
            <div class="side-text">Home</div>
        </button>
    </form>    

    <form  action="/products" method="get">
        <button @if (request()->is('products')) aria-current="page" @endif class="side-content" type="submit">
            <div class="side-icon">
                <x-sidebar-icon name="products" />
            </div>
            <div class="side-text">Buy Products</div>
        </button>
    </form>
        
    <form action="/orders" method="get" >
        <button @if (request()->is('orders')) aria-current="page" @endif class="side-content" type="submit">
            <div class="side-icon">
                <x-sidebar-icon name="orders" />
            </div>
            <div class="side-text">Your Orders</div>
        </button>
    </form>
        

    <form action="/complaint/file" method="get" >
        <button @if (request()->is('complaint/file')) aria-current="page" @endif class="side-content" type="submit">
            <div class="side-icon">
                <x-sidebar-icon name="complaints" />
            </div>
            <div class="side-text">Register Complaints</div>
        </button>
    </form>

    <form  action="/logout" method="get">
        <button id="l" class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
            <div class="side-icon">
                <x-sidebar-icon name="logout" />
            </div>
            <div class="side-text">Logout</div>
        </button>
    </form>
</div>