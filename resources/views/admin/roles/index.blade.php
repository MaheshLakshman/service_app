@extends('layouts.admin')

@section('header', 'Role Management')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-muted">System Roles</h5>
        </div>
        <div>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add New Role</a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Permissions Count</th>
                        <th>Guard</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td class="fw-bold">
                            {{ $role->name }}
                             @if($role->name == 'Super Admin')
                                <i class="bi bi-shield-lock-fill text-warning ms-1" title="System Role"></i>
                            @endif
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $role->permissions_count }}</span></td>
                        <td>{{ $role->guard_name }}</td>
                        <td>{{ $role->created_at->format('Y-m-d') }}</td>
                        <td class="text-end">
                            @if($role->name != 'Super Admin')
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $role->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $role->id }}" action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @else
                                <span class="text-muted small fst-italic">Protected</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No roles found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteBtns = document.querySelectorAll('.delete-btn');
        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            });
        });
    });
</script>
@endsection
