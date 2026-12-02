@foreach ($categories as $category)
    <tr>
        <td colspan="3" class="p-0">
            <form id="category-{{ $category->id }}" method="POST" action="{{ route('admin.categories.update', $category) }}" class="grid items-center gap-3 p-3 md:grid-cols-[1fr_2fr_auto]">
                @csrf @method('PUT')
                <input name="name" value="{{ $category->name }}" required maxlength="150" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
                <input name="description" value="{{ $category->description }}" maxlength="1000" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
                <span class="text-sm text-slate-600 md:text-right">{{ $category->products_count }} mã vật tư</span>
            </form>
        </td>
        <td class="whitespace-nowrap px-5 py-3 text-right">
            <button form="category-{{ $category->id }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Lưu</button>
            @if ($category->products_count === 0)
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="ml-1 inline" onsubmit="return confirm('Xóa danh mục này?')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Xóa</button>
                </form>
            @endif
        </td>
    </tr>
@endforeach
