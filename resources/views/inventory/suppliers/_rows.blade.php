@foreach ($suppliers as $supplier)
    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form id="supplier-{{ $supplier->id }}" method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @csrf @method('PUT')
            <label class="text-xs font-medium text-slate-500">Tên nhà cung cấp<input name="name" value="{{ $supplier->name }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
            <label class="text-xs font-medium text-slate-500">Người liên hệ<input name="contact_person" value="{{ $supplier->contact_person }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
            <label class="text-xs font-medium text-slate-500">Điện thoại<input name="phone" value="{{ $supplier->phone }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
            <label class="text-xs font-medium text-slate-500">Email<input name="email" type="email" value="{{ $supplier->email }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
            <label class="text-xs font-medium text-slate-500">Địa chỉ<input name="address" value="{{ $supplier->address }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
            <label class="text-xs font-medium text-slate-500">Ghi chú<input name="notes" value="{{ $supplier->notes }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-blue-700 focus:ring-blue-700"></label>
        </form>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <span class="text-xs text-slate-500">{{ $supplier->inventory_transactions_count }} phiếu nhập liên quan</span>
            <div class="flex gap-2">
                <button form="supplier-{{ $supplier->id }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Lưu thay đổi</button>
                <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Xóa nhà cung cấp này?')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Xóa</button>
                </form>
            </div>
        </div>
    </article>
@endforeach
