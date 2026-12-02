@foreach ($products as $product)
    @php($lowStock = (float) $product->stock_quantity <= (float) $product->min_stock_alert)
    <tr class="hover:bg-slate-50">
        <td class="px-5 py-4"><input type="checkbox" name="product_ids[]" value="{{ $product->id }}" aria-label="Chọn vật tư {{ $product->sku }}" class="product-checkbox rounded border-slate-300 text-blue-800 focus:ring-blue-700"></td>
        <td class="px-5 py-4">
            @if ($product->image)
                <img src="{{ '/storage/' . ltrim($product->image, '/') }}" alt="Ảnh {{ $product->name }}" class="h-12 w-12 rounded-lg border border-slate-200 bg-white object-contain">
            @else
                <span class="grid h-12 w-12 place-items-center rounded-lg bg-slate-100 text-xs text-slate-400" aria-label="Chưa có ảnh">—</span>
            @endif
        </td>
        <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-700">{{ $product->sku }}</td>
        <td class="px-5 py-4">
            <a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-blue-800 hover:underline">{{ $product->name }}</a>
            <p class="mt-1 text-xs text-slate-500">{{ $product->brand ?: 'Chưa xác định hãng' }}</p>
        </td>
        <td class="px-5 py-4 text-slate-600">{{ $product->category->name }}<span class="mt-1 block text-xs text-slate-400">{{ $product->brand ?: '—' }}</span></td>
        <td class="px-5 py-4 text-slate-600">{{ $product->location ?: '—' }}</td>
        <td class="px-5 py-4 text-right font-semibold text-slate-900">{{ number_format((float) $product->stock_quantity, 3) }} <span class="font-normal text-slate-500">{{ $product->unit }}</span></td>
        <td class="px-5 py-4">
            @if ($lowStock)
                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Sắp hết hàng</span>
            @else
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Đủ tồn</span>
            @endif
        </td>
    </tr>
@endforeach
