@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="page-title">Menu Role Management</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="ti ti-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>Role Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->name }}</td>
                            <td>
                                <a href="{{ route('settings.menu_roles.edit', $role->id) }}" class="btn btn-primary btn-sm">
                                    <i class="ti ti-edit"></i> Edit Menus
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
