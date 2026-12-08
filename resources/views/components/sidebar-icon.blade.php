@props(['name'])

<svg class="sidebar-outline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
            @break
        @case('home')
            <path d="m3 10 9-7 9 7M5 9v11h5v-6h4v6h5V9"/>
            @break
        @case('add-staff')
            <circle cx="9" cy="7" r="3"/>
            <path d="M3 20v-2a6 6 0 0 1 12 0v2m4-13v6m-3-3h6"/>
            @break
        @case('staff')
            <rect x="4" y="3" width="16" height="18" rx="2"/>
            <circle cx="12" cy="9" r="2"/>
            <path d="M8 17a4 4 0 0 1 8 0"/>
            @break
        @case('customers')
            <circle cx="9" cy="8" r="3"/>
            <path d="M3 20v-2a6 6 0 0 1 12 0v2m1-15a3 3 0 0 1 0 6m2 3a4 4 0 0 1 3 4v2"/>
            @break
        @case('products')
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5M12 12v9M8 5.25l8 4.5"/>
            @break
        @case('orders')
            <path d="M2 4h3l3 11h11l2-8H6"/>
            <circle cx="9" cy="20" r="1.25"/>
            <circle cx="18" cy="20" r="1.25"/>
            @break
        @case('stock')
            <rect x="8" y="3" width="8" height="8" rx="1"/>
            <rect x="3" y="13" width="8" height="8" rx="1"/>
            <rect x="13" y="13" width="8" height="8" rx="1"/>
            @break
        @case('complaints')
            <path d="M5 4h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 3v-3a2 2 0 0 1-1-2V6a2 2 0 0 1 2-2Zm3 5h8m-8 4h5"/>
            @break
        @case('wallet')
            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path d="M21 10h-6a2 2 0 0 0 0 4h6m-5-2h.01"/>
            @break
        @case('logout')
            <path d="M11 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6m-1-8h11m-4-4 4 4-4 4"/>
            @break
    @endswitch
</svg>
