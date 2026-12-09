@extends('layouts.app')

@section('title', 'Quản lý đội xe cho thuê')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header & View Mode Switcher --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Quản lý đội xe
                </h1>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    {{ $vehicles->total() }} xe
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Giao diện hiển thị đội xe theo phong cách Showroom trực quan hoặc Bảng danh sách quản trị
            </p>
        </div>

        <div class="flex items-center space-x-3">
            {{-- Toggle Grid / Table View --}}
            <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 text-xs font-bold">
                <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" 
                   class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 rounded-lg transition {{ $view === 'grid' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    <span>Lưới thẻ xe</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" 
                   class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 rounded-lg transition {{ $view === 'table' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/></svg>
                    <span>Bảng chi tiết</span>
                </a>
            </div>

            <a href="{{ route('admin.vehicles.create', ['mode' => 'json']) }}"
               class="inline-flex items-center justify-center space-x-1.5 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 px-3.5 py-2.5 font-bold text-xs text-blue-700 transition shadow-2xs">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Nhập file JSON</span>
            </a>
            <a href="{{ route('admin.vehicles.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 font-bold text-sm text-white shadow-sm transition">
                <span>+ Thêm xe mới</span>
            </a>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="rounded-2xl bg-white p-5 shadow-xs border border-slate-200/80 mb-8">
        <form action="{{ route('admin.vehicles.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <input type="hidden" name="view" value="{{ $view }}">

            <div class="sm:col-span-5">
                <input type="text" name="keyword" value="{{ request('keyword', $keyword ?? '') }}" 
                       placeholder="Tìm kiếm theo tên xe hoặc biển số..." 
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div class="sm:col-span-3">
                <select name="type" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    <option value="">-- Tất cả phân khúc --</option>
                    @foreach($availableTypes as $aType)
                        <option value="{{ $aType }}" @selected(request('type', $type ?? '') === $aType)>{{ $aType }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    <option value="">-- Trạng thái --</option>
                    <option value="available" @selected(request('status', $status ?? '') === 'available')>Có sẵn</option>
                    <option value="rented" @selected(request('status', $status ?? '') === 'rented')>Đang cho thuê</option>
                    <option value="maintenance" @selected(request('status', $status ?? '') === 'maintenance')>Bảo trì</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex space-x-2">
                <button type="submit" 
                        class="flex-1 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                    Lọc xe
                </button>
                @if(request()->hasAny(['keyword', 'type', 'status']))
                    <a href="{{ route('admin.vehicles.index', ['view' => $view]) }}" 
                       class="px-3 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-bold transition flex items-center justify-center"
                       title="Xóa bộ lọc">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- VIEW 1: LƯỚI THẺ XE (GRID VIEW - GIỐNG TRANG KHÁCH HÀNG) --}}
    @if($view === 'grid')
        @if($vehicles->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
                @foreach($vehicles as $vehicle)
                    <div class="group rounded-3xl bg-white overflow-hidden shadow-xs hover:shadow-xl border border-slate-200/80 hover:border-blue-300 transition-all duration-300 flex flex-col justify-between transform hover:-translate-y-1">
                        <div>
                            {{-- High-Res Vehicle Photo with Badges --}}
                            <div class="h-56 bg-slate-100 relative overflow-hidden">
                                <img src="{{ $vehicle->image_url }}" 
                                     alt="{{ $vehicle->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                
                                {{-- Top-left type badge --}}
                                <div class="absolute top-3.5 left-3.5">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide uppercase bg-slate-900/80 text-white backdrop-blur-md shadow-sm">
                                        {{ $vehicle->type }}
                                    </span>
                                </div>

                                {{-- Top-right status badge --}}
                                <div class="absolute top-3.5 right-3.5">
                                    @if($vehicle->status === 'available')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md bg-emerald-500 text-white">
                                            Có sẵn
                                        </span>
                                    @elseif($vehicle->status === 'rented')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md bg-amber-500 text-white">
                                            Đang cho thuê
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold shadow-md bg-rose-500 text-white">
                                            Bảo trì
                                        </span>
                                    @endif
                                </div>

                                {{-- Bottom-left rating badge --}}
                                <div class="absolute bottom-3 left-3.5 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs font-bold text-slate-800 shadow-sm flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span>{{ $vehicle->rating }}</span>
                                    <span class="text-[10px] text-slate-400 font-normal">({{ $vehicle->review_count }} chuyến)</span>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-6">
                                <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-blue-600 transition truncate">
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
                        <div class="p-6 pt-0 flex flex-col gap-3 border-t border-slate-100 mt-2">
                            <div class="flex items-center justify-between pt-3">
                                <div>
                                    <span class="text-[11px] text-slate-400 block font-medium">Giá thuê 1 ngày</span>
                                    <div class="text-xl font-black text-blue-600">
                                        {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                                    </div>
                                </div>

                                {{-- Main Action Button --}}
                                <a href="{{ route('admin.vehicles.show', $vehicle) }}" 
                                   class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-xs shadow-md shadow-blue-500/25 transition transform hover:scale-105 inline-flex items-center space-x-1.5">
                                    <span>Xem chi tiết</span>
                                    <span>→</span>
                                </a>
                            </div>

                            {{-- Admin Quick Operations Bar --}}
                            <div class="flex items-center justify-between pt-2.5 border-t border-slate-100 text-xs">
                                <a href="{{ route('customer.vehicles.show', $vehicle) }}" 
                                   target="_blank" 
                                   class="text-slate-500 hover:text-blue-600 font-semibold inline-flex items-center space-x-1 transition"
                                   title="Xem giao diện khách hàng">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Xem như khách</span>
                                </a>

                                <div class="flex items-center space-x-1.5">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}#image-management" 
                                       class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition inline-flex items-center space-x-1"
                                       title="Chỉnh sửa hình ảnh xe">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                        <span>Ảnh</span>
                                    </a>

                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}" 
                                       class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold transition">
                                        Sửa
                                    </a>

                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa xe {{ $vehicle->name }}?');" 
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold transition">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl bg-white p-12 text-center border border-slate-200 shadow-xs mb-10">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Không tìm thấy phương tiện nào</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Vui lòng thử tìm kiếm với từ khóa khác hoặc xóa bộ lọc để hiển thị toàn bộ xe.</p>
                <a href="{{ route('admin.vehicles.index', ['view' => 'grid']) }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition">
                    Xóa tất cả bộ lọc
                </a>
            </div>
        @endif

    {{-- VIEW 2: BẢNG CHI TIẾT (TABLE VIEW) --}}
    @else
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-200/80 mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Tên xe & Ngoại thất</th>
                            <th class="px-6 py-4">Loại xe</th>
                            <th class="px-6 py-4">Biển số</th>
                            <th class="px-6 py-4">Thông số</th>
                            <th class="px-6 py-4">Giá thuê / ngày</th>
                            <th class="px-6 py-4">Tình trạng</th>
                            <th class="px-6 py-4 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-mono text-xs">
                                <span class="font-bold text-blue-700 bg-blue-50 border border-blue-200/80 px-2 py-0.5 rounded">{{ $vehicle->vehicle_code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-14 h-10 object-cover rounded-lg border border-slate-200 shadow-xs flex-shrink-0">
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $vehicle->name }}</div>
                                        <div class="text-xs text-slate-400">Đánh giá: {{ $vehicle->rating }} ★ ({{ $vehicle->review_count }} chuyến)</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-semibold text-xs text-slate-700">
                                    {{ $vehicle->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono font-semibold text-slate-800">
                                {{ $vehicle->license_plate }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                <div>{{ $vehicle->seats ?? 5 }} chỗ • {{ $vehicle->transmission ?? 'Tự động' }}</div>
                                <div class="text-slate-400 mt-0.5">Nhiên liệu: {{ $vehicle->fuel ?? 'Xăng' }}</div>
                            </td>
                            <td class="px-6 py-4 font-extrabold text-blue-600">
                                {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                            </td>
                            <td class="px-6 py-4">
                                @if($vehicle->status === 'available')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Có sẵn
                                    </span>
                                @elseif($vehicle->status === 'rented')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Đang cho thuê
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        Bảo trì
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.vehicles.show', $vehicle) }}"
                                       class="rounded-lg bg-slate-100 hover:bg-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 transition">
                                        Xem
                                    </a>
                                    <a href="{{ route('customer.vehicles.show', $vehicle) }}" target="_blank"
                                       class="rounded-lg bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 text-xs font-bold text-emerald-700 transition"
                                       title="Xem trang khách hàng">
                                        Khách
                                    </a>
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}#image-management"
                                       class="rounded-lg bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1.5 text-xs font-bold text-indigo-700 transition"
                                       title="Chỉnh sửa hình ảnh xe">
                                        Ảnh
                                    </a>
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                       class="rounded-lg bg-blue-50 hover:bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700 transition">
                                        Sửa
                                    </a>
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa xe này?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg bg-rose-50 hover:bg-rose-100 px-3 py-1.5 text-xs font-bold text-rose-700 transition">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                Chưa có dữ liệu xe nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Phân trang --}}
    @if($vehicles->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $vehicles->links() }}
        </div>
    @endif

</div>
@endsection