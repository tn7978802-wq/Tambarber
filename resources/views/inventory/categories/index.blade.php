@extends('layouts.admin')

@section('title', 'Danh mục vật tư')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-blue-800">DỮ LIỆU NỀN</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-950">Danh mục vật tư</h1>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="mb-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-[1fr_2fr_auto]">
        @csrf
        <input name="name" required maxlength="150" placeholder="Tên danh mục" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="description" maxlength="1000" placeholder="Mô tả" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <button class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Thêm danh mục</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Tên danh mục</th><th class="px-5 py-3">Mô tả</th><th class="px-5 py-3">Số mã vật tư</th><th class="px-5 py-3 text-right">Thao tác</th></tr></thead>
                <tbody id="categories-list" class="divide-y divide-slate-100">
                    @if ($categories->isEmpty())
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Chưa có danh mục.</td></tr>
                    @else
                        @include('inventory.categories._rows', ['categories' => $categories])
                    @endif
                </tbody>
            </table>
        </div>
        <x-load-more :paginator="$categories" target="categories-list" unit="danh mục" />
    </div>
@endsection
