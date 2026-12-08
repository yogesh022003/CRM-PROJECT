<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/admin-staff/customer-profile.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer profile · CRM System</title>
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">

<div class="layout">    

    @include('common.header', ['pageLabel' => 'Customer profile'])

<div class="content">
    
    @include('common.sidebar', ['showWorkspaceBrand' => true])

    <div class="main-content">
        <div class="welcome">{{$profile->name}} Profile</div>
        <div class="topic">Account Info</div>
        <div class="product-info">
           <div class="detail">NAME : {{$profile->name}}</div>
           <div class="detail">EMAIL : {{$profile->email}}</div>
           <div class="detail">ACCOUNT CREATED ON : {{$profile->created_at}}</div>
        </div>
        <div class="topic">Orders</div>
        <x-record-table label="Customer orders" :columns="['Order ID', 'Product ID', 'Product', 'Price', 'Purchased on', 'Quantity']">
            @forelse ($order as $o)
                <tr>
                    <td>{{ $o->id }}</td><td>{{ $o->product_id }}</td><td>{{ $o->product?->name ?? '—' }}</td>
                    <td>{{ $o->product?->SP ?? '—' }}</td><td>{{ $o->created_at }}</td><td>{{ $o->quantity }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="crm-table-empty">No orders yet.</td></tr>
            @endforelse
        </x-record-table>
        <div class="topic">Complaints</div>
        <x-record-table label="Customer complaints" :columns="['Complaint ID', 'Product ID', 'Issue', 'Filed on']">
            @forelse ($complaint as $c)
                <tr>
                    <td>{{ $c->complaint_no }}</td><td>{{ $c->product_id }}</td><td>{{ $c->body }}</td><td>{{ $c->created_at }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="crm-table-empty">No complaints yet.</td></tr>
            @endforelse
        </x-record-table>
    </div>
</div>
</div>    
</body>

</html>
