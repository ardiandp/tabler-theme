@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h2 class="page-title">Edit Menu Access for Role: {{ $role->name }}</h2>
        <a href="{{ route('settings.menu_roles.index') }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('settings.menu_roles.update', $role->id) }}" method="POST">
                @csrf

                <ul class="list-group">
                    @foreach($menus as $menu)
                        <li class="list-group-item">
                            <label>
                                <input type="checkbox" name="menu_ids[]" value="{{ $menu->id }}" 
                                    {{ in_array($menu->id, $roleMenus) ? 'checked' : '' }}>
                                <i class="{{ $menu->icon }}"></i> {{ $menu->name }}
                            </label>

                            @if($menu->children->count())
                                <ul class="ms-4">
                                    @foreach($menu->children as $child)
                                        <li>
                                            <label>
                                                <input type="checkbox" name="menu_ids[]" value="{{ $child->id }}" 
                                                    {{ in_array($child->id, $roleMenus) ? 'checked' : '' }}>
                                                <i class="{{ $child->icon }}"></i> {{ $child->name }}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 d-flex justify-content-end">
                    <button class="btn btn-primary">
                        <i class="ti ti-check"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
