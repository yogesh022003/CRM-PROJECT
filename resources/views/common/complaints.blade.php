<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/complaint.css')
    @vite('resources/js/complaint.js')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

@include('common.header', ['pageLabel' => 'Complaints'])

<div class="content">
    
    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">COMPLAINTS !</div>
        <div class="filter">
                <form id="region"  >
                @csrf
                    <label class="search-label" for="name"> Complaint No </label>
                    <input id="complaint-no-input" class="search-input" type="number" name="name" placeholder="..complaint no">
                    
                </form>
            </div>
            
        <x-record-table label="Complaints" :columns="['Complaint ID', 'Customer ID', 'Product ID', 'Issue', 'Filed on']" :live="true">
            <tr><td colspan="5" class="crm-table-empty">Loading records…</td></tr>
        </x-record-table>
    </div>

</div>    
</body>
</html>