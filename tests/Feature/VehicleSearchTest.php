<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_customer_can_search_vehicles_case_insensitively_and_by_partial_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $mazda3 = Vehicle::create([
            'name' => 'Mazda 3 2022',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '86A-22264',
            'price_per_day' => 1102500,
            'status' => 'available',
        ]);

        $mazdaCx5 = Vehicle::create([
            'name' => 'Mazda CX-5 2024',
            'type' => 'SUV 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-99888',
            'price_per_day' => 1350000,
            'status' => 'available',
        ]);

        $vios = Vehicle::create([
            'name' => 'Toyota Vios 2023',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51L-11122',
            'price_per_day' => 750000,
            'status' => 'available',
        ]);

        // 1. Admin: viết thường hoàn toàn "mazda 3 2022"
        $this->actingAs($admin)
            ->get(route('admin.vehicles.index', ['keyword' => 'mazda 3 2022']))
            ->assertStatus(200)
            ->assertSee($mazda3->name)
            ->assertDontSee($vios->name);

        // 2. Admin: chỉ viết tên hãng có khoảng trắng " mazda" -> trả về cả Mazda 3 và Mazda CX-5
        $this->actingAs($admin)
            ->get(route('admin.vehicles.index', ['keyword' => ' mazda']))
            ->assertStatus(200)
            ->assertSee($mazda3->name)
            ->assertSee($mazdaCx5->name)
            ->assertDontSee($vios->name);

        // 3. Khách hàng: viết tắt không dấu gạch "cx5" hoặc từ khóa tách rời "mazda 2022"
        $this->actingAs($customer)
            ->get(route('customer.vehicles.search', ['keyword' => 'cx5']))
            ->assertStatus(200)
            ->assertSee($mazdaCx5->name)
            ->assertDontSee($vios->name);

        $this->actingAs($customer)
            ->get(route('customer.vehicles.search', ['keyword' => 'mazda 2022']))
            ->assertStatus(200)
            ->assertSee($mazda3->name)
            ->assertDontSee($mazdaCx5->name);

        // 4. Tìm theo biển số viết thường không dấu gạch & mã phương tiện viết thường
        $this->actingAs($customer)
            ->get(route('customer.vehicles.search', ['keyword' => '86a22264']))
            ->assertStatus(200)
            ->assertSee($mazda3->name)
            ->assertDontSee($vios->name);

        $this->actingAs($customer)
            ->get(route('customer.vehicles.search', ['keyword' => 'xe-'.$vios->id]))
            ->assertStatus(200)
            ->assertSee($vios->name)
            ->assertDontSee($mazda3->name);

        // 5. Lọc theo phân khúc không phân biệt hoa thường
        $this->actingAs($admin)
            ->get(route('admin.vehicles.index', ['type' => 'sedan']))
            ->assertStatus(200)
            ->assertSee($mazda3->name)
            ->assertSee($vios->name)
            ->assertDontSee($mazdaCx5->name);
    }
}
