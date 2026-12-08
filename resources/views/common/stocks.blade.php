<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/stocks.js')
    @vite('resources/css/admin-staff/stocks.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">
    
@include('common.header', ['pageLabel' => 'Inventory'])

<div class="content">
    
    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">STOCKS</div>
        <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Search Product Id </label>
                    <input id="id-input" class="search-input" type="text" name="name" placeholder="..product id">
                    
                </form>
            </div>
            
        <x-record-table label="Inventory" :columns="['Product ID', 'Product', 'Sold', 'In stock', 'Add stock']" :live="true">
            <tr><td colspan="5" class="crm-table-empty">Loading records…</td></tr>
        </x-record-table>
    </div>
</div>
    

</body>
</html>