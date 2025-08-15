@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Edit Menu</h2>
        <a href="{{ route('settings.menus') }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('settings.menus.update', $menu->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Menu Name --}}
                <div class="mb-3">
                    <label class="form-label">Menu Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
                </div>

                {{-- Icon --}}
                <div class="mb-3">
                    <label class="form-label">Icon (Tabler class)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', $menu->icon) }}" placeholder="contoh: ti ti-home">
                    <small class="form-hint">Lihat daftar icon di <a href="https://tabler-icons.io" target="_blank">Tabler Icons</a></small>
                </div>

                {{-- URL --}}
                <div class="mb-3">
                    <label class="form-label">URL</label>
                    <input type="text" name="url" class="form-control" value="{{ old('url', $menu->url) }}" placeholder="/home">
                </div>

                {{-- Parent Menu --}}
                <div class="mb-3">
                    <label class="form-label">Parent Menu</label>
                    <select name="parent_id" class="form-select">
                        <option value="">-- No Parent (Main Menu) --</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" 
                                {{ old('parent_id', $menu->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Order --}}
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $menu->order) }}">
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy"></i> Update Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
