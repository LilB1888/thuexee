@extends('layouts.app')

@section('title', 'Cổng Quản Trị Hệ Thống - Thuê Xe Cao Cấp')

@section('content')
<div class="space-y-16 pb-24 bg-slate-50/60">

    {{-- ========================================================================= --}}
    {{-- 1. HERO SECTION: PREMIUM AUTOMOTIVE CINEMATIC PRESENTATION               --}}
    {{-- ========================================================================= --}}
    <div class="relative bg-slate-950 text-white overflow-hidden">
        {{-- Luxury Studio Atmosphere & Contrast Glows --}}
        <div class="absolute -top-32 left-1/4 w-[700px] h-[700px] bg-blue-600/15 rounded-full blur-[160px] pointer-events-none z-0"></div>
        <div class="absolute -bottom-32 right-1/4 w-[600px] h-[600px] bg-cyan-500/10 rounded-full blur-[140px] pointer-events-none z-0"></div>

        {{-- Cinematic Automotive Background (Crisp luxury performance vehicle) --}}
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=2000&q=85" 
                 alt="Luxury Automotive Showroom" 
                 class="w-full h-full object-cover object-center opacity-30 transform duration-1000">
            {{-- Precision gradient overlay masks for optimal typography contrast --}}
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-28 sm:pt-20 sm:pb-32">
            <div class="max-w-3xl space-y-6">
                
                {{-- Luxury Category Badge (Clean Typographic Pill) --}}
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-blue-500/15 text-sky-300 border border-blue-400/30 backdrop-blur-md">
                    <span class="tracking-widest uppercase text-[11px]">CỔNG QUẢN TRỊ HỆ THỐNG • DỊCH VỤ THUÊ XE 5 SAO TP.HCM</span>
                </div>

                {{-- Headline with Blue-Cyan Gradient Accent --}}
                <div class="space-y-2">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-[1.1]">
                        Khám Phá Hành Trình <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-sky-300 to-cyan-300">
                            Cùng Xe Đời Mới Giá Tốt
                        </span>
                    </h1>
                </div>

                {{-- Subtitle Description --}}
                <p class="text-slate-300 text-base sm:text-lg font-normal leading-relaxed max-w-2xl">
                    Đội xe đa dạng hơn 50+ mẫu Sedan, SUV, MPV 7 chỗ đời mới 2023 - 2024. Giám sát điều phối xe, quản trị đội xe và trải nghiệm trực quan như phía khách hàng.
                </p>

                {{-- Trust Badges Pill Bar (Minimalist Typography - No Icons) --}}
                <div class="pt-1 flex flex-wrap gap-2.5 text-xs text-slate-300 font-medium">
                    <div class="bg-slate-900/90 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-white/10">
                        <span class="text-emerald-400 font-bold mr-1.5">[BẢO HIỂM]</span>
                        <span>Bảo hiểm vật chất 2 chiều toàn diện</span>
                    </div>
                    <div class="bg-slate-900/90 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-white/10">
                        <span class="text-sky-400 font-bold mr-1.5">[THANH TOÁN]</span>
                        <span>VietQR & Tiền mặt minh bạch</span>
                    </div>
                    <div class="bg-slate-900/90 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-white/10">
                        <span class="text-amber-400 font-bold mr-1.5">[CỨU HỘ]</span>
                        <span>Hỗ trợ kỹ thuật đường dài 24/7</span>
                    </div>
                </div>

                {{-- Action CTAs (Bold & High Contrast - No Icons) --}}
                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.vehicles.create') }}" 
                       class="inline-flex items-center px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-sm shadow-lg shadow-blue-600/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer">
                        Thêm xe mới
                    </a>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="inline-flex items-center px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-sm border border-white/20 backdrop-blur-md transition-all duration-200 cursor-pointer">
                        Báo cáo thống kê
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 2. PREMIUM SEARCH BOX (OVERLAPPING HERO SECTION - NO ICONS)              --}}
    {{-- ========================================================================= --}}
    <div class="relative -mt-14 sm:-mt-20 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-2xl shadow-slate-900/10 border border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                <div class="flex items-center space-x-2.5">
                    <span class="px-2.5 py-0.5 rounded bg-blue-600 text-white text-[10px] font-black uppercase tracking-wider">SHOWROOM</span>
                    <span class="text-xs font-black uppercase tracking-wider text-slate-800">
                        Tìm & Lọc Xe Trong Showroom
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                        Sẵn sàng bàn giao: {{ $availableVehicles }}/{{ $totalVehicles }} xe
                    </span>
                </div>
            </div>

            <form action="{{ route('admin.vehicles.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <input type="hidden" name="view" value="grid">
                
                {{-- Field 1: Tên dòng xe / Biển số (No Icon) --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Tên dòng xe / Biển số
                    </label>
                    <input type="text" 
                           name="keyword" 
                           placeholder="Camry, CX-5, Everest, VF8..." 
                           class="w-full h-12 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-slate-50/50 hover:bg-white placeholder:text-slate-400 placeholder:font-normal outline-none">
                </div>

                {{-- Field 2: Phân khúc xe (No Icon) --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Phân khúc xe
                    </label>
                    <select name="type" 
                            class="w-full h-12 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-slate-50/50 hover:bg-white cursor-pointer outline-none">
                        <option value="">Tất cả phân khúc</option>
                        <option value="Sedan">Sedan 4-5 Chỗ</option>
                        <option value="SUV">SUV Gầm Cao</option>
                        <option value="7 chỗ">7 Chỗ Gia Đình</option>
                        <option value="MPV">MPV Cao Cấp</option>
                        <option value="Xe điện">Xe Điện Thông Minh</option>
                        <option value="Khác">Khác (Bán tải / Dòng khác)</option>
                    </select>
                </div>

                {{-- Field 3: Trạng thái xe (No Icon) --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Trạng thái xe
                    </label>
                    <select name="status" 
                            class="w-full h-12 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-slate-50/50 hover:bg-white cursor-pointer outline-none">
                        <option value="">Tất cả trạng thái</option>
                        <option value="available" selected>Có sẵn bàn giao</option>
                        <option value="rented">Đang cho thuê</option>
                        <option value="maintenance">Đang bảo trì</option>
                    </select>
                </div>

                {{-- Field 4: Nút tìm xe trong showroom (Pure Blue CTA - No Icon) --}}
                <div>
                    <button type="submit" 
                            class="w-full h-12 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-black text-sm shadow-md shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center cursor-pointer">
                        Tìm xe trong showroom
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 3. KEY STAT METRICS CARDS (50+ MẪU XE, 10.000+ LƯỢT THUÊ... - NO ICONS)  --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            {{-- Card 1: 50+ Mẫu Xe --}}
            <div class="group rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:border-blue-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/60">ĐỘI XE</span>
                    <span class="text-[11px] font-semibold text-slate-400">Đời mới 2024</span>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-slate-900 font-mono-num tracking-tight stat-counter" data-target="50">50+</div>
                <h3 class="text-sm font-bold text-slate-800 mt-2">Dòng Xe Đời Mới 2024</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Đầy đủ phân khúc Sedan, SUV, MPV 7 chỗ và xe điện thông minh</p>
            </div>

            {{-- Card 2: 10.000+ Lượt Thuê --}}
            <div class="group rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:border-sky-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200/60">HÀNH TRÌNH</span>
                    <span class="text-[11px] font-semibold text-slate-400">Tin cậy</span>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-slate-900 font-mono-num tracking-tight stat-counter" data-target="10000">10.000+</div>
                <h3 class="text-sm font-bold text-slate-800 mt-2">Chuyến Đi An Toàn</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Hơn 10.000 lượt khách hàng cá nhân & doanh nghiệp tin tưởng</p>
            </div>

            {{-- Card 3: 4.9 / 5.0 Đánh Giá --}}
            <div class="group rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:border-amber-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/60">ĐÁNH GIÁ</span>
                    <span class="text-[11px] font-semibold text-slate-400">98.6% hài lòng</span>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-slate-900 font-mono-num tracking-tight">4.9 / 5.0</div>
                <h3 class="text-sm font-bold text-slate-800 mt-2">Khách Hàng Hài Lòng</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Đánh giá chất lượng phục vụ 5 sao và bảo dưỡng chu đáo</p>
            </div>

            {{-- Card 4: 30 Phút Hỗ Trợ --}}
            <div class="group rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:border-emerald-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/60">HỎA TỐC</span>
                    <span class="text-[11px] font-semibold text-slate-400">Toàn TP.HCM</span>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-slate-900 font-mono-num tracking-tight">30 Phút</div>
                <h3 class="text-sm font-bold text-slate-800 mt-2">Giao Xe Tận Nơi TP.HCM</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Bàn giao hỏa tốc tại sân bay Tân Sơn Nhất và các quận, huyện</p>
            </div>

        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 4. TRUNG TÂM ĐIỀU HÀNH 5 CHỨC NĂNG QUẢN TRỊ TRỌNG TÂM (NO ICONS)           --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-blue-600">Trung Tâm Điều Hành</span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-0.5">
                    Các Chức Năng Quản Trị Trọng Tâm
                </h2>
            </div>
            <span class="text-xs text-slate-400 hidden sm:inline">Phím tắt truy cập nhanh các phân hệ</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            
            {{-- Module 1: Trang chủ --}}
            <a href="{{ route('admin.home') }}" 
               class="group relative rounded-2xl bg-white p-5 shadow-xs border border-blue-200/80 hover:border-blue-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 bg-gradient-to-b from-blue-50/30 to-white flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-blue-100 text-blue-800">PORTAL</span>
                        <span class="text-[10px] font-bold text-blue-600 uppercase">Đang xem</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900 group-hover:text-blue-600 transition">Trang Chủ</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Tổng quan vận hành và showroom trực quan</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-blue-600">
                    Xem trang chủ
                </div>
            </a>

            {{-- Module 2: Quản lý xe --}}
            <a href="{{ route('admin.vehicles.index') }}" 
               class="group relative rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:border-sky-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200/60">XE</span>
                        <span class="text-[10px] font-bold text-slate-400">{{ $totalVehicles }} xe</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900 group-hover:text-sky-600 transition">Quản Lý Xe</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Thêm xe mới, bảng giá & góc chụp showroom</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-sky-600">
                    Vào quản lý xe
                </div>
            </a>

            {{-- Module 3: Hợp đồng & Đơn thuê --}}
            <a href="{{ route('admin.rental-contracts.index') }}" 
               class="group relative rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:border-amber-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/60">ĐƠN THUÊ</span>
                        <span class="text-[10px] font-bold text-amber-600">{{ $pendingCount }} chờ duyệt</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900 group-hover:text-amber-600 transition">Hợp Đồng & Đơn Thuê</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Duyệt đơn, xác thực giấy tờ & thanh toán VietQR</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-amber-600">
                    Xử lý hợp đồng
                </div>
            </a>

            {{-- Module 4: Người dùng --}}
            <a href="{{ route('admin.users.index') }}" 
               class="group relative rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:border-indigo-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200/60">TÀI KHOẢN</span>
                        <span class="text-[10px] font-bold text-slate-400">Danh bạ</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900 group-hover:text-indigo-600 transition">Người Dùng</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Danh bạ khách hàng, lịch sử thuê & phân quyền</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-indigo-600">
                    Quản lý người dùng
                </div>
            </a>

            {{-- Module 5: Dịch vụ --}}
            <a href="{{ route('services') }}" 
               class="group relative rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 hover:border-emerald-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/60">DỊCH VỤ</span>
                        <span class="text-[10px] font-bold text-emerald-600">5 sao</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900 group-hover:text-emerald-600 transition">Dịch Vụ</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Giới thiệu dịch vụ 5 sao, quy chuẩn & hotline 24/7</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-emerald-600">
                    Xem trang dịch vụ
                </div>
            </a>

        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 5. TỔNG QUAN HOẠT ĐỘNG HỆ THỐNG (ADMIN FLEET & CONTRACT OPERATIONS)       --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-blue-600">Báo Cáo Điều Phối</span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">
                    Tổng Quan Hoạt Động Hệ Thống
                </h2>
                <p class="text-xs text-slate-500">Giám sát trạng thái đơn thuê, doanh thu tích lũy và điều động xe theo thời gian thực</p>
            </div>
            <div class="flex items-center space-x-3 text-xs font-bold">
                <a href="{{ route('admin.vehicles.create') }}" class="text-emerald-600 hover:text-emerald-700 hover:underline">
                    Thêm xe mới
                </a>
                <span class="text-slate-300">•</span>
                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 hover:underline">
                    Xem báo cáo thống kê chi tiết
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            
            {{-- Chờ duyệt đơn --}}
            <a href="{{ route('admin.rental-contracts.index', ['status' => 'pending']) }}" 
               class="group block rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:shadow-xl hover:border-amber-400 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                    <span class="group-hover:text-amber-600 transition font-bold">Chờ duyệt đơn</span>
                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-black uppercase">Đang chờ</span>
                </div>
                <p class="mt-4 text-3xl font-black text-amber-600 font-mono-num">
                    {{ $pendingCount }}
                </p>
                <div class="mt-2 text-xs text-slate-400">
                    Đơn thuê mới cần duyệt
                </div>
            </a>

            {{-- Đang cho thuê --}}
            <a href="{{ route('admin.rental-contracts.index', ['status' => 'confirmed']) }}" 
               class="group block rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:shadow-xl hover:border-blue-400 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                    <span class="group-hover:text-blue-600 transition font-bold">Đang cho thuê</span>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-black uppercase">Lăn bánh</span>
                </div>
                <p class="mt-4 text-3xl font-black text-blue-600 font-mono-num">
                    {{ $confirmedCount }}
                </p>
                <div class="mt-2 text-xs text-slate-400">
                    Xe đang phục vụ khách hàng
                </div>
            </a>

            {{-- Chuyến đi hoàn tất --}}
            <a href="{{ route('admin.rental-contracts.index', ['status' => 'completed']) }}" 
               class="group block rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:shadow-xl hover:border-emerald-400 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                    <span class="group-hover:text-emerald-600 transition font-bold">Chuyến đi hoàn tất</span>
                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase">Hoàn tất</span>
                </div>
                <p class="mt-4 text-3xl font-black text-emerald-600 font-mono-num">
                    {{ $completedCount }}
                </p>
                <div class="mt-2 text-xs text-slate-400">
                    Chuyến đi trọn vẹn an toàn
                </div>
            </a>

            {{-- Tổng doanh thu --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="group block rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80 hover:shadow-xl hover:border-indigo-400 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between text-slate-500 text-xs sm:text-sm font-semibold">
                    <span class="group-hover:text-indigo-600 transition font-bold">Tổng doanh thu</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase">Tích lũy</span>
                </div>
                <p class="mt-4 text-2xl sm:text-3xl font-black text-indigo-600 font-mono-num">
                    {{ number_format($totalSpent, 0, ',', '.') }} ₫
                </p>
                <div class="mt-2 text-xs text-slate-400">
                    Doanh thu đơn hợp lệ
                </div>
            </a>

        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 6. QUICK VEHICLE CATEGORY CHIPS (NO ICONS)                               --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3.5">
            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Khám phá theo phân khúc xe</span>
            <a href="{{ route('admin.vehicles.index', ['view' => 'grid']) }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline">
                Xem tất cả phân khúc
            </a>
        </div>
        <div class="flex gap-2.5 overflow-x-auto pb-2 scrollbar-none">
            <a href="{{ route('admin.vehicles.index', ['view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs whitespace-nowrap shadow-sm hover:bg-blue-600 transition">
                Tất Cả Các Dòng Xe
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => 'Sedan', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                Sedan 4-5 Chỗ (Camry, Vios...)
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => 'SUV', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                SUV Gầm Cao (CX-5, Everest...)
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => '7 chỗ', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                7 Chỗ Gia Đình (Fortuner, Xpander...)
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => 'MPV', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                MPV Cao Cấp (KIA Carnival)
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => 'Xe điện', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                Xe Điện Thông Minh (VinFast VF8)
            </a>
            <a href="{{ route('admin.vehicles.index', ['type' => 'Khác', 'view' => 'grid']) }}" 
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs whitespace-nowrap shadow-2xs hover:border-blue-400 hover:text-blue-600 transition">
                Khác (Bán tải & Dòng khác)
            </a>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 7. FEATURED VEHICLES GRID (SHOWROOM ĐỘI XE CAO CẤP - NO ICONS)            --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-black text-blue-600 uppercase tracking-widest">Showroom Đội Xe Cao Cấp</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Xe Nổi Bật Trong Showroom</h2>
                <p class="text-sm text-slate-500 mt-1">Giao diện thẻ xe chuẩn showroom cao cấp với thông số kỹ thuật rõ ràng và trạng thái xe</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.vehicles.create') }}" 
                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 transition">
                    Thêm xe mới
                </a>
                <a href="{{ route('admin.vehicles.index', ['view' => 'grid']) }}" 
                   class="inline-flex items-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition">
                    Xem toàn bộ {{ $totalVehicles }} xe
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($featuredVehicles as $vehicle)
                @php
                    $isVehicleBooked = $vehicle->isBookedForDates();
                @endphp
                <div class="group rounded-3xl bg-white overflow-hidden shadow-xs hover:shadow-2xl border border-slate-200/80 hover:border-blue-400 transition-all duration-300 flex flex-col justify-between transform hover:-translate-y-1.5">
                    <div>
                        {{-- Vehicle Photo with Showroom Staging --}}
                        <div class="h-60 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                            <img src="{{ $vehicle->image_url }}" 
                                 alt="{{ $vehicle->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            
                            {{-- Top-left Type Badge --}}
                            <div class="absolute top-3.5 left-3.5">
                                <span class="px-3 py-1 rounded-full text-[11px] font-black tracking-wide uppercase bg-slate-900/90 text-white backdrop-blur-md shadow-sm">
                                    {{ $vehicle->type }}
                                </span>
                            </div>

                            {{-- Top-right Status Badge --}}
                            <div class="absolute top-3.5 right-3.5">
                                @if($vehicle->status === 'available')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md {{ $isVehicleBooked ? 'bg-amber-500 text-white' : 'bg-emerald-500 text-white' }}">
                                        {{ $isVehicleBooked ? 'Đã có người đặt' : 'Có sẵn' }}
                                    </span>
                                @elseif($vehicle->status === 'rented')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md bg-blue-500 text-white">
                                        Đang cho thuê
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md bg-slate-500 text-white">
                                        Đang bảo trì
                                    </span>
                                @endif
                            </div>

                            {{-- Bottom Rating Badge (Clean Typography - No Star Icon) --}}
                            <div class="absolute bottom-3 left-3.5 bg-white/95 backdrop-blur-md px-3 py-1 rounded-xl text-xs font-bold text-slate-800 shadow-sm flex items-center space-x-1.5">
                                <span class="text-blue-600 font-mono-num font-extrabold">{{ $vehicle->rating }}</span>
                                <span class="text-slate-400">/ 5.0</span>
                                <span class="text-[10px] text-slate-500 font-normal">({{ $vehicle->review_count }} chuyến)</span>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6">
                            <h3 class="text-lg font-black text-slate-900 group-hover:text-blue-600 transition line-clamp-1">
                                {{ $vehicle->name }}
                            </h3>
                            
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                <span>Mã:</span>
                                <strong class="font-mono-num text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200/70">{{ $vehicle->vehicle_code }}</strong>
                                <span>•</span>
                                <span>Biển số:</span>
                                <strong class="font-mono-num text-slate-800 bg-slate-100 px-2 py-0.5 rounded border border-slate-200/60">{{ $vehicle->license_plate }}</strong>
                            </div>

                            {{-- Specs 3 Column Grid (Clean Minimalist Text - No Icons) --}}
                            <div class="mt-4 grid grid-cols-3 gap-2 py-3 border-y border-slate-100 text-center text-xs text-slate-600">
                                <div class="flex flex-col items-center">
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase">Số chỗ</span>
                                    <span class="font-bold text-slate-800 text-xs mt-0.5">{{ $vehicle->seats ?? 5 }} chỗ</span>
                                </div>
                                <div class="flex flex-col items-center border-x border-slate-100">
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase">Hộp số</span>
                                    <span class="font-bold text-slate-800 text-xs truncate max-w-full mt-0.5">{{ $vehicle->transmission ?? 'Tự động' }}</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase">Nhiên liệu</span>
                                    <span class="font-bold text-slate-800 text-xs mt-0.5">{{ $vehicle->fuel ?? 'Xăng' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="p-6 pt-0 flex items-center justify-between border-t border-slate-100 mt-2">
                        <div>
                            <span class="text-[10px] text-slate-400 block font-semibold uppercase tracking-wider">Đơn giá ngày</span>
                            <div class="text-xl font-black text-blue-600 font-mono-num">
                                {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                            </div>
                        </div>

                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" 
                               class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                                Sửa
                            </a>
                            <a href="{{ route('admin.vehicles.show', $vehicle) }}" 
                               class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 transition transform hover:scale-105">
                                Chi tiết xe
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 8. RECENT BOOKINGS TABLE (ĐƠN THUÊ MỚI NHẤT TOÀN HỆ THỐNG - NO ICONS)     --}}
    {{-- ========================================================================= --}}
    @if($recentRentals->count() > 0)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 pb-4 border-b border-slate-100 gap-2">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-blue-600">Đơn Thuê Mới Nhất</span>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight mt-0.5">Lịch Trình Thuê Xe Cần Xử Lý</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Theo dõi lịch trình các đơn khách hàng vừa đặt để duyệt và bàn giao xe đúng giờ</p>
                    </div>
                    <a href="{{ route('admin.rental-contracts.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline">
                        Xem tất cả đơn thuê
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5 rounded-l-xl">Mã đơn</th>
                                <th class="px-4 py-3.5">Khách hàng</th>
                                <th class="px-4 py-3.5">Xe</th>
                                <th class="px-4 py-3.5">Thời gian thuê</th>
                                <th class="px-4 py-3.5">Tổng tiền</th>
                                <th class="px-4 py-3.5">Trạng thái</th>
                                <th class="px-4 py-3.5 rounded-r-xl text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentRentals as $rental)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 px-4 font-mono-num font-black text-slate-900 text-xs">
                                        #{{ $rental->id }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900 text-xs sm:text-sm">{{ $rental->user->name ?? 'Khách vãng lai' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono-num">{{ $rental->user->phone ?? $rental->user->email ?? 'Chưa có SĐT' }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ $rental->vehicle->image_url }}" alt="{{ $rental->vehicle->name }}" class="w-12 h-9 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                                            <div>
                                                <div class="font-bold text-slate-900 text-xs sm:text-sm">{{ $rental->vehicle->name }}</div>
                                                <div class="text-[11px] text-slate-400 font-mono-num">{{ $rental->vehicle->license_plate }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-xs text-slate-600">
                                        <div class="font-semibold">{{ $rental->start_date->format('d/m/Y') }}</div>
                                        <div class="text-slate-400">đến {{ $rental->end_date->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="py-4 px-4 font-black text-blue-600 font-mono-num text-sm">
                                        {{ number_format($rental->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($rental->status === 'pending')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                Chờ xác nhận
                                            </span>
                                        @elseif($rental->status === 'confirmed')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                                Đang thuê
                                            </span>
                                        @elseif($rental->status === 'completed')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Hoàn thành
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                Đã hủy
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <a href="{{ route('admin.rental-contracts.show', $rental) }}" 
                                           class="px-3.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold rounded-xl text-xs transition border border-blue-200/60 shadow-2xs">
                                            Chi tiết hợp đồng
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- 9. WHY CHOOSE THUÊ XE SÀI GÒN (4 ADVANTAGES - EDITORIAL NUMERALS)         --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-black text-blue-600 uppercase tracking-widest">Tiêu chuẩn dịch vụ khác biệt</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Tại Sao Nên Chọn Thuê xe Sài Gòn?</h2>
            <p class="text-sm text-slate-500 mt-2">Giải pháp di chuyển an toàn, tiện lợi và tiết kiệm nhất cho bạn và gia đình trên mọi nẻo đường.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-blue-400 hover:shadow-xl transition duration-300 group">
                <div class="text-3xl font-black text-blue-600 font-mono-num mb-4">
                    01
                </div>
                <h3 class="font-extrabold text-base text-slate-900">Thủ tục 5 phút số hóa</h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    Chỉ cần CCCD gắn chip và Giấy phép lái xe bản gốc. Xác thực nhanh gọn, không giữ hộ khẩu hay tiền thế chấp rườm rà.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-emerald-400 hover:shadow-xl transition duration-300 group">
                <div class="text-3xl font-black text-emerald-600 font-mono-num mb-4">
                    02
                </div>
                <h3 class="font-extrabold text-base text-slate-900">Khử khuẩn & Sạch 100%</h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    Mọi xe đều được rửa dọn sạch sẽ, xịt nano khử khuẩn thơm tho và kiểm tra an toàn kỹ thuật 30 hạng mục trước khi giao.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-sky-400 hover:shadow-xl transition duration-300 group">
                <div class="text-3xl font-black text-sky-600 font-mono-num mb-4">
                    03
                </div>
                <h3 class="font-extrabold text-base text-slate-900">Giao nhận tận nơi hỏa tốc</h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    Giao nhận xe tận nhà tại 24 quận, huyện TP.HCM và sảnh đón sân bay Tân Sơn Nhất theo yêu cầu trong 30-45 phút.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-xs border border-slate-200/80 hover:border-amber-400 hover:shadow-xl transition duration-300 group">
                <div class="text-3xl font-black text-amber-600 font-mono-num mb-4">
                    04
                </div>
                <h3 class="font-extrabold text-base text-slate-900">Thanh toán VietQR an toàn</h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    Chuyển khoản VietQR tự động, chính xác và tiện lợi. Báo giá trọn gói niêm yết, hoàn cọc 100% minh bạch ngay khi trả xe.
                </p>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 10. CUSTOMER REVIEWS & TESTIMONIALS (NO ICONS)                            --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white p-8 sm:p-12 border border-slate-200/80 shadow-xs">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-black text-blue-600 uppercase tracking-widest">Đánh giá từ khách hàng</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 tracking-tight">Trải Nghiệm Thực Tế Cùng Dịch Vụ Thuê Xe</h2>
                <p class="text-sm text-slate-500 mt-1">Hơn 10.000+ lượt khách hàng đã tin tưởng lựa chọn dịch vụ thuê xe của chúng tôi</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Review 1 --}}
                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="inline-block px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-[11px] font-black tracking-wider uppercase">
                            5.0 / 5.0 ĐÁNH GIÁ
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Xe Toyota Camry đời mới chạy rất êm, giao xe đúng 7h sáng ngay sảnh chung cư Quận 1. Bạn nhân viên hướng dẫn tận tình, hợp đồng số hóa không rườm rà. Chắc chắn sẽ tiếp tục ủng hộ!"
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 flex items-center space-x-3">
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
                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="inline-block px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-[11px] font-black tracking-wider uppercase">
                            5.0 / 5.0 ĐÁNH GIÁ
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Gia đình mình thuê chiếc Kia Carnival đi du lịch Vũng Tàu cuối tuần. Xe rộng rãi, thơm tho sạch sẽ, điều hòa mát rượi. Thanh toán qua mã VietQR tiện lợi vô cùng."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs">
                            YN
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Chị Hoàng Yến Nhi</strong>
                            <span class="text-[11px] text-slate-400">Gia đình • Thuê xe tại Tân Bình</span>
                        </div>
                    </div>
                </div>

                {{-- Review 3 --}}
                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="inline-block px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-[11px] font-black tracking-wider uppercase">
                            5.0 / 5.0 ĐÁNH GIÁ
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "Dịch vụ cực kỳ chuyên nghiệp. Anh Khoa hỗ trợ check thông tin GPLX và bàn giao xe rất chu đáo. Giá niêm yết trọn gói rõ ràng, không phát sinh bất kỳ khoản phí nào."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 flex items-center space-x-3">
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
    </div>

    {{-- ========================================================================= --}}
    {{-- 11. REPRESENTATIVE & 24/7 SUPPORT BANNER (NO ICONS)                       --}}
    {{-- ========================================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-slate-950 p-8 sm:p-12 text-white shadow-2xl border border-slate-800 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 relative z-10">
                <div class="flex flex-col sm:flex-row items-center sm:items-start lg:items-center gap-6">
                    <div class="relative shrink-0">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-tr from-blue-500 to-cyan-400 p-0.5 shadow-xl shadow-blue-500/20 overflow-hidden">
                            <img src="{{ asset('images/anh_khoa.png') }}" 
                                 alt="Lê Nguyễn Anh Khoa" 
                                 class="w-full h-full object-cover rounded-2xl">
                        </div>
                        <span class="absolute -bottom-1 -right-1 bg-emerald-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full border-2 border-slate-950 shadow">
                            Online
                        </span>
                    </div>
                    <div class="space-y-3 text-center sm:text-left">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-sky-300 border border-blue-400/30">
                            Đại diện quản lý dịch vụ Thuê xe TP.HCM
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                            Bạn Cần Tư Vấn Chọn Xe Hoặc Hỗ Trợ 24/7?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                            Phụ trách điều phối & chăm sóc khách hàng: <strong class="text-white font-bold">Lê Nguyễn Anh Khoa</strong> • Hotline trực tiếp: <a href="tel:0981632437" class="text-sky-300 font-bold hover:underline font-mono-num">0981632437</a> • Địa chỉ: Công viên phần mềm Quang Trung, Tòa nhà JPVE, Đ. Số 2, Trung Mỹ Tây, TP. Hồ Chí Minh.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 flex-shrink-0">
                    <a href="{{ route('services') }}" 
                       class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs shadow-lg shadow-blue-600/30 transition transform hover:scale-105 cursor-pointer">
                        Xem Trang Dịch Vụ & Giới Thiệu
                    </a>
                    <a href="tel:0981632437" 
                       class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs border border-white/20 transition cursor-pointer font-mono-num">
                        Hotline: 0981632437
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Counter Animation Script for 4 Key Stat Metrics --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.stat-counter');
    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-target'), 10);
                if (target) {
                    let start = 0;
                    const duration = 1200;
                    const startTime = performance.now();
                    const step = (currentTime) => {
                        const progress = Math.min((currentTime - startTime) / duration, 1);
                        const current = Math.floor(progress * target);
                        el.textContent = current.toLocaleString('vi-VN') + '+';
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        } else {
                            el.textContent = target.toLocaleString('vi-VN') + '+';
                        }
                    };
                    requestAnimationFrame(step);
                }
                obs.unobserve(el);
            }
        });
    }, { threshold: 0.3 });

    counters.forEach(counter => observer.observe(counter));
});
</script>
@endsection
