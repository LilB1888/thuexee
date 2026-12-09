@extends('layouts.app')

@section('title', 'Quản lý người dùng - Admin')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                ← Quay lại Dashboard
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                Quản Lý Người Dùng
            </h1>
            <p class="text-sm text-slate-500">
                Theo dõi danh sách khách hàng và quản trị viên, cập nhật thông tin và phân quyền tài khoản
            </p>
        </div>

        <div class="flex items-center space-x-2 text-xs font-semibold text-slate-600 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-2xs">
            <span>Tổng cộng: <strong>{{ $users->total() }}</strong> tài khoản</span>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 mb-6">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="keyword" value="{{ request('keyword', $keyword ?? '') }}" 
                       placeholder="Tìm theo họ tên, email, SĐT hoặc số CCCD..." 
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div class="sm:w-48">
                <select name="role" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="customer" @selected(request('role', $role ?? '') === 'customer')>Khách hàng</option>
                    <option value="admin" @selected(request('role', $role ?? '') === 'admin')>Quản trị viên</option>
                </select>
            </div>

            <div class="flex space-x-2">
                @if(request()->hasAny(['keyword', 'role']))
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-bold transition flex items-center justify-center">
                        ✕ Xóa lọc
                    </a>
                @endif
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                    Tìm kiếm
                </button>
            </div>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs border border-slate-200/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Tài khoản & Họ tên</th>
                        <th class="px-6 py-4">Số điện thoại / CCCD</th>
                        <th class="px-6 py-4">Địa chỉ</th>
                        <th class="px-6 py-4">Vai trò</th>
                        <th class="px-6 py-4 text-center">Số hợp đồng</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                        {{ mb_substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-sm">{{ $u->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-700">
                                <div>SĐT: <strong class="font-mono text-slate-900">{{ $u->phone ?? 'Chưa cập nhật' }}</strong></div>
                                <div class="text-slate-500 mt-0.5">CCCD: <span class="font-mono">{{ $u->citizen_id ?? 'Chưa cập nhật' }}</span></div>
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-600 max-w-xs truncate">
                                {{ $u->address ?? 'Chưa cập nhật' }}
                            </td>

                            <td class="px-6 py-4">
                                @if($u->role === 'admin')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                                        Quản trị viên
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        Khách hàng
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center font-bold text-slate-700">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-xs">
                                    {{ $u->rental_contracts_count }} đơn
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.users.edit', $u) }}" 
                                       class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition">
                                        Sửa
                                    </a>

                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" 
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản {{ $u->name }}?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition">
                                                Xóa
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                Không tìm thấy tài khoản người dùng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
