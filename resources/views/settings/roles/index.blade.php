@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="page-title">Edit Role</h2>
        <a href="{{ route('settings.roles') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

<tbody>
    @forelse($menus as $menu)
        {{-- Parent Menu --}}
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $menu->name }}</td>
            <td>
                @if($menu->icon)
                    <i class="{{ $menu->icon }} me-1"></i>
                @endif
            </td>
            <td>{{ $menu->url ?? '-' }}</td>
            <td>-</td>
            <td>{{ $menu->order ?? '-' }}</td>
            <td>{{ $menu->created_at->format('Y-m-d') }}</td>
            <td width="200">
                <a href="{{ route('settings.menus.edit', $menu->id) }}" class="btn btn-sm btn-warning">
                    <i class="ti ti-edit"></i> Edit
                </a>
                <form action="{{ route('settings.menus.delete', $menu->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Delete this menu?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="ti ti-trash"></i> Delete
                    </button>
                </form>
            </td>
        </tr>

        {{-- Child Menus --}}
        @foreach($menu->children as $child)
            <tr>
                <td>{{ $menu->id }}.{{ $loop->iteration }}</td>
                <td class="ps-4">— {{ $child->name }}</td>
                <td>
                    @if($child->icon)
                        <i class="{{ $child->icon }} me-1"></i>
                    @endif
                </td>
                <td>{{ $child->url ?? '-' }}</td>
                <td>{{ $child->parent->name ?? '-' }}</td>
                <td>{{ $child->order ?? '-' }}</td>
                <td>{{ $child->created_at->format('Y-m-d') }}</td>
                <td width="200">
                    <a href="{{ route('settings.menus.edit', $child->id) }}" class="btn btn-sm btn-warning">
                        <i class="ti ti-edit"></i> Edit
                    </a>
                    <form action="{{ route('settings.menus.delete', $child->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Delete this menu?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="ti ti-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    @empty
        <tr>
            <td colspan="8" class="text-center text-muted">No menus found</td>
        </tr>
    @endforelse
</tbody>
