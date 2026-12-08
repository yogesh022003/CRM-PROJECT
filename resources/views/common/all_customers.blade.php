<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/customers.js')
    @vite('resources/css/admin-staff/customers.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

<div class="layout">    
@include('common.header', ['pageLabel' => 'Customers'])

<div class="content">
    

        @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">ALL CUSTOMERS</div>
        <div class="filter">
                <form id="region"  >
                
                    <label class="search-label" for="id"> Search Customer Id </label>
                    <input id="id-input" class="search-input" type="number" name="id" placeholder="..Customer id">
                    
                </form>
                
        </div>
        <div class="filter">
                <form id="region"  >
                
                    <label class="search-label" for="email"> Search Customer Email </label>
                    <input id="email-input" class="search-input" type="text" name="id" placeholder="..Customer email">
                    
                </form>
                
        </div>
        <x-record-table label="Customers" :columns="['ID', 'Name', 'Email', 'Actions']" :live="true">
            <tr><td colspan="4" class="crm-table-empty">Loading records…</td></tr>
        </x-record-table>
    </div>
</div>
</div>    
</body>
</html>
