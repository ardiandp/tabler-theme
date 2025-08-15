<tbody>
    @forelse($menus as $menu)
        {{-- Parent Menu --}}
        <tr>
            <td>{{ $menu->id }}</td>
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
            <td class="text-nowrap">
                <a href="{{ route('settings.menus.edit', $menu->id) }}" 
                   class="btn btn-sm btn-warning me-1">
                    <i class="ti ti-edit"></i>
                </a>
                <form action="{{ route('settings.menus.delete', $menu->id) }}" 
                      method="POST" 
                      class="d-inline"
                      onsubmit="return confirm('Delete this menu?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="ti ti-trash"></i>
                    </button>
                </form>
            </td>
        </tr>

        {{-- Child Menus --}}
        @foreach($menu->children as $child)
            <tr>
                <td>{{ $child->id }}</td>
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
                <td class="text-nowrap">
                    <a href="{{ route('settings.menus.edit', $child->id) }}" 
                       class="btn btn-sm btn-warning me-1">
                        <i class="ti ti-edit"></i>
                    </a>
                    <form action="{{ route('settings.menus.delete', $child->id) }}" 
                          method="POST" 
                          class="d-inline"
                          onsubmit="return confirm('Delete this menu?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="ti ti-trash"></i>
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
