@foreach ($accounts as $account)
    @php($canManage = ! $account->isSystemOwner() && (auth()->user()->isSystemOwner() || in_array($account->admin_role, [0, 1], true)))
    <tr class="hover:bg-slate-50">
        <td class="px-5 py-4">
            <p class="font-semibold text-slate-900">{{ $account->fullname }}</p>
            <p class="mt-1 text-xs text-slate-600">{{ $account->email }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $account->phone ?: 'Chưa có số điện thoại' }}</p>
        </td>
        <td class="px-5 py-4">
            @if ($account->isSystemOwner())
                <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-800">System Owner</span>
            @elseif ($account->admin_role === 2)
                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">Nhân viên kho</span>
            @else
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">Tài khoản thường</span>
            @endif
        </td>
        <td class="px-5 py-4">
            @if ($account->is_active)
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Đang hoạt động</span>
            @else
                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800">Đã khóa</span>
            @endif
        </td>
        <td class="px-5 py-4 text-slate-600">{{ $account->inventory_transactions_count }}</td>
        <td class="px-5 py-4">
            <div class="flex justify-end gap-2">
                @if ($canManage)
                    <a href="{{ route('admin.accounts.edit', $account) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Sửa</a>
                    <form method="POST" action="{{ route('admin.accounts.destroy', $account) }}" onsubmit="return confirm('Xóa tài khoản này? Tài khoản có lịch sử phiếu sẽ không thể xóa.')">
                        @csrf @method('DELETE')
                        <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Xóa</button>
                    </form>
                @else
                    <span class="px-3 py-2 text-xs text-slate-400">Được bảo vệ</span>
                @endif
            </div>
        </td>
    </tr>
@endforeach
