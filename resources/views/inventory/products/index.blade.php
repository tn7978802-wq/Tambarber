@extends('layouts.admin')

@section('title', 'Danh mục vật tư')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-800">DANH MỤC KHO</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Vật tư &amp; thiết bị</h1>
            <p class="mt-1 text-sm text-slate-500">Tìm theo SN, tên thiết bị hoặc hãng; tồn kho chỉ thay đổi qua phiếu giao dịch.</p>
        </div>
        <div class="flex gap-2">
            <button type="submit" form="product-export-form" id="product-export-button" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Xuất CSV <span id="selected-product-count" class="hidden"></span>
            </button>
            <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">＋ Thêm vật tư</a>
        </div>
    </div>

    <form method="GET" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[1fr_240px_auto_auto]">
        <input name="q" value="{{ request('q') }}" placeholder="Tìm SN, tên hoặc hãng..." class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <select name="category_id" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <option value="">Tất cả danh mục</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Lọc</button>
        <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">Xóa lọc</a>
    </form>

    <p class="mb-3 text-xs text-slate-500">Chọn vật tư cần xuất; nếu không chọn dòng nào, CSV sẽ gồm toàn bộ kết quả theo bộ lọc hiện tại.</p>
    <form id="product-export-form" method="GET" action="{{ route('admin.exports.products') }}">
        @foreach (['q', 'category_id', 'stock'] as $filter)
            @if (request()->filled($filter))
                <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
            @endif
        @endforeach
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3"><input id="select-all-products" type="checkbox" aria-label="Chọn tất cả vật tư trên trang" class="rounded border-slate-300 text-blue-800 focus:ring-blue-700"></th><th class="px-5 py-3">Ảnh</th><th class="px-5 py-3">Mã SN</th><th class="px-5 py-3">Vật tư</th><th class="px-5 py-3">Danh mục / Hãng</th><th class="px-5 py-3">Vị trí</th><th class="px-5 py-3 text-right">Tồn kho</th><th class="px-5 py-3">Trạng thái</th></tr>
                </thead>
                <tbody id="products-list" class="divide-y divide-slate-100">
                    @if ($products->isEmpty())
                        <tr><td colspan="8" class="px-5 py-12 text-center text-slate-500">Không tìm thấy vật tư phù hợp.</td></tr>
                    @else
                        @include('inventory.products._rows', ['products' => $products])
                    @endif
                </tbody>
            </table>
        </div>
        <x-load-more :paginator="$products" target="products-list" unit="vật tư" />
    </div>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const checkboxList = document.getElementById('products-list');
            const selectAll = document.getElementById('select-all-products');
            const selectedCount = document.getElementById('selected-product-count');
            const exportButton = document.getElementById('product-export-button');

            const updateSelection = () => {
                const checkboxes = Array.from(checkboxList.querySelectorAll('.product-checkbox'));
                const count = checkboxes.filter((checkbox) => checkbox.checked).length;
                selectedCount.textContent = count > 0 ? `(${count} vật tư)` : '';
                selectedCount.classList.toggle('hidden', count === 0);
                exportButton.classList.toggle('border-blue-300', count > 0);
                exportButton.classList.toggle('bg-blue-50', count > 0);
                exportButton.classList.toggle('text-blue-800', count > 0);
                selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                selectAll.indeterminate = count > 0 && count < checkboxes.length;
            };

            selectAll.addEventListener('change', () => {
                checkboxList.querySelectorAll('.product-checkbox').forEach((checkbox) => {
                    checkbox.checked = selectAll.checked;
                });
                updateSelection();
            });

            checkboxList.addEventListener('change', (event) => {
                if (event.target.matches('.product-checkbox')) {
                    updateSelection();
                }
            });
            checkboxList.addEventListener('load-more:append', updateSelection);
            updateSelection();
        })();
    </script>
@endpush
