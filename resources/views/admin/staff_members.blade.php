<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/js/admin/view_staff.js')
    @vite('resources/css/admin/staff-members.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff members · CRM System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

@include('common.header', ['pageLabel' => 'Staff members'])

<div class="content">

    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">Staff Members</div>
        <div class="product-info"  >
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name">Search for name </label>
                    <input id="name-input" class="search-input" type="text" name="name" placeholder="..Name">
                    
                </form>
            </div>
            <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="region">Search for a region </label>
                    <input id="region-input" class="search-input" type="text" name="region" placeholder="..Region">
                    
                </form>
            </div>
           
            
        </div>
        <x-record-table label="Staff members" :columns="['ID', 'Name', 'Email', 'Role', 'Region', 'Salary', 'Joined', 'Actions']" :live="true">
            <tr><td colspan="8" class="crm-table-empty">Loading records…</td></tr>
        </x-record-table>
        </div>
    </div>

    
</body>
</html>
