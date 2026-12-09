@extends('layouts.app')

@section('title', 'Admin Dashboard - Tổng quan hệ thống')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Dashboard Quản Trị Hệ Thống
            </h1>
            <p class="mt-1 text-slate-500">
                Tổng quan hoạt động, số liệu xe và hợp đồng thuê xe toàn hệ thống
            </p>
        </div>

        <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
            <a href="{{ route('admin.vehicles.create') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-sm transition">
                <span>Thêm xe mới</span>
            </a>
            <a href="{{ route('admin.rental-contracts.index') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-sm rounded-xl shadow-sm transition">
                <span>Danh sách hợp đồng</span>
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-sm rounded-xl shadow-sm transition">
                <span>Quản lý người dùng</span>
            </a>
        </div>
    </div>

    {{-- 6 Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

        {{-- Tổng xe --}}
        <a href="{{ route('admin.vehicles.index') }}" class="group block rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-blue-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500 group-hover:text-blue-600 transition">Tổng số xe</span>
                <span class="px-2.5 py-1 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold uppercase">Xe</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-blue-600">
                    {{ $totalVehicles }}
                </p>
                <span class="text-xs text-slate-400">Xem tất cả →</span>
            </div>
            <div class="mt-3 flex items-center space-x-2 text-xs text-slate-500">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ $availableVehicles }} có sẵn</span>
                <span>•</span>
                <span>{{ $maintenanceVehicles }} bảo trì</span>
            </div>
        </a>

        {{-- Xe đang thuê --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500">Xe đang thuê</span>
                <span class="px-2.5 py-1 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold uppercase">Đang thuê</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-amber-600">
                    {{ $rentedVehicles }}
                </p>
                <span class="text-xs text-slate-400">Đang hoạt động</span>
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Tỷ lệ thuê: {{ $totalVehicles > 0 ? round(($rentedVehicles / $totalVehicles) * 100, 1) : 0 }}%
            </div>
        </div>

        {{-- Khách hàng / Người dùng --}}
        <a href="{{ route('admin.users.index') }}" class="group block rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-emerald-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500 group-hover:text-emerald-600 transition">Người dùng hệ thống</span>
                <span class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">User</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-emerald-600">
                    {{ $totalCustomers }}
                </p>
                <span class="text-xs text-slate-400">Quản lý & sửa thông tin →</span>
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Tài khoản khách hàng, CCCD, GPLX & phân quyền
            </div>
        </a>

        {{-- Đơn đặt xe chờ duyệt --}}
        <a href="{{ route('admin.rental-contracts.index') }}" class="group block rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-purple-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500 group-hover:text-purple-600 transition">Đơn chờ duyệt</span>
                <span class="px-2.5 py-1 rounded-xl bg-purple-50 text-purple-700 text-xs font-bold uppercase">Chờ</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-purple-600">
                    {{ $pendingBookings }}
                </p>
                @if($pendingBookings > 0)
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-700">Cần xử lý</span>
                @else
                    <span class="text-xs text-slate-400">Không có đơn mới</span>
                @endif
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Đang chờ Quản trị viên xác nhận
            </div>
        </a>

        {{-- Tổng hợp đồng --}}
        <a href="{{ route('admin.rental-contracts.index') }}" class="group block rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-indigo-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500 group-hover:text-indigo-600 transition">Tổng hợp đồng</span>
                <span class="px-2.5 py-1 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold uppercase">Hợp đồng</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-indigo-600">
                    {{ $totalContracts }}
                </p>
                <span class="text-xs text-slate-400">Xem tất cả →</span>
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Toàn bộ đơn thuê đã khởi tạo
            </div>
        </a>

        {{-- Doanh thu --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-500">Tổng doanh thu</span>
                <span class="px-2.5 py-1 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold uppercase">Doanh thu</span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-rose-600">
                    {{ number_format($totalRevenue, 0, ',', '.') }} ₫
                </p>
                <span class="text-xs text-slate-400">Thực thu</span>
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Từ các hợp đồng đã xác nhận/hoàn thành
            </div>
        </div>

    </div>

    {{-- Main Sections: Recent Contracts & Vehicles Quick List --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Recent Contracts --}}
        <div class="lg:col-span-2 rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Đơn thuê xe mới nhất
                    </h2>
                    <p class="text-sm text-slate-500">Các yêu cầu đặt xe vừa được tạo gần đây</p>
                </div>
                <a href="{{ route('admin.rental-contracts.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Xem tất cả →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 rounded-l-lg">Khách hàng</th>
                            <th class="px-4 py-3">Xe</th>
                            <th class="px-4 py-3">Thời gian</th>
                            <th class="px-4 py-3">Tổng tiền</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3 rounded-r-lg text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentContracts as $contract)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $contract->user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $contract->user->email }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-slate-800">{{ $contract->vehicle->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $contract->vehicle->license_plate }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    <div>{{ $contract->start_date->format('d/m/Y') }}</div>
                                    <div class="text-slate-400">đến {{ $contract->end_date->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-slate-900">
                                    {{ number_format($contract->total_amount, 0, ',', '.') }} ₫
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($contract->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Chờ duyệt
                                        </span>
                                    @elseif($contract->status === 'confirmed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            Đã duyệt
                                        </span>
                                    @elseif($contract->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Hoàn thành
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            Đã hủy
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('admin.rental-contracts.show', $contract) }}" 
                                       class="inline-block px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                    Chưa có đơn thuê xe nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Vehicles Quick Overview --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Đội xe hệ thống
                    </h2>
                    <p class="text-sm text-slate-500">{{ $totalVehicles }} xe hiện có</p>
                </div>
                <a href="{{ route('admin.vehicles.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Tất cả →
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentVehicles as $vehicle)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/70 transition">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-12 h-10 object-cover rounded-lg border border-slate-200 flex-shrink-0 shadow-xs">
                            <div>
                                <div class="font-semibold text-sm text-slate-800">{{ $vehicle->name }}</div>
                                <div class="text-xs text-slate-500">{{ $vehicle->type }} • <span class="font-mono text-slate-700">{{ $vehicle->license_plate }}</span></div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-blue-600">{{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫</div>
                            @if($vehicle->status === 'available')
                                <span class="text-[10px] font-semibold text-emerald-600">Có sẵn</span>
                            @elseif($vehicle->status === 'rented')
                                <span class="text-[10px] font-semibold text-amber-600">Đang thuê</span>
                            @else
                                <span class="text-[10px] font-semibold text-rose-600">Bảo trì</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-4 text-sm">Chưa có xe trong hệ thống.</p>
                @endforelse
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.vehicles.create') }}" 
                   class="w-full block text-center py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition">
                    + Thêm phương tiện mới
                </a>
            </div>
        </div>

    </div>

</div>
@endsection