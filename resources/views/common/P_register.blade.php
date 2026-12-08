<!DOCTYPE html>
<html lang="en">
<head>
     @vite('resources/css/admin-staff/NewProduct.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add product · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-registration">

<div class="layout">    
@include('common.header', ['pageLabel' => 'Add product'])

<div class="content">

    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">Register New Product</div>
        <div class="product-info">
            <form class="form" method="post" action="/common/product/registered">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="name">Product name</label>
                    <input id="name" class="input-child" type="text" name="name" placeholder=" Enter Product Name">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="description">Description</label>
                    <input id="description" class="input-child" type="text" name="description" placeholder=" Enter Product Descrption">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="CP">Cost Price</label>
                    <input id="CP" class="input-child" type="text" name="CP" placeholder=" Enter Cost Price">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="SP">Selling Price</label>
                    <input id="SP" class="input-child" type="text" name="SP" placeholder=" Enter Selling Price">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="units_sold">Units Sold</label>
                    <input id="units_sold" class="input-child" type="text" name="units_sold" placeholder=" Units Sold">
                </div>
                <div class="crm-registration-field">
                    <label class="label-child" for="units_remaining">Units Remaining</label>
                    <input id="units_remaining" class="input-child" type="text" name="units_remaining" placeholder=" Units Remaining">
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