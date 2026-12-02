@foreach ($transactions as $transaction)
    <tr class="hover:bg-slate-50">
        <td class="px-5 py-4"><input type="checkbox" name="transaction_ids[]" value="{{ $transaction->id }}" aria-label="Chọn phiếu {{ $transaction->transaction_code }}" class="transaction-checkbox rounded border-slate-300 text-blue-800 focus:ring-blue-700"></td>
        <td class="px-5 py-4"><a href="{{ route('admin.transactions.show', $transaction) }}" class="font-mono text-xs font-semibold text-blue-800 hover:underline">{{ $transaction->transaction_code }}</a></td>
        <td class="px-5 py-4">
            @php($badge = ['import' => 'bg-emerald-100 text-emerald-800', 'export' => 'bg-blue-100 text-blue-800', 'adjustment' => 'bg-amber-100 text-amber-800'][$transaction->type])
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ ['import' => 'Nhập kho', 'export' => 'Xuất kho', 'adjustment' => 'Kiểm kê'][$transaction->type] }}</span>
        </td>
        <td class="px-5 py-4 text-slate-600">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
        <td class="px-5 py-4 text-slate-700">{{ $transaction->project_or_supplier_name }}</td>
        <td class="px-5 py-4 text-slate-600">{{ $transaction->user?->fullname ?? '—' }}</td>
        <td class="px-5 py-4"><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">{{ $transaction->status === 'completed' ? 'Hoàn tất' : $transaction->status }}</span></td>
    </tr>
@endforeach
