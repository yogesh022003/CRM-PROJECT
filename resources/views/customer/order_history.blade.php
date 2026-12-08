<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/customer/orders.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your orders · CRM System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite('resources/css/crm-theme.css')
</head>
<body class="body crm-theme crm-theme-workspace">
    
@include('customer.header', ['pageLabel' => 'Your orders'])

<div class="content">
    @include('customer.sidebar', ['showWorkspaceBrand' => true])
    <div class="main-content">
        <div class="welcome">YOUR ORDERS</div>
        <x-record-table label="Your orders" :columns="['Order ID', 'Product', 'Product ID', 'Price', 'Quantity', 'Placed on', 'Actions']">
            @forelse ($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->product?->name ?? '—' }}</td>
                    <td>{{ $o->product_id }}</td>
                    <td>{{ $o->product?->SP ?? '—' }}</td>
                    <td>{{ $o->quantity }}</td>
                    <td>{{ $o->created_at }}</td>
                    <td>
                        <form class="crm-table-action" method="get" action="/order/cancel/{{ $o->id }}">
                            <button class="button" type="submit" onclick="return confirm('Cancel this order?')">Cancel order</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="crm-table-empty">No orders yet.</td></tr>
            @endforelse
        </x-record-table>
    </div>


</div>

</body>
</html>
