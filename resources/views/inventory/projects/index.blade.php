@extends('layouts.admin')

@section('title', 'Dự án và chi nhánh')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-blue-800">ĐIỂM SỬ DỤNG VẬT TƯ</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-950">Dự án &amp; chi nhánh</h1>
    </div>
    <form method="POST" action="{{ route('admin.projects.store') }}" class="mb-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
        @csrf
        <input name="name" required placeholder="Tên dự án / chi nhánh *" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="code" placeholder="Mã dự án" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="location" placeholder="Địa điểm" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="contact_person" placeholder="Người phụ trách" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <input name="phone" placeholder="Điện thoại" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
        <button class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Thêm dự án</button>
    </form>

    <div id="projects-list" class="space-y-4">
        @if ($projects->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">Chưa có dự án hoặc chi nhánh.</p>
        @else
            @include('inventory.projects._rows', ['projects' => $projects])
        @endif
    </div>
    <div class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <x-load-more :paginator="$projects" target="projects-list" unit="dự án" />
    </div>
@endsection
