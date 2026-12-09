@extends('layouts.app')

@section('title', 'Tìm & Thuê xe - Danh sách xe có sẵn')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb / Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('customer.dashboard') }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
                <span>← Quay lại Trang chủ</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                Tìm & Thuê Xe Trực Tuyến
            </h1>
            <p class="text-sm text-slate-500">
                Tìm kiếm phương tiện phù hợp theo thời gian, loại xe và mức giá mong muốn
            </p>
        </div>

        <div class="flex items-center space-x-2 text-xs text-slate-500 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-2xs">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span>Tổng cộng <strong>{{ $vehicles->total() }}</strong> xe khả dụng</span>
        </div>
    </div>

    {{-- Quick Type Pills --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-none">
        <a href="{{ route('customer.vehicles.search', array_merge(request()->except('type', 'page'), [])) }}"
           class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ empty(request('type')) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:border-blue-300' }}">
            Tất cả ({{ \App\Models\Vehicle::count() }})
        </a>
        @foreach($availableTypes as $t)
            <a href="{{ route('customer.vehicles.search', array_merge(request()->except('page'), ['type' => $t])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ request('type') === $t ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:border-blue-300' }}">
                {{ $t }}
            </a>
        @endforeach
    </div>

    {{-- Filter Card --}}
    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80 mb-8">
        <form action="{{ route('customer.vehicles.search') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Keyword --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Từ khóa tìm kiếm
                    </label>
                    <input type="text" 
                           name="keyword" 
                           value="{{ request('keyword', $keyword ?? '') }}"
                           placeholder="Tên xe, hãng xe, biển số..."
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                </div>

                {{-- Vehicle Type --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Loại xe
                    </label>
                    <select name="type" 
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                        <option value="">-- Tất cả loại xe --</option>
                        @foreach($availableTypes as $t)
                            <option value="{{ $t }}" @selected(request('type', $type ?? '') === $t)>
                                {{ $t }}
                            </option>
                        @endforeach
                        <option value="Khác" @selected(request('type', $type ?? '') === 'Khác')>Khác</option>
                    </select>
                </div>

                {{-- Start Date --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Ngày nhận xe
                    </label>
                    <input type="date" 
                           name="start_date" 
                           min="{{ date('Y-m-d') }}"
                           value="{{ request('start_date', $startDate ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                </div>

                {{-- End Date --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Ngày trả xe
                    </label>
                    <input type="date" 
                           name="end_date" 
                           min="{{ date('Y-m-d') }}"
                           value="{{ request('end_date', $endDate ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white">
                </div>

            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between pt-4 border-t border-slate-100 gap-4">
                <div class="flex items-center space-x-2 w-full sm:w-auto">
                    <span class="text-xs font-semibold text-slate-500">Sắp xếp theo:</span>
                    <select name="sort" onchange="this.form.submit()" 
                            class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 bg-white">
                        <option value="price_asc" @selected(request('sort', $sort ?? '') === 'price_asc')>Giá thuê: Thấp đến Cao</option>
                        <option value="price_desc" @selected(request('sort', $sort ?? '') === 'price_desc')>Giá thuê: Cao đến Thấp</option>
                        <option value="latest" @selected(request('sort', $sort ?? '') === 'latest')>Mới cập nhật</option>
                    </select>
                </div>

                <div class="flex space-x-3 w-full sm:w-auto">
                    @if(request()->hasAny(['keyword', 'type', 'start_date', 'end_date', 'sort']))
                        <a href="{{ route('customer.vehicles.search') }}" 
                           class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-bold transition text-center flex-1 sm:flex-none">
                            Đặt lại bộ lọc
                        </a>
                    @endif
                    <button type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition flex-1 sm:flex-none">
                        Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Results Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">
                Danh sách phương tiện
                <span class="text-sm font-normal text-slate-500">({{ $vehicles->total() }} xe)</span>
            </h2>
            @if($startDate && $endDate)
                <p class="text-xs text-emerald-700 font-semibold mt-1 flex items-center space-x-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Đang hiển thị xe trống từ <strong>{{ date('d/m/Y', strtotime($startDate)) }}</strong> đến <strong>{{ date('d/m/Y', strtotime($endDate)) }}</strong></span>
                </p>
            @endif
        </div>
    </div>

    {{-- Vehicles Grid --}}
    @if($vehicles->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
            @foreach($vehicles as $vehicle)
                @php
                    $isVehicleBooked = $vehicle->isBookedForDates($startDate, $endDate);
                @endphp
                <div class="group rounded-3xl bg-white overflow-hidden shadow-xs hover:shadow-xl border border-slate-200/80 hover:border-blue-300 transition duration-300 card-hover transform hover:-translate-y-1 flex flex-col justify-between">
                    <div>
                        {{-- High-res Vehicle Image --}}
                        <div class="h-52 bg-slate-100 relative overflow-hidden">
                            <img src="{{ $vehicle->image_url }}" 
                                 alt="{{ $vehicle->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            {{-- Top Type Badge --}}
                            <div class="absolute top-3.5 left-3.5">
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide uppercase bg-slate-900/80 text-white backdrop-blur-md shadow-sm">
                                    {{ $vehicle->type }}
                                </span>
                            </div>

                            {{-- Availability Badge --}}
                            <div class="absolute top-3.5 right-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md {{ $isVehicleBooked ? 'bg-rose-500 text-white' : 'bg-emerald-500 text-white' }}">
                                    {{ $isVehicleBooked ? 'Đã có người đặt' : 'Có sẵn' }}
                                </span>
                            </div>

                            {{-- Rating badge --}}
                            <div class="absolute bottom-3 left-3.5 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs font-bold text-slate-800 shadow-sm flex items-center space-x-1">
                                <svg class="w-3.5 h-3.5 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ $vehicle->rating }}</span>
                                <span class="text-[10px] text-slate-400 font-normal">({{ $vehicle->review_count }})</span>
                            </div>
                        </div>

                        {{-- Body Info --}}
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
                                    <span class="font-bold text-slate-800 text-[11px]">{{ $vehicle->seats ?? 5 }} chỗ</span>
                                </div>
                                <div class="flex flex-col items-center border-x border-slate-100">
                                    <span class="text-[10px] text-slate-400 font-medium uppercase">Hộp số</span>
                                    <span class="font-bold text-slate-800 text-[11px] truncate max-w-full">{{ $vehicle->transmission ?? 'Tự động' }}</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <span class="text-[10px] text-slate-400 font-medium uppercase">Nhiên liệu</span>
                                    <span class="font-bold text-slate-800 text-[11px]">{{ $vehicle->fuel ?? 'Xăng' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="p-6 pt-0 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block font-medium">Đơn giá</span>
                            <span class="text-xl font-extrabold text-blue-600">
                                {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                            </span>
                            <span class="text-xs text-slate-400 font-normal">/ngày</span>
                        </div>

                        <div class="flex items-center space-x-2">
                            @if($isVehicleBooked)
                                <a href="{{ route('customer.vehicles.show', ['vehicle' => $vehicle, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                                   class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold transition">
                                    Chi tiết
                                </a>
                                {{-- Nút Đã có người đặt bị vô hiệu hóa --}}
                                <button type="button" disabled 
                                        class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-400 font-bold text-xs cursor-not-allowed select-none shadow-none">
                                    Đã có người đặt
                                </button>
                            @else
                                <a href="{{ route('customer.vehicles.show', [
                                        'vehicle' => $vehicle,
                                        'start_date' => $startDate,
                                        'end_date' => $endDate
                                    ]) }}"
                                   class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/25 transition">
                                    Chi tiết & Đặt xe →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($vehicles->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $vehicles->links() }}
            </div>
        @endif
    @else
        <div class="rounded-3xl bg-white p-12 text-center shadow-xs border border-slate-200/80">
            <div class="w-16 h-16 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Không tìm thấy xe phù hợp</h3>
            <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">
                Rất tiếc, hiện tại không có phương tiện nào đáp ứng đủ tiêu chí tìm kiếm của bạn. Hãy thử chọn khoảng ngày khác hoặc xóa bớt bộ lọc.
            </p>
            <div class="mt-6">
                <a href="{{ route('customer.vehicles.search') }}" 
                   class="inline-block px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition">
                    Xóa tất cả bộ lọc
                </a>
            </div>
        </div>
    @endif

</div>
@endsection