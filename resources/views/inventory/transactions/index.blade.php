@extends('layouts.admin')

@section('title', 'Lịch sử giao dịch')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-800">NHẬP · XUẤT · KIỂM KÊ</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-950">Lịch sử giao dịch</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="submit" form="transaction-export-form" id="transaction-export-button" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Xuất CSV <span id="selected-transaction-count" class="hidden"></span>
            </button>
            <a href="{{ route('admin.transactions.create', 'adjustment') }}" class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-800 hover:bg-amber-100">＋ Kiểm kê</a>
            <a href="{{ route('admin.transactions.create', 'import') }}" class="rounded-lg bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">＋ Tạo phiếu</a>
        </div>
    </div>

    <form method="GET" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_180px_160px_160px_auto]">
        <input name="q" value="{{ request('q') }}" placeholder="Mã phiếu hoặc công trình..." class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <select name="type" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <option value="">Tất cả loại phiếu</option>
            @foreach (['import' => 'Nhập kho', 'export' => 'Xuất kho', 'adjustment' => 'Kiểm kê'] as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" aria-label="Từ ngày" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input type="date" name="to" value="{{ request('to') }}" aria-label="Đến ngày" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Lọc</button>
    </form>

    <p class="mb-3 text-xs text-slate-500">Chọn các phiếu cần xuất; nếu không chọn phiếu nào, CSV sẽ gồm toàn bộ kết quả theo bộ lọc hiện tại.</p>
    <form id="transaction-export-form" method="GET" action="{{ route('admin.exports.transactions') }}">
        @foreach (['q', 'type', 'from', 'to'] as $filter)
            @if (request()->filled($filter))
                <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
            @endif
        @endforeach
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3"><input id="select-all-transactions" type="checkbox" aria-label="Chọn tất cả phiếu trên trang" class="rounded border-slate-300 text-blue-800 focus:ring-blue-700"></th>
                            <th class="px-5 py-3">Mã phiếu</th>
                            <th class="px-5 py-3">Loại phiếu</th>
                            <th class="px-5 py-3">Ngày giao dịch</th>
                            <th class="px-5 py-3">Dự án / Nhà cung cấp</th>
                            <th class="px-5 py-3">Người thực hiện</th>
                            <th class="px-5 py-3">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody id="transactions-list" class="divide-y divide-slate-100">
                        @if ($transactions->isEmpty())
                            <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">Không có phiếu giao dịch phù hợp.</td></tr>
                        @else
                            @include('inventory.transactions._rows', ['transactions' => $transactions])
                        @endif
                    </tbody>
                </table>
            </div>
            <x-load-more :paginator="$transactions" target="transactions-list" unit="phiếu" />
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const checkboxList = document.getElementById('transactions-list');
            const selectAll = document.getElementById('select-all-transactions');
            const selectedCount = document.getElementById('selected-transaction-count');
            const exportButton = document.getElementById('transaction-export-button');

            const updateSelection = () => {
                const checkboxes = Array.from(checkboxList.querySelectorAll('.transaction-checkbox'));
                const count = checkboxes.filter((checkbox) => checkbox.checked).length;
                selectedCount.textContent = count > 0 ? `(${count} phiếu)` : '';
                selectedCount.classList.toggle('hidden', count === 0);
                exportButton.classList.toggle('border-blue-300', count > 0);
                exportButton.classList.toggle('bg-blue-50', count > 0);
                exportButton.classList.toggle('text-blue-800', count > 0);
                selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                selectAll.indeterminate = count > 0 && count < checkboxes.length;
            };

            selectAll.addEventListener('change', () => {
                checkboxList.querySelectorAll('.transaction-checkbox').forEach((checkbox) => {
                    checkbox.checked = selectAll.checked;
                });
                updateSelection();
            });

            checkboxList.addEventListener('change', (event) => {
                if (event.target.matches('.transaction-checkbox')) {
                    updateSelection();
                }
            });
            checkboxList.addEventListener('load-more:append', updateSelection);
            updateSelection();
        })();
    </script>
@endpush
