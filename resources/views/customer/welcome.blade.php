<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard · CRM System</title>
    @vite('resources/css/crm-dashboard.css')
</head>
<body class="crm-dashboard">
    <aside class="dashboard-navigation" aria-label="Customer navigation">
        <div class="dashboard-brand">
            <span aria-hidden="true"><x-sidebar-icon name="dashboard" /></span>
            CRM System
        </div>
        @include('customer.sidebar')
    </aside>

    <div class="dashboard-workspace">
        <header class="dashboard-header">
            <span class="dashboard-current-page">Dashboard</span>
            <form action="/profile/{{ session('customer')['id'] }}" method="get">
                <button class="dashboard-identity dashboard-profile-button" type="submit" aria-label="My profile">
                    <span class="dashboard-avatar" aria-hidden="true">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                    <span class="dashboard-user"><strong>{{ Auth::user()->name }}</strong><span>Customer</span></span>
                </button>
            </form>
        </header>

        <main class="dashboard-main">
            @include('customer.flash-messages')
            <div class="dashboard-overview">
                <h1>Overview</h1>
            </div>
            <div class="dashboard-metrics customer-dashboard-actions">
                @foreach ([
                    ['wallet', '/wallet/'.session('customer')['id'], 'Manage wallet'],
                    ['products', '/products', 'Buy products'],
                    ['orders', '/orders', 'Your orders'],
                    ['complaints', '/complaint/file', 'Report an issue'],
                ] as [$icon, $url, $label])
                    <form action="{{ $url }}" method="get">
                        <button class="dashboard-metric" type="submit">
                            <span class="dashboard-metric-icon"><x-sidebar-icon :name="$icon" /></span>
                            <strong>{{ $label }}</strong>
                        </button>
                    </form>
                @endforeach
            </div>
        </main>
    </div>
</body>
</html>
