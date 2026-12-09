@extends('layouts.app')

@section('title', 'Lịch sử thuê xe - Đơn của tôi')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                Lịch Sử Thuê Xe
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Theo dõi tình trạng đơn đặt, quản lý hợp đồng thuê và xem lại các chuyến đi của bạn
            </p>
        </div>

        <a href="{{ route('customer.vehicles.search') }}" 
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
            Đặt thêm xe
        </a>
    </div>

    {{-- Filter by Status Tabs --}}
    <div class="flex space-x-2 border-b border-slate-200 pb-3 mb-6 overflow-x-auto">
        <a href="{{ route('customer.rentals') }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ empty(request('status')) ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Tất cả
        </a>
        <a href="{{ route('customer.rentals', ['status' => 'pending']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Chờ xác nhận
        </a>
        <a href="{{ route('customer.rentals', ['status' => 'confirmed']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ request('status') === 'confirmed' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Đã xác nhận / Đang thuê
        </a>
        <a href="{{ route('customer.rentals', ['status' => 'completed']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ request('status') === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Đã hoàn thành
        </a>
        <a href="{{ route('customer.rentals', ['status' => 'cancelled']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ request('status') === 'cancelled' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Đã hủy
        </a>
    </div>

    {{-- Contracts Table --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-200/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Mã đơn</th>
                        <th class="px-6 py-4">Xe thuê</th>
                        <th class="px-6 py-4">Lịch trình</th>
                        <th class="px-6 py-4">Tổng chi phí</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-700">
                                #{{ $rental->id }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $rental->vehicle->image_url }}" alt="{{ $rental->vehicle->name }}" class="w-14 h-11 object-cover rounded-lg border border-slate-200 flex-shrink-0 shadow-xs">
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $rental->vehicle->name }}</div>
                                        <div class="text-xs text-slate-500 flex items-center space-x-2 mt-0.5">
                                            <span>{{ $rental->vehicle->type }}</span>
                                            <span>•</span>
                                            <span class="font-mono font-semibold">{{ $rental->vehicle->license_plate }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-700">
                                <div>Nhận: <strong class="text-slate-900">{{ $rental->start_date->format('d/m/Y') }}</strong></div>
                                <div class="text-slate-500">Trả: <strong class="text-slate-900">{{ $rental->end_date->format('d/m/Y') }}</strong></div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-extrabold text-blue-600 text-base block">
                                    {{ number_format($rental->total_amount, 0, ',', '.') }} ₫
                                </span>
                                <div class="mt-1">
                                    @php
                                        $latestPayment = $rental->latestPayment;
                                        $payStatus = $latestPayment ? $latestPayment->status : 'pending';
                                        $payMethod = $latestPayment ? $latestPayment->payment_method : 'cash';
                                        $methodName = $payMethod === 'cash' ? 'Tiền mặt' : 'VietQR';
                                    @endphp
                                    @if($payStatus === 'paid')
                                        <span class="inline-flex items-center text-[11px] font-semibold text-emerald-700">
                                            ✓ Đã thanh toán ({{ $methodName }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-[11px] font-semibold text-amber-700">
                                            Chờ thanh toán ({{ $methodName }})
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($rental->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        Chờ xác nhận
                                    </span>
                                @elseif($rental->status === 'confirmed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        Đã xác nhận
                                    </span>
                                @elseif($rental->status === 'completed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        Hoàn thành
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                        Đã hủy
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Nút xem chi tiết --}}
                                    <a href="{{ route('customer.rentals.show', $rental) }}" 
                                       class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Chi tiết
                                    </a>

                                    {{-- Nút hủy đơn (nếu pending) --}}
                                    @if($rental->status === 'pending')
                                        <form action="{{ route('customer.rentals.cancel', $rental) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt xe #{{ $rental->id }} này không?');"
                                              class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                                                Hủy đơn
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                Không tìm thấy hợp đồng nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rentals->hasPages())
            <div class="border-t border-slate-200 p-4">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>

</div>
@endsection