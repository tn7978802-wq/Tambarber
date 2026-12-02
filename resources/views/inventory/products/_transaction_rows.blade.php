@foreach ($transactions as $item)
    <tr>
        <td class="px-5 py-3"><a class="font-semibold text-blue-800 hover:underline" href="{{ route('admin.transactions.show', $item->transaction) }}">{{ $item->transaction->transaction_code }}</a></td>
        <td class="px-5 py-3 text-slate-600">{{ $item->transaction->transaction_date->format('d/m/Y H:i') }}</td>
        <td class="px-5 py-3 text-slate-600">{{ ['import' => 'Nhập kho', 'export' => 'Xuất kho', 'adjustment' => 'Kiểm kê'][$item->transaction->type] }}</td>
        <td class="px-5 py-3 font-semibold {{ $item->transaction->type === 'import' ? 'text-emerald-700' : ($item->transaction->type === 'export' ? 'text-blue-800' : 'text-amber-700') }}">{{ $item->transaction->type === 'export' ? '-' : ($item->transaction->type === 'import' ? '+' : '') }}{{ number_format((float) $item->quantity, 3) }} {{ $product->unit }}</td>
        <td class="px-5 py-3 text-slate-600">{{ $item->transaction->user?->fullname ?? '—' }}</td>
    </tr>
@endforeach
