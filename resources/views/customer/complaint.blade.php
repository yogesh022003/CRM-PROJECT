<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/complaint.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File complaint · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace crm-theme-form crm-theme-complaint">
    
@include('customer.header', ['pageLabel' => 'File complaint'])

<div class="content">
    
    @include('customer.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">FILE COMPLAINT</div>
        
        <div class="product-info">
            <form class="form" method="post" action="/complaint/{{session('customer')['id']}}">
                @csrf
                <div class="crm-registration-field">
                    <label class="label-child" for="product_id">Product Id</label>
                    <input id="product_id" class="input-child" type="text" name="product_id" placeholder=".Product Id">
                </div>
                <div class="crm-registration-field crm-complaint-issue">
                    <label class="label-child" for="body">Issue</label>
                    <textarea class="input-child" id="body" name="body" placeholder="..Enter the issue"></textarea>
                </div>
                <div class="button">
                    <button class="button" type="submit" >Submit</button>
                </div>
            </form>
        </div>    
        
    </div>


</div>




    
</body>
</html>