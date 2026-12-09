@extends('layouts.app')

@section('title', 'Trang chủ - Nền tảng Cho Thuê Xe Tự Lái Chuẩn 5 Sao')

@section('content')
<div class="space-y-16 pb-20">

    {{-- Hero Section with Integrated Search Bar & Metrics --}}
    <div class="relative bg-slate-950 text-white overflow-hidden">
        {{-- Ambient Gradient Glows --}}
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[120px] pointer-events-none -z-0"></div>
        <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-indigo-600/15 rounded-full blur-[120px] pointer-events-none -z-0"></div>

        {{-- Background Luxury Automotive Image with deep gradient blend --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80" 
                 alt="Car Rental Hero" 
                 class="w-full h-full object-cover object-center opacity-30 mix-blend-luminosity scale-105 transform duration-1000">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-blue-950/80"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-3xl space-y-4">
                <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full text-xs font-bold bg-blue-500/10 text-blue-400 border border-blue-500/20 backdrop-blur-md">
                    <span>DỊCH VỤ CHO THUÊ XE TỰ LÁI CHUẨN 5 SAO TẠI TP.HCM</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    Khám Phá Hành Trình <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-sky-300 to-teal-300">
                        Cùng Xe Đời Mới Giá Tốt
                    </span>
                </h1>

                <p class="text-slate-300 text-base sm:text-lg max-w-2xl font-light leading-relaxed">
                    Đội xe đa dạng hơn 50+ mẫu Sedan, SUV, MPV 7 chỗ đời mới 2023 - 2024. Đặt xe trực tuyến chỉ 5 phút, giao nhận xe tận nhà hỏa tốc khắp TP. Hồ Chí Minh.
                </p>

                {{-- Trust badges --}}
                <div class="pt-2 flex flex-wrap gap-4 text-xs text-slate-300 font-medium">
                    <span class="flex items-center space-x-1.5 bg-slate-900/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Bảo hiểm 2 chiều toàn diện</span>
                    </span>
                    <span class="flex items-center space-x-1.5 bg-slate-900/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Thanh toán VietQR minh bạch</span>
                    </span>
                    <span class="flex items-center space-x-1.5 bg-slate-900/60 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Cứu hộ giao thông 24/7</span>
                    </span>
                </div>
            </div>

            {{-- Floating Fast Search Card --}}
            <div class="mt-10 rounded-3xl bg-white/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl border border-white/20 text-slate-800">
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                        Tìm & Thuê Xe Trực Tuyến Hỏa Tốc
                    </span>
                    <span class="text-xs text-emerald-600 font-semibold bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200 hidden sm:inline-flex items-center space-x-1">
                        <span>●</span>
                        <span>Đang có sẵn xe bàn giao ngay</span>
                    </span>
                </div>

                <form action="{{ route('customer.vehicles.search') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Tên dòng xe</label>
                        <div class="relative">
                            <input type="text" name="keyword" placeholder="Camry, CX-5, Everest, VF8..." 
                                   class="w-full rounded-xl border border-slate-300 pl-4 pr-3 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Ngày nhận xe</label>
                        <input type="date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Ngày trả xe</label>
                        <input type="date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">
                    </div>

                    <div>
                        <button type="submit" 
                                class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-sm shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                            <span>Tìm xe phù hợp</span>
                            <span>→</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- 4 Stat Metric Counters --}}
            <div class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-4 text-center">
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="text-2xl sm:text-3xl font-black text-white font-mono">50+</div>
                    <div class="text-xs text-slate-400 mt-1">Dòng xe đời mới 2024</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="text-2xl sm:text-3xl font-black text-blue-400 font-mono">10.000+</div>
                    <div class="text-xs text-slate-400 mt-1">Chuyến đi an toàn</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="text-2xl sm:text-3xl font-black text-amber-400 font-mono">4.9 / 5.0</div>
                    <div class="text-xs text-slate-400 mt-1">Khách hàng hài lòng</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="text-2xl sm:text-3xl font-black text-emerald-400 font-mono">30 Phút</div>
                    <div class="text-xs text-slate-400 mt-1">Giao xe tận nơi TP.HCM</div>
                </div>
            </div>

        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

        {{-- Personal Booking Stats (for authenticated user) --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-900">
                    Tổng Quan Hoạt Động Của Bạn
                </h3>
                <a href="{{ route('customer.rentals') }}" class="text-xs font-bold text-blue-600 hover:underline">
                    Xem tất cả đơn thuê →
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                {{-- Chờ xác nhận --}}
                <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                        <span>Chờ xác nhận</span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-amber-600">
                        {{ $pendingCount }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Đơn chờ bàn giao xe</p>
                </div>

                {{-- Đang thuê --}}
                <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                        <span>Đang thuê</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21 2-2 2m-6 6 7-7a2.828 2.828 0 1 0-4-4l-7 7m0 0a5 5 0 1 0 7 7"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-blue-600">
                        {{ $confirmedCount }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Chuyến đi đang hoạt động</p>
                </div>

                {{-- Hoàn thành --}}
                <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                        <span>Chuyến đi hoàn tất</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-emerald-600">
                        {{ $completedCount }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Chuyến đi trọn vẹn an toàn</p>
                </div>

                {{-- Chi tiêu --}}
                <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                        <span>Tổng chi tiêu</span>
                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xl sm:text-2xl font-extrabold text-rose-600">
                        {{ number_format($totalSpent, 0, ',', '.') }} ₫
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Tích lũy điểm hội viên</p>
                </div>
            </div>
        </div>

        {{-- Quick Vehicle Category Chips --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Khám phá theo phân khúc xe</span>
                <a href="{{ route('customer.vehicles.search') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    Tất cả phân khúc →
                </a>
            </div>

            <div class="flex gap-2.5 overflow-x-auto pb-2 scrollbar-none">
                <a href="{{ route('customer.vehicles.search') }}" 
                   class="px-4 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs whitespace-nowrap shadow-sm hover:bg-blue-600 transition">
                    Tất Cả Các Dòng Xe
                </a>
                <a href="{{ route('customer.vehicles.search', ['type' => 'Sedan']) }}" 
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                    Sedan 4-5 Chỗ (Camry, Vios...)
                </a>
                <a href="{{ route('customer.vehicles.search', ['type' => 'SUV']) }}" 
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                    SUV Gầm Cao (CX-5, Everest...)
                </a>
                <a href="{{ route('customer.vehicles.search', ['type' => '7 chỗ']) }}" 
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                    7 Chỗ Gia Đình (Fortuner, Xpander...)
                </a>
                <a href="{{ route('customer.vehicles.search', ['type' => 'MPV']) }}" 
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                    MPV Cao Cấp (KIA Carnival)
                </a>
                <a href="{{ route('customer.vehicles.search', ['type' => 'Xe điện']) }}" 
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                    Xe Điện Thông Minh (VinFast VF8)
                </a>
            </div>
        </div>

        {{-- Featured Available Vehicles (Showroom Grid) --}}
        <div>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Showroom Đội Xe Cao Cấp</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Xe Nổi Bật Sẵn Sàng Bàn Giao</h2>
                    <p class="text-sm text-slate-500 mt-1">Đầy đủ phân khúc xe đời mới 2023 - 2024, khử khuẩn sạch bóng và kiểm tra kỹ thuật 100%</p>
                </div>
                <a href="{{ route('customer.vehicles.search') }}" 
                   class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition">
                    <span>Xem toàn bộ {{ \App\Models\Vehicle::count() }} xe</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($featuredVehicles as $vehicle)
                    @php
                        $isVehicleBooked = $vehicle->isBookedForDates();
                    @endphp
                    <div class="group rounded-3xl bg-white overflow-hidden shadow-xs hover:shadow-xl border border-slate-200/80 hover:border-blue-300 transition-all duration-300 flex flex-col justify-between transform hover:-translate-y-1">
                        <div>
                            {{-- Real High-Res Vehicle Photo --}}
                            <div class="h-56 bg-slate-100 relative overflow-hidden">
                                <img src="{{ $vehicle->image_url }}" 
                                     alt="{{ $vehicle->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                
                                {{-- Top status badge --}}
                                <div class="absolute top-3.5 left-3.5">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide uppercase bg-slate-900/80 text-white backdrop-blur-md shadow-sm">
                                        {{ $vehicle->type }}
                                    </span>
                                </div>

                                <div class="absolute top-3.5 right-3.5">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md {{ $isVehicleBooked ? 'bg-rose-500 text-white' : 'bg-emerald-500 text-white' }}">
                                        {{ $isVehicleBooked ? 'Đã có người đặt' : 'Có sẵn' }}
                                    </span>
                                </div>

                                {{-- Rating badge --}}
                                <div class="absolute bottom-3 left-3.5 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs font-bold text-slate-800 shadow-sm flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span>{{ $vehicle->rating }}</span>
                                    <span class="text-[10px] text-slate-400 font-normal">({{ $vehicle->review_count }} chuyến)</span>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-6">
                                <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-blue-600 transition">
                                    {{ $vehicle->name }}
                                </h3>
                                
                                <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                    <span>Mã:</span>
                                    <strong class="font-mono text-blue-700 bg-blue-50 border border-blue-200/80 px-2 py-0.5 rounded">{{ $vehicle->vehicle_code }}</strong>
                                    <span>•</span>
                                    <span>Biển số:</span>
                                    <strong class="font-mono text-slate-700 bg-slate-100 px-2 py-0.5 rounded">{{ $vehicle->license_plate }}</strong>
                                </div>

                                {{-- Specs 3 pills --}}
                                <div class="mt-4 grid grid-cols-3 gap-2 py-3 border-y border-slate-100 text-center text-xs text-slate-600">
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] text-slate-400 font-medium uppercase">Số chỗ</span>
                                        <span class="font-bold text-slate-800 text-xs">{{ $vehicle->seats ?? 5 }} chỗ</span>
                                    </div>
                                    <div class="flex flex-col items-center border-x border-slate-100">
                                        <span class="text-[10px] text-slate-400 font-medium uppercase">Hộp số</span>
                                        <span class="font-bold text-slate-800 text-xs truncate max-w-full">{{ $vehicle->transmission ?? 'Tự động' }}</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span class="text-[10px] text-slate-400 font-medium uppercase">Nhiên liệu</span>
                                        <span class="font-bold text-slate-800 text-xs">{{ $vehicle->fuel ?? 'Xăng' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Footer --}}
                        <div class="p-6 pt-0 flex items-center justify-between border-t border-slate-100 mt-2">
                            <div>
                                <span class="text-[11px] text-slate-400 block font-medium">Giá thuê 1 ngày</span>
                                <div class="text-xl font-black text-blue-600">
                                    {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                                </div>
                            </div>

                            @if($isVehicleBooked)
                                <button type="button" disabled
                                        class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-400 font-bold text-xs cursor-not-allowed border border-slate-200">
                                    Đã được đặt
                                </button>
                            @else
                                <a href="{{ route('customer.vehicles.show', $vehicle) }}" 
                                   class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-xs shadow-md shadow-blue-500/25 transition transform hover:scale-105">
                                    Đặt xe ngay →
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Why Choose Thuê xe (4 Advantages) --}}
        <div>
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Tiêu chuẩn dịch vụ khác biệt</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Tại Sao Nên Chọn Thuê xe Sài Gòn?</h2>
                <p class="text-sm text-slate-500 mt-2">Giải pháp di chuyển an toàn, tiện lợi và tiết kiệm nhất cho bạn và gia đình trên mọi nẻo đường.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-blue-400 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 group-hover:scale-110 transition shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Thủ tục 5 phút số hóa</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Chỉ cần CCCD gắn chip và Giấy phép lái xe bản gốc. Xác thực nhanh gọn, không giữ hộ khẩu hay tiền thế chấp rườm rà.
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-emerald-400 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 group-hover:scale-110 transition shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Khử khuẩn & Sạch 100%</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Mọi xe đều được rửa dọn sạch sẽ, xịt nano khử khuẩn thơm tho và kiểm tra an toàn kỹ thuật 30 hạng mục trước khi giao.
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-purple-400 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mb-5 group-hover:scale-110 transition shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Giao nhận tận nơi hỏa tốc</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Giao nhận xe tận nhà tại 24 quận, huyện TP.HCM và sảnh đón sân bay Tân Sơn Nhất theo yêu cầu trong 30-45 phút.
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-amber-400 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 group-hover:scale-110 transition shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Thanh toán VietQR an toàn</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        Chuyển khoản VietQR tự động, chính xác và tiện lợi. Báo giá trọn gói niêm yết, hoàn cọc 100% minh bạch ngay khi trả xe.
                    </p>
                </div>
            </div>
        </div>

        {{-- Customer Reviews & Testimonials --}}
        <div class="rounded-3xl bg-slate-50 p-8 sm:p-12 border border-slate-200/80">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Đánh giá từ khách hàng</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Trải Nghiệm Thực Tế Cùng Dịch Vụ Thuê Xe</h2>
                <p class="text-sm text-slate-500 mt-1">Hơn 10.000+ lượt khách hàng đã tin tưởng lựa chọn dịch vụ thuê xe của chúng tôi</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Review 1 --}}
                <div class="p-6 rounded-2xl bg-white shadow-xs border border-slate-200 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex space-x-1 text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Xe Toyota Camry đời mới chạy rất êm, giao xe đúng 7h sáng ngay sảnh chung cư Quận 1. Bạn nhân viên hướng dẫn tận tình, hợp đồng số hóa không rườm rà. Chắc chắn sẽ tiếp tục ủng hộ!"
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">
                            TM
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Anh Trần Minh Tuấn</strong>
                            <span class="text-[11px] text-slate-400">Doanh nhân • Thuê xe tại Quận 1</span>
                        </div>
                    </div>
                </div>

                {{-- Review 2 --}}
                <div class="p-6 rounded-2xl bg-white shadow-xs border border-slate-200 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex space-x-1 text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Gia đình mình thuê chiếc Kia Carnival đi du lịch Vũng Tàu cuối tuần. Xe rộng rãi, thơm tho sạch sẽ, điều hòa mát rượi. Thanh toán qua mã VietQR tiện lợi vô cùng."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 font-bold flex items-center justify-center text-xs">
                            YN
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Chị Hoàng Yến Nhi</strong>
                            <span class="text-[11px] text-slate-400">Gia đình • Thuê xe tại Tân Bình</span>
                        </div>
                    </div>
                </div>

                {{-- Review 3 --}}
                <div class="p-6 rounded-2xl bg-white shadow-xs border border-slate-200 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex space-x-1 text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Dịch vụ cực kỳ chuyên nghiệp. Anh Khoa hỗ trợ check thông tin GPLX và bàn giao xe rất chu đáo. Giá niêm yết trọn gói rõ ràng, không phát sinh bất kỳ khoản phí nào."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs">
                            QB
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Anh Nguyễn Quốc Bảo</strong>
                            <span class="text-[11px] text-slate-400">Khách du lịch • Thuê xe tại Gò Vấp</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Service & Representative Banner --}}
        <div class="rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 p-8 sm:p-12 text-white shadow-2xl border border-slate-800 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 relative z-10">
                <div class="flex flex-col sm:flex-row items-center sm:items-start lg:items-center gap-6">
                    <div class="relative shrink-0">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-tr from-blue-500 to-teal-400 p-0.5 shadow-xl shadow-blue-500/30 overflow-hidden">
                            <img src="{{ asset('images/anh_khoa.png') }}" 
                                 alt="Lê Nguyễn Anh Khoa" 
                                 class="w-full h-full object-cover rounded-2xl">
                        </div>
                        <span class="absolute -bottom-1 -right-1 bg-emerald-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full border-2 border-slate-950 shadow">
                            Online
                        </span>
                    </div>
                    <div class="space-y-3 text-center sm:text-left">
                        <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                            <span>Đại diện quản lý dịch vụ Thuê xe TP.HCM</span>
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white">
                            Bạn Cần Tư Vấn Chọn Xe Hoặc Hỗ Trợ 24/7?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                            Phụ trách điều phối & chăm sóc khách hàng: <strong class="text-white font-bold">Lê Nguyễn Anh Khoa</strong> • Hotline trực tiếp: <a href="tel:0981632437" class="text-blue-400 font-bold hover:underline font-mono">0981632437</a> • Địa chỉ: Công viên phần mềm Quang, Tòa nhà JPVE, Đ. Số 2, Trung Mỹ Tây, TP. Hồ Chí Minh.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 flex-shrink-0">
                    <a href="{{ route('services') }}" 
                       class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-lg shadow-blue-600/30 transition transform hover:scale-105">
                        Xem Trang Dịch Vụ & Giới Thiệu →
                    </a>
                    <a href="tel:0981632437" 
                       class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs border border-white/20 transition flex items-center space-x-1.5">
                        <span>0981632437</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Recent Bookings Table (if any) --}}
        @if($recentRentals->count() > 0)
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Đơn Thuê Gần Đây Của Bạn</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Theo dõi lịch trình các chuyến đi gần nhất</p>
                    </div>
                    <a href="{{ route('customer.rentals') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Xem tất cả →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3 rounded-l-xl">Mã đơn</th>
                                <th class="px-4 py-3">Xe</th>
                                <th class="px-4 py-3">Thời gian thuê</th>
                                <th class="px-4 py-3">Tổng tiền</th>
                                <th class="px-4 py-3">Trạng thái</th>
                                <th class="px-4 py-3 rounded-r-xl text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentRentals as $rental)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 font-mono font-bold text-slate-900 text-xs">
                                        #{{ $rental->id }}
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ $rental->vehicle->image_url }}" alt="{{ $rental->vehicle->name }}" class="w-12 h-9 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $rental->vehicle->name }}</div>
                                                <div class="text-xs text-slate-400 font-mono">{{ $rental->vehicle->license_plate }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-xs text-slate-600">
                                        <div>{{ $rental->start_date->format('d/m/Y') }}</div>
                                        <div class="text-slate-400">đến {{ $rental->end_date->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="py-4 font-bold text-blue-600 text-sm">
                                        {{ number_format($rental->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="py-4">
                                        @if($rental->status === 'pending')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                                Chờ xác nhận
                                            </span>
                                        @elseif($rental->status === 'confirmed')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                                Đang thuê
                                            </span>
                                        @elseif($rental->status === 'completed')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                Hoàn thành
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                                Đã hủy
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="{{ route('customer.rentals.show', $rental) }}" 
                                           class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                                            Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>

</div>
@endsection