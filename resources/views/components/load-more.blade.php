@props(['paginator', 'target', 'unit' => 'mục'])

<div class="border-t border-slate-200 px-5 py-4 text-center" data-load-more data-target="{{ $target }}" data-next-page-url="{{ $paginator->nextPageUrl() }}" data-loaded-count="{{ count($paginator->items()) }}" data-total-count="{{ $paginator->total() }}" data-unit="{{ $unit }}">
    <p class="mb-3 text-xs text-slate-500" data-load-more-count>
        Đang hiển thị {{ count($paginator->items()) }} / {{ $paginator->total() }} {{ $unit }}
    </p>
    <button type="button" data-load-more-button @disabled(! $paginator->hasMorePages()) @class([
        'rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800',
        'hidden' => ! $paginator->hasMorePages(),
    ])>Xem thêm</button>
    <p class="text-xs text-slate-500" data-load-more-end @if ($paginator->hasMorePages()) hidden @endif>Đã tải hết.</p>
    <p class="mt-2 text-sm text-rose-700" data-load-more-error role="alert" hidden></p>
</div>
