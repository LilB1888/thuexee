@extends('layouts.app')

@section('title', 'Chi tiết xe: ' . $vehicle->name)

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header & Breadcrumbs --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.vehicles.index') }}" 
               class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
                <span>← Quay lại danh sách xe</span>
            </a>
            <div class="flex flex-wrap items-center gap-3 mt-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Chi tiết phương tiện #{{ $vehicle->id }}
                </h1>
                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-900 text-white font-mono text-xs sm:text-sm font-black tracking-wide shadow-xs">
                    Mã số: {{ $vehicle->vehicle_code }}
                </span>
            </div>
            <p class="text-sm text-slate-500">
                Xem toàn cảnh ngoại thất đa góc chụp, thông số kỹ thuật và lịch sử thuê của xe
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('customer.vehicles.show', $vehicle) }}" target="_blank"
               class="inline-flex items-center space-x-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 font-bold text-xs text-slate-700 shadow-2xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Xem như khách</span>
            </a>

            <a href="{{ route('admin.vehicles.edit', $vehicle) }}#image-management"
               class="inline-flex items-center space-x-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 px-4 py-2 font-bold text-xs transition">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span>Chỉnh sửa ảnh xe</span>
            </a>

            <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
               class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 font-bold text-xs text-white shadow-sm transition">
                <span>Chỉnh sửa xe</span>
            </a>

            <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" 
                  method="POST" 
                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa xe {{ $vehicle->name }}?');" 
                  class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-4 py-2 font-bold text-xs transition">
                    Xóa
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Cột trái: Hình ảnh đa góc chụp & Thông số kỹ thuật (8 cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Card Hình ảnh đa góc chụp (Showroom View) --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="h-64 sm:h-96 rounded-2xl bg-slate-50 relative overflow-hidden group border border-slate-100 flex items-center justify-center">
                    <img id="mainVehicleImage"
                         src="{{ $vehicle->image_url }}" 
                         alt="{{ $vehicle->name }}" 
                         class="w-full h-full object-contain sm:object-cover transition-all duration-300">

                    {{-- Badges on Image --}}
                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                        <span class="bg-slate-900/80 backdrop-blur-md px-3.5 py-1.5 rounded-xl text-xs font-extrabold text-white shadow-md uppercase">
                            {{ $vehicle->type }}
                        </span>
                        <span class="bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-xl text-xs font-bold text-slate-800 shadow-md flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>{{ $vehicle->rating }}</span>
                            <span class="text-slate-400 font-normal">({{ $vehicle->review_count }} chuyến)</span>
                        </span>
                    </div>

                    <div class="absolute top-4 right-4">
                        @if($vehicle->status === 'available')
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-md bg-emerald-500">
                                Có sẵn
                            </span>
                        @elseif($vehicle->status === 'rented')
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-md bg-amber-500">
                                Đang cho thuê
                            </span>
                        @else
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-md bg-rose-500">
                                Đang bảo trì
                            </span>
                        @endif
                    </div>

                    {{-- Active Angle Label Badge --}}
                    @if(count($vehicle->gallery_images) > 1)
                        <div class="absolute bottom-4 right-4">
                            <span id="activeAngleBadge" class="bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl border border-white/20 shadow">
                                <span id="activeAngleText">{{ $vehicle->gallery_images[0]['title'] }}</span>
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Hàng thumbnails chọn góc chụp --}}
                @if(count($vehicle->gallery_images) > 1)
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                Hình ảnh thực tế (Bấm để xem các góc chụp):
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">
                                {{ count($vehicle->gallery_images) }} góc chụp
                            </span>
                        </div>

                        <div class="grid grid-cols-4 gap-3">
                            @foreach($vehicle->gallery_images as $index => $img)
                                <button type="button" 
                                        onclick="changeMainImage('{{ $img['url'] }}', '{{ $img['title'] }}', this)"
                                        class="angle-thumb-btn group relative rounded-xl overflow-hidden border-2 transition duration-200 text-left bg-slate-50 focus:outline-none {{ $index === 0 ? 'border-blue-600 ring-2 ring-blue-500/30' : 'border-slate-200 hover:border-blue-400' }}">
                                    <div class="h-16 sm:h-20 bg-slate-100 overflow-hidden">
                                        <img src="{{ $img['url'] }}" alt="{{ $img['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                    </div>
                                    <div class="p-1.5 bg-white text-center">
                                        <span class="block text-[10px] font-bold text-slate-700 truncate">
                                            {{ $img['title'] }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Thông số kỹ thuật & Chi tiết xe --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">{{ $vehicle->name }}</h2>
                        <div class="flex items-center space-x-2 mt-1 text-xs text-slate-500">
                            <span>Biển kiểm soát:</span>
                            <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $vehicle->license_plate }}</span>
                            <span>•</span>
                            <span>Phân khúc: <strong class="text-slate-700">{{ $vehicle->type }}</strong></span>
                        </div>
                    </div>
                </div>

                {{-- 3 Specs Pills --}}
                <div class="grid grid-cols-3 gap-3 mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Số chỗ ngồi</span>
                        <strong class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5 block">{{ $vehicle->seats ?? 5 }} chỗ</strong>
                    </div>
                    <div class="border-x border-slate-200/80">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Hộp số</span>
                        <strong class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5 block truncate">{{ $vehicle->transmission ?? 'Tự động' }}</strong>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Nhiên liệu</span>
                        <strong class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5 block">{{ $vehicle->fuel ?? 'Xăng' }}</strong>
                    </div>
                </div>

                {{-- Tiện nghi & Trang bị --}}
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Trang bị tiện nghi trên xe</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs text-slate-700">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Camera lùi / 360</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Màn hình Apple CarPlay</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Cảm biến áp suất lốp</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Phanh ABS / Cân bằng ESC</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Điều hòa tự động</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span class="font-medium">Định vị GPS 24/7</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lịch sử hợp đồng thuê xe --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">
                        Lịch sử thuê xe gần đây
                    </h3>
                    <span class="text-xs text-slate-400">
                        {{ $vehicle->rentalContracts()->count() }} lượt thuê
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 font-bold uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Mã HĐ</th>
                                <th class="px-4 py-3">Khách hàng</th>
                                <th class="px-4 py-3">Thời gian thuê</th>
                                <th class="px-4 py-3">Tổng tiền</th>
                                <th class="px-4 py-3">Trạng thái</th>
                                <th class="px-4 py-3 text-right">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($vehicle->rentalContracts()->with('user')->latest()->take(6)->get() as $contract)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-4 py-3 font-mono font-bold text-blue-600">
                                        #{{ $contract->id }}
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        {{ $contract->user->name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $contract->start_date->format('d/m/Y') }} → {{ $contract->end_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3 font-bold text-slate-900">
                                        {{ number_format($contract->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($contract->status === 'confirmed')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Đã duyệt</span>
                                        @elseif($contract->status === 'completed')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hoàn thành</span>
                                        @elseif($contract->status === 'pending')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Chờ duyệt</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Đã hủy</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('admin.rental-contracts.show', $contract) }}" 
                                           class="text-blue-600 hover:underline font-bold">
                                            Xem →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                        Chưa có lượt thuê nào cho xe này.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Cột phải: Bảng giá, Thống kê doanh thu & Trạng thái (4 cols) --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Card Bảng giá thuê --}}
            <div class="rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Bảng giá niêm yết</span>
                <div class="mt-2 flex items-baseline space-x-2">
                    <span class="text-3xl font-black text-blue-600">
                        {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                    </span>
                    <span class="text-xs text-slate-400">/ 24 giờ</span>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 space-y-2.5 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Giá thuê 3 ngày:</span>
                        <strong class="text-slate-900">{{ number_format($vehicle->price_per_day * 3, 0, ',', '.') }} ₫</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Giá thuê 7 ngày (Tuần):</span>
                        <strong class="text-slate-900">{{ number_format($vehicle->price_per_day * 7, 0, ',', '.') }} ₫</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Tiền thế chân / cọc:</span>
                        <strong class="text-slate-900">Xe máy & cavet hoặc 15.000.000 ₫</strong>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}" 
                       class="w-full block text-center py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                        Chỉnh sửa thông tin & Giá xe
                    </a>
                    <a href="{{ route('customer.vehicles.show', $vehicle) }}" target="_blank"
                       class="w-full block text-center py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-xs transition">
                        Mở trang đặt xe khách hàng ↗
                    </a>
                </div>
            </div>

            {{-- Card Thống kê hiệu suất xe --}}
            <div class="rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80">
                <h3 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                    Thống kê vận hành
                </h3>

                @php
                    $completedRentals = $vehicle->rentalContracts()->whereIn('status', ['confirmed', 'completed'])->get();
                    $revenueFromVehicle = $completedRentals->sum('total_amount');
                @endphp

                <div class="space-y-4">
                    <div class="p-3.5 rounded-2xl bg-blue-50/60 border border-blue-100">
                        <span class="text-xs text-blue-700 font-semibold block">Doanh thu tích lũy</span>
                        <span class="text-2xl font-black text-blue-900 mt-0.5 block">
                            {{ number_format($revenueFromVehicle, 0, ',', '.') }} ₫
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Tổng chuyến</span>
                            <strong class="text-lg font-black text-slate-900 block mt-0.5">{{ $vehicle->rentalContracts()->count() }}</strong>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Đang phục vụ</span>
                            <strong class="text-lg font-black text-emerald-600 block mt-0.5">
                                {{ $vehicle->rentalContracts()->where('status', 'confirmed')->count() }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Thông tin hotline phụ trách xe --}}
            <div class="rounded-3xl bg-slate-900 text-white p-6 shadow-lg shadow-slate-900/20">
                <div class="flex items-center space-x-3 mb-4">
                    <img src="{{ asset('images/anh_khoa.png') }}" alt="Lê Nguyễn Anh Khoa" class="w-12 h-12 rounded-full object-cover border-2 border-blue-400">
                    <div>
                        <div class="font-bold text-sm text-white">Lê Nguyễn Anh Khoa</div>
                        <div class="text-[11px] text-blue-300">Quản lý giao nhận xe</div>
                    </div>
                </div>
                <div class="text-xs text-slate-300 space-y-1.5 border-t border-slate-800 pt-3">
                    <p>Hotline 24/7: <a href="tel:0981632437" class="font-mono font-bold text-white hover:text-blue-400">0981632437</a></p>
                    <p class="text-[11px] text-slate-400">Công viên phần mềm Quang Trung, Tòa nhà JPVE, Đ. Số 2, Trung Mỹ Tây, Q.12, TP.HCM</p>
                </div>
            </div>

        </div>

    </div>

</div>

{{-- Script chuyển đổi góc nhìn ảnh --}}
<script>
    function changeMainImage(url, title, element) {
        const mainImg = document.getElementById('mainVehicleImage');
        const badge = document.getElementById('activeAngleText');
        
        mainImg.style.opacity = '0.3';
        setTimeout(() => {
            mainImg.src = url;
            mainImg.style.opacity = '1';
        }, 150);

        if (badge) {
            badge.innerText = title;
        }

        // Cập nhật viền active của thumbnail
        document.querySelectorAll('.angle-thumb-btn').forEach(btn => {
            btn.classList.remove('border-blue-600', 'ring-2', 'ring-blue-500/30');
            btn.classList.add('border-slate-200');
        });
        element.classList.remove('border-slate-200');
        element.classList.add('border-blue-600', 'ring-2', 'ring-blue-500/30');
    }
</script>
@endsection