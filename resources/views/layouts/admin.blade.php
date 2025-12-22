<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Project Admin</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @stack('styles')
    <style>
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background-color: #212529;
            color: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            z-index: 1000;
        }
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #212529;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #495057;
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #6c757d;
        }

        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }
        .sidebar a:hover, .sidebar a.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="mb-4 text-center">ServiceApp</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.organizations.index') }}" class="nav-link {{ request()->routeIs('admin.organizations.*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Organizations
                </a>
            </li>
            <li>
                <a href="{{ route('admin.accounts.index') }}" class="nav-link {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Accounts
                </a>
            </li>
            <li>
                <a href="{{ route('admin.locations.index') }}" class="nav-link {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt me-2"></i> Locations
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Services
                </a>
            </li>
             <li>
                <a href="{{ route('admin.plans.index') }}" class="nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                    <i class="bi bi-currency-dollar me-2"></i> Plans
                </a>
            </li>
            <li>
                <a href="{{ route('admin.billing-runs.index') }}" class="nav-link {{ request()->routeIs('admin.billing-runs.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt me-2"></i> Billing
                </a>
            </li>
            <li>
                <a href="{{ route('admin.subscriptions.index') }}" class="nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist me-2"></i> Subscriptions
                </a>
            </li>
            <li>
                <a href="{{ route('admin.usages.index') }}" class="nav-link {{ request()->routeIs('admin.usages.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Usages
                </a>
            </li>
            
            <li class="mt-4">
                <small class="text-uppercase text-muted ms-3" style="font-size: 0.75rem;">Settings</small>
            </li>
            <li class="mt-2">
                <a href="{{ route('admin.units.index') }}" class="nav-link {{ request()->routeIs('admin.units.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers me-2"></i> Units
                </a>
            </li>
            <li class="mt-2">
                <a href="{{ route('admin.taxes.index') }}" class="nav-link {{ request()->routeIs('admin.taxes.*') ? 'active' : '' }}">
                    <i class="bi bi-percent me-2"></i> Taxes
                </a>
            </li>
             <li>
                <a href="{{ route('admin.adjustments.index') }}" class="nav-link {{ request()->routeIs('admin.adjustments.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i> Adjustments
                </a>
            </li>
             <li>
                <a href="{{ route('admin.charges.index') }}" class="nav-link {{ request()->routeIs('admin.charges.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i> Charges
                </a>
            </li>
            <li class="mt-2">
                 <a href="{{ route('admin.discounts.index') }}" class="nav-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}">
                    <i class="bi bi-tags me-2"></i> Discounts
                </a>
            </li>
             <li class="mt-2">
                 <a href="{{ route('admin.service-rules.index') }}" class="nav-link {{ request()->routeIs('admin.service-rules.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event me-2"></i> Service Rules
                </a>
            </li>
            <li class="mt-2">
                <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock me-2"></i> Roles & Permissions
                </a>
            </li>

            <li class="mt-4">
                <hr class="text-white">
                <a href="{{ route('admin.logout') }}" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light rounded shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">@yield('header', 'Dashboard')</span>
                
                <div class="d-flex align-items-center">
                    <span class="me-3">{{ auth()->user()->name ?? 'Guest' }}</span>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
             @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        // Global Flatpickr initialization
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".datepicker", {
                dateFormat: "Y-m-d",
                allowInput: true
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
