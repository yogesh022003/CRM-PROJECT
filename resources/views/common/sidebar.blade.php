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

.side-icon .sidebar-outline-icon {
    width: 28px;
    height: 28px;
    flex: none;
    color: #f4f7fc;
}
</style>

<div class="side-bar">
    @if ($showWorkspaceBrand ?? false)
        <div class="crm-sidebar-brand"><span><x-sidebar-icon name="dashboard" /></span> CRM System</div>
    @endif

        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')

            <form  action="/common/dashboard" >    
                <button @if (request()->is('common/dashboard')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="home" />
                    </div>
                    <div class="side-text">Home</div>
                </button>
            </form>

        @endif    

        @if(Auth::user()->role == 'admin')

            <form  action="/admin/employee/register" method="get">
                <button @if (request()->is('admin/employee/register')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="add-staff" />
                    </div>
                    <div class="side-text">Register New Staff</div>
                </button>
            </form>

            <form  action="/admin/employee" method="get">
                <button @if (request()->is('admin/employee')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="staff" />
                    </div>
                    <div class="side-text">View Staff Members</div>
                </button>
            </form>

            <form  action="/common/product/view" method="get">
                <button @if (request()->is('common/product/view')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="products" />
                    </div>
                    <div class="side-text">View Products</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
       
            <form  action="/common/customers/view" method="get">
                <button @if (request()->is('common/customers/view')) aria-current="page" @elseif (request()->is('common/customer/profile/*')) aria-current="location" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="customers" />
                    </div>
                    <div class="side-text">Customers</div>
                </button>
            </form>

            <form  action="/common/orders/view" method="get" >
                <button @if (request()->is('common/orders/view')) aria-current="page" @elseif (request()->is('common/order/details/*')) aria-current="location" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="orders" />
                    </div>
                    <div class="side-text">All Orders</div>
                </button>
            </form>

            <form  action="/common/stocks/view" method="get" >
                <button @if (request()->is('common/stocks/view')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="stock" />
                    </div>
                    <div class="side-text">Check Stocks</div>
                </button>
            </form>

            <form  action="/common/product/add" >
                <button @if (request()->is('common/product/add')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="products" />
                    </div>
                    <div class="side-text">Register New Product</div>
                </button>
            </form>

            <form  action="/common/complaints/view" method="get" >
                <button @if (request()->is('common/complaints/view')) aria-current="page" @endif class="side-content" type="submit">
                    <div class="side-icon">
                        <x-sidebar-icon name="complaints" />
                    </div>
                    <div class="side-text">View Complaints</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'admin')
            
            <form  action="/logout" method="get">    
                <button class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                    <div class="side-icon">
                        <x-sidebar-icon name="logout" />
                    </div>
                    <div class="side-text">Logout</div>
                </button>
            </form>

        @endif

        @if(Auth::user()->role == 'staff')
            <form  action="/logout" method="get">
                <button class="side-content" type="submit" onclick="return confirm('Do you want to logout ?')">
                    <div class="side-icon">
                        <x-sidebar-icon name="logout" />
                    </div>
                    <div class="side-text">Logout</div>
                </button>
            </form>
        @endif

    </div>
