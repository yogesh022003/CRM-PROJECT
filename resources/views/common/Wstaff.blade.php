<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overview · CRM System</title>
    @vite('resources/css/crm-dashboard.css')
</head>
<body class="crm-dashboard">
    <aside class="dashboard-navigation" aria-label="CRM navigation">
        <div class="dashboard-brand">
            <span aria-hidden="true"><x-sidebar-icon name="dashboard" /></span>
            CRM System
        </div>
        @include('common.sidebar')
    </aside>

    <div class="dashboard-workspace">
        <header class="dashboard-header">
            <span class="dashboard-current-page">Dashboard</span>
            <div class="dashboard-identity">
                <span class="dashboard-avatar" aria-hidden="true">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>{{ ucfirst(Auth::user()->role) }}</span>
                </div>
            </div>
        </header>

        <main class="dashboard-main">
            @include('common.flash-messages')
            <div class="dashboard-overview">
                <h1>Overview</h1>
                <div class="dashboard-actions">
                    @if (Auth::user()->role === 'admin')
                        <form action="/admin/employee/register" method="get">
                            <button class="dashboard-primary" type="submit">Add staff</button>
                        </form>
                    @endif
                    <form action="/common/product/add" method="get">
                        <button class="dashboard-primary" type="submit">Add product</button>
                    </form>
                </div>
            </div>

            <dl class="dashboard-metrics">
                @foreach ([
                    ['customers', 'cus', 'Customers'],
                    ['products', 'pro', 'Products'],
                    ['orders', 'ord', 'Orders'],
                    ['complaints', 'com', 'Complaints'],
                ] as [$icon, $sessionKey, $label])
                    <div class="dashboard-metric">
                        <span class="dashboard-metric-icon"><x-sidebar-icon :name="$icon" /></span>
                        <dt>{{ $label }}</dt>
                        <dd>{{ session($sessionKey) }}</dd>
                    </div>
                @endforeach
            </dl>
        </main>
    </div>
</body>
</html>
