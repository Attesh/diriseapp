<div class="d-flex" style="max-width: 400px;">
    <style>
        .ractive {
            color: white;
            background-color: #0C5272;
        }
    </style>
    {{-- Dashboard --}}
    <a href="{{ route('driver.dashboard') }}"
        class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('driver.dashboard') ? 'ractive' : '' }}"
        aria-current="{{ request()->routeIs('driver.dashboard') ? 'page' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2" width="16" height="16" viewBox="0 0 16 16"
            aria-hidden="true">
            <path fill="currentColor"
                d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z" />
        </svg>
        <span>{{ translate('Dashboard') }}</span>
    </a>

    <!-- Manage Orders -->
    <a href="{{ route('driver.orders.pending') }}"
        class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('driver.orders.pending') ? 'ractive' : '' }}"
        aria-current="{{ request()->routeIs('driver.orders.pending') ? 'page' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2" width="16" height="16" viewBox="0 0 16 16"
            aria-hidden="true">
            <path fill="currentColor"
                d="M12.5 4H11a3 3 0 0 0-6 0H3.5A1.5 1.5 0 0 0 2 5.5v7A1.5 1.5 0 0 0 3.5 14h9A1.5 1.5 0 0 0 14 12.5v-7A1.5 1.5 0 0 0 12.5 4ZM6 4a2 2 0 1 1 4 0H6Zm-2 3a.5.5 0 0 1 1 0 .5.5 0 1 1-1 0Zm7 .5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1Z" />
        </svg>
        <span>{{ translate('Pending Orders') }}</span>
    </a>
</div>