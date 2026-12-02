@extends('layouts.admin')

@section('title', 'Nhà cung cấp')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-blue-800">ĐỐI TÁC</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-950">Nhà cung cấp</h1>
    </div>
    <form method="POST" action="{{ route('admin.suppliers.store') }}" class="mb-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
        @csrf
        <input name="name" required placeholder="Tên nhà cung cấp *" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="contact_person" placeholder="Người liên hệ" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="phone" placeholder="Số điện thoại" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="email" type="email" placeholder="Email" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="address" placeholder="Địa chỉ" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <button class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Thêm nhà cung cấp</button>
    </form>

    <div id="suppliers-list" class="space-y-4">
        @if ($suppliers->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">Chưa có nhà cung cấp.</p>
        @else
            @include('inventory.suppliers._rows', ['suppliers' => $suppliers])
        @endif
    </div>
    <div class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <x-load-more :paginator="$suppliers" target="suppliers-list" unit="nhà cung cấp" />
    </div>
@endsection
