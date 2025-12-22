@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')
<div class="row g-4">
    <!-- Organizations -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Organizations</h6>
                    <i class="bi bi-building fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['organizations'] }}</h2>
            </div>
            <div class="card-footer bg-primary border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.organizations.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Accounts -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-success text-white h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Accounts</h6>
                    <i class="bi bi-people fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['accounts'] }}</h2>
            </div>
             <div class="card-footer bg-success border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.accounts.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

     <!-- Locations -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-info text-white h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Locations</h6>
                    <i class="bi bi-geo-alt fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['locations'] }}</h2>
            </div>
             <div class="card-footer bg-info border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.locations.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Services -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-secondary text-white h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Services</h6>
                    <i class="bi bi-box-seam fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['services'] }}</h2>
            </div>
             <div class="card-footer bg-secondary border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.services.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Plans -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-warning text-dark h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Plans</h6>
                    <i class="bi bi-currency-dollar fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['plans'] }}</h2>
            </div>
             <div class="card-footer bg-warning border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.plans.index') }}" class="text-dark text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

     <!-- Subscriptions -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-danger text-white h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Subscriptions</h6>
                    <i class="bi bi-card-checklist fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['subscriptions'] }}</h2>
            </div>
             <div class="card-footer bg-danger border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.subscriptions.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

     <!-- Usages -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-dark text-white h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Usage Records</h6>
                    <i class="bi bi-speedometer2 fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['usages'] }}</h2>
            </div>
             <div class="card-footer bg-dark border-0 bg-opacity-25 py-2">
                <a href="{{ route('admin.usages.index') }}" class="text-white text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Units -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-light text-dark h-100">
             <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="card-title mb-0">Units</h6>
                    <i class="bi bi-rulers fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold mb-0">{{ $stats['units'] }}</h2>
            </div>
             <div class="card-footer bg-light border-0 bg-opacity-10 py-2">
                <a href="{{ route('admin.units.index') }}" class="text-muted text-decoration-none small">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">System Status</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        Database Connection
                        <span class="badge bg-success rounded-pill">Active</span>
                    </li>
                     <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        Datepicker Integration
                        <span class="badge bg-success rounded-pill">Active</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        DataTables
                        <span class="badge bg-success rounded-pill">Active</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
     <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Welcome to Service Admin</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center text-center p-5">
               <div>
                   <h3 class="text-primary mb-3">Admin Panel Ready</h3>
                   <p class="text-muted mb-4">Use the sidebar to navigate through the modules. All modules are now equipped with advanced tables and modal-based management.</p>
                   <a href="{{ route('admin.organizations.index') }}" class="btn btn-primary px-4">Get Started</a>
               </div>
            </div>
        </div>
    </div>
</div>
@endsection
