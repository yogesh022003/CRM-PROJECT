<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/products.js')
    @vite('resources/css/admin/products.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

<div class="layout">    

    @include('common.header', ['pageLabel' => 'Products'])

<div class="content">

    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">PRODUCTS</div>
         <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Search Product Id </label>
                    <input id="id-input" class="search-input" type="text" name="name" placeholder="..product id">
                    
                </form>
            </div>
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="region">Search Product name </label>
                    <input id="name-input" class="search-input" type="text" name="region" placeholder="..product name">
                    
                </form>
            </div>
        <x-record-table label="Products" :columns="['ID', 'Name', 'Description', 'Cost price', 'Selling price', 'Sold', 'In stock', 'Profit', 'Actions']" :live="true">
            <tr><td colspan="9" class="crm-table-empty">Loading records…</td></tr>
        </x-record-table>
    </div>
</div>
</div>    
    
    
</body>
</html>