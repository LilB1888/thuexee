<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'available')->count();
        $rentedVehicles = Vehicle::where('status', 'rented')->count();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->count();

        // Đếm đúng số lượng khách hàng với role = customer
        $totalCustomers = User::where('role', 'customer')->count();

        // Đơn chờ duyệt
        $pendingBookings = RentalContract::where('status', 'pending')->count();

        // Tổng số hợp đồng
        $totalContracts = RentalContract::count();

        // Tổng doanh thu từ các hợp đồng đã xác nhận hoặc hoàn thành
        $totalRevenue = RentalContract::whereIn('status', ['confirmed', 'completed'])->sum('total_amount');

        // Danh sách hợp đồng mới nhất
        $recentContracts = RentalContract::with(['user', 'vehicle'])
            ->latest()
            ->take(5)
            ->get();

        // Danh sách xe mới nhất
        $recentVehicles = Vehicle::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalVehicles',
            'availableVehicles',
            'rentedVehicles',
            'maintenanceVehicles',
            'totalCustomers',
            'pendingBookings',
            'totalContracts',
            'totalRevenue',
            'recentContracts',
            'recentVehicles'
        ));
    }

    /**
     * Trang chủ Admin (Trải nghiệm showroom và tính năng tương tự trang chủ khách hàng)
     */
    public function home()
    {
        // Thống kê nhanh toàn hệ thống
        $pendingCount = RentalContract::where('status', 'pending')->count();
        $confirmedCount = RentalContract::where('status', 'confirmed')->count();
        $completedCount = RentalContract::where('status', 'completed')->count();
        $totalSpent = RentalContract::whereIn('status', ['confirmed', 'completed'])->sum('total_amount');
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'available')->count();

        // Danh sách xe nổi bật có sẵn để trưng bày (Showroom)
        $featuredVehicles = Vehicle::where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        if ($featuredVehicles->count() < 6) {
            $featuredVehicles = Vehicle::latest()->take(6)->get();
        }

        // Danh sách đơn thuê / hợp đồng gần đây toàn hệ thống
        $recentRentals = RentalContract::with(['vehicle', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.home', compact(
            'pendingCount',
            'confirmedCount',
            'completedCount',
            'totalSpent',
            'totalVehicles',
            'availableVehicles',
            'featuredVehicles',
            'recentRentals'
        ));
    }
}
