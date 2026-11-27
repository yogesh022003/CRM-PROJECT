<!DOCTYPE html>
<html lang="en">
<head>
     @vite('resources/css/admin-staff/NewProduct.css')
     
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="body">
<div class="layout">    
<div class="header">
    <div style="margin-left: 20px; font-size:30px">
        Admin Panel
    </div>
</div>

<div class="content">
    <div class="side-bar">
        
        
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/product-logo.png">
            </div>
            <div class="side-text">View Products</div>
        </button>

        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-cus-logo" src="/images/customer-logo.png">
            </div>
            <div class="side-text">Customers</div>
        </button>
        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-cart-logo" src="/images/cart-logo.png">
            </div>
            <div class="side-text">All Orders</div>
        </button>
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-stock-logo" src="/images/stock-logo.png">
            </div>
            <div class="side-text">Check Stocks</div>
        </button>

        <button class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-product-logo" src="/images/product-logo.png">
            </div>
            <div class="side-text">Register New Product</div>
        </button>
        <button id="sep" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-complaint-logo" src="/images/complaint-logo.png">
            </div>
            <div class="side-text">View Complaints</div>
        </button>

        <button id="l" class="side-content" type="submit">
            <div class="side-icon">
                <img class="side-logout-logo" src="/images/logout-logo.png">
            </div>
            <div class="side-text">Logout</div>
        </button>
    </div>

    <div class="main-content">
        <div class="welcome">Register New Product</div>
        <div class="product-info">
            <form class="form">
                <div id="f" class="label">
                    <label class="label-child" for="name">Product name</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="name" placeholder=" Enter Product Name">
                </div>
                <div class="label">
                    <label class="label-child" for="description">Description</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="description" placeholder=" Enter Product Descrption">
                </div>
                <div class="label">
                    <label class="label-child" for="CP">Cost Price</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="CP" placeholder=" Enter Cost Price">
                </div>
                <div class="label">
                    <label class="label-child" for="SP">Selling Price</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="SP" placeholder=" Enter Selling Price">
                </div>
                <div class="label">
                    <label class="label-child" for="units_sold">Units Sold</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="units_sold" placeholder=" Units Sold">
                </div>
                <div class="label">
                    <label class="label-child" for="units_remaining">Units Remaining</label>
                </div>
                <div class="input">
                    <input class="input-child" type="text" name="units_remaining" placeholder=" Units Remaining">
                </div>
                <div class="button">
                    <button class="button-child">Register</button>
                 </div>
                
            </form>
        </div>
        
        
    </div>
 </div>
</div>
</body>
</html>