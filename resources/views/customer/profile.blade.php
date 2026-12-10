@extends('layouts.app')

@section('title', 'Hồ sơ tài khoản - ' . $user->name)

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-8">
        <a href="{{ route('customer.dashboard') }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
            <span>← Quay lại Trang chủ</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
            Hồ Sơ & Tài Khoản Của Bạn
        </h1>
        <p class="text-sm text-slate-500">
            Quản lý thông tin liên hệ, giấy tờ bằng lái và bảo mật tài khoản cho các chuyến đi
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
            <p class="font-bold">Vui lòng kiểm tra lại thông tin:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Cột trái: Thẻ người dùng tóm tắt & Trạng thái xác thực (4 cols) --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="rounded-3xl bg-white p-6 sm:p-8 text-center shadow-xs border border-slate-200/80">
                <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white text-4xl font-black flex items-center justify-center mx-auto shadow-lg shadow-blue-500/25">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>
                <h2 class="mt-4 font-extrabold text-xl text-slate-900">{{ $user->name }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $user->email }}</p>
                
                <div class="mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                        <span>Khách hàng thành viên</span>
                    </span>
                </div>

                {{-- Thống kê cá nhân --}}
                <div class="mt-6 pt-6 border-t border-slate-100 text-left text-xs text-slate-600 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Tham gia từ:</span>
                        <strong class="text-slate-800">{{ $user->created_at->format('d/m/Y') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Tổng đơn thuê:</span>
                        <strong class="text-blue-600 font-bold">{{ $user->rentalContracts()->count() }} chuyến</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Đã hoàn thành:</span>
                        <strong class="text-emerald-600 font-bold">{{ $user->rentalContracts()->where('status', 'completed')->count() }} chuyến</strong>
                    </div>
                </div>

                {{-- Trạng thái hồ sơ --}}
                <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-100 text-left space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700 block mb-1">Hồ sơ thuê xe:</span>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Số điện thoại:</span>
                        <span class="{{ $user->phone ? 'text-emerald-600 font-bold' : 'text-amber-600 font-medium' }}">
                            {{ $user->phone ? 'Đã có' : 'Chưa có' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Căn cước công dân:</span>
                        <span class="{{ $user->citizen_id ? 'text-emerald-600 font-bold' : 'text-amber-600 font-medium' }}">
                            {{ $user->citizen_id ? 'Đã có' : 'Chưa có' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Giấy phép lái xe:</span>
                        <span class="{{ $user->driver_license ? 'text-emerald-600 font-bold' : 'text-amber-600 font-medium' }}">
                            {{ $user->driver_license ? 'Đã có' : 'Chưa có' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Địa chỉ thường trú:</span>
                        <span class="{{ $user->address ? 'text-emerald-600 font-bold' : 'text-amber-600 font-medium' }}">
                            {{ $user->address ? 'Đã cập nhật' : 'Chưa có' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: Form cập nhật thông tin & đổi mật khẩu (8 cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Form 1: Cập nhật thông tin --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Thông tin hồ sơ cá nhân
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Cập nhật thông tin chính xác giúp quá trình nhận xe diễn ra nhanh chóng
                        </p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        {{-- Họ tên & Email --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Họ và tên <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white font-medium">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Email đăng nhập <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white font-medium">
                            </div>
                        </div>

                        {{-- Số điện thoại & CCCD --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Số điện thoại liên hệ
                                </label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       placeholder="0912345678"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                                <span class="text-[11px] text-slate-400 mt-1 block">Dùng để tài xế gọi khi giao xe</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Số CCCD / CMND gắn chip <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="citizen_id" required minlength="9" maxlength="30"
                                       value="{{ old('citizen_id', $user->citizen_id) }}"
                                       placeholder="001202008888"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                                <span class="text-[11px] text-slate-400 mt-1 block">Xuất trình bản gốc khi nhận xe</span>
                            </div>
                        </div>

                        {{-- GPLX & Địa chỉ --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Số Giấy phép lái xe (GPLX) <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="driver_license" required minlength="6" maxlength="30"
                                       value="{{ old('driver_license', $user->driver_license) }}"
                                       placeholder="B2 - 790123456789"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                                <span class="text-[11px] text-slate-400 mt-1 block">Bằng B1/B2 còn hạn sử dụng</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Địa chỉ thường trú / hiện tại <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="address" required minlength="5" maxlength="255"
                                       value="{{ old('address', $user->address) }}"
                                       placeholder="Quận/Huyện, Tỉnh/Thành phố..."
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                                <span class="text-[11px] text-slate-400 mt-1 block">Địa chỉ nhận hợp đồng</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" 
                                class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-sm shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
                            <span>Lưu thông tin hồ sơ</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form 2: Đổi mật khẩu --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Bảo mật & Đổi mật khẩu
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Nên đổi mật khẩu định kỳ để bảo vệ an toàn cho tài khoản
                        </p>
                    </div>
                </div>

                <form action="{{ route('customer.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Mật khẩu hiện tại <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="current_password" required
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Mật khẩu mới <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password" required
                                       placeholder="Tối thiểu 6 ký tự"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Xác nhận mật khẩu mới <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" 
                                class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm shadow-sm transition flex items-center space-x-2">
                            <span>Cập nhật mật khẩu mới</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
