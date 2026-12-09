@extends('layouts.app')

@section('title', 'Chỉnh sửa thông tin người dùng - ' . $user->name)

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
            <span>← Quay lại danh sách người dùng</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
            Chỉnh Sửa Thông Tin Người Dùng
        </h1>
        <p class="text-sm text-slate-500">
            Cập nhật hồ sơ thông tin cá nhân, giấy phép lái xe và vai trò của tài khoản #{{ $user->id }}
        </p>
    </div>

    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
        <div class="flex items-center space-x-4 mb-6 pb-6 border-b border-slate-100">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold text-xl flex items-center justify-center shadow-md">
                {{ mb_substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                <div class="text-xs text-slate-400 flex items-center space-x-2 mt-0.5">
                    <span>Mã ID: #{{ $user->id }}</span>
                    <span>•</span>
                    <span>Ngày tham gia: {{ $user->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Họ tên & Email --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Họ và tên <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>
                </div>

                {{-- Số điện thoại & CCCD --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Số điện thoại
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               placeholder="0912345678"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Số CCCD / CMND
                        </label>
                        <input type="text" name="citizen_id" value="{{ old('citizen_id', $user->citizen_id) }}"
                               placeholder="001202008888"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>
                </div>

                {{-- GPLX & Vai trò --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Số Giấy phép lái xe (GPLX)
                        </label>
                        <input type="text" name="driver_license" value="{{ old('driver_license', $user->driver_license) }}"
                               placeholder="B2 - 790123456789"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Phân quyền / Vai trò <span class="text-rose-500">*</span>
                        </label>
                        <select name="role" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                            <option value="customer" @selected(old('role', $user->role) === 'customer')>Khách hàng (Customer)</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Quản trị viên (Admin)</option>
                        </select>
                    </div>
                </div>

                {{-- Địa chỉ --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Địa chỉ thường trú / liên hệ
                    </label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                </div>

                {{-- Đổi mật khẩu mới --}}
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Đặt lại mật khẩu mới (Tùy chọn)
                    </label>
                    <input type="password" name="password" 
                           placeholder="Bỏ trống nếu không muốn thay đổi mật khẩu người dùng"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    <span class="text-[11px] text-slate-400 mt-1 block">Tối thiểu 6 ký tự nếu nhập</span>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    Hủy bỏ
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
