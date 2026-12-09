<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_customer_routes_without_403()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan 4 chỗ',
            'license_plate' => '29A-888.66',
            'price_per_day' => 600000,
            'status' => 'available',
        ]);

        // Admin accessing customer dashboard
        $response = $this->actingAs($admin)->get(route('customer.dashboard'));
        $response->assertStatus(200);

        // Admin accessing customer vehicle search
        $response = $this->actingAs($admin)->get(route('customer.vehicles.search'));
        $response->assertStatus(200);

        // Admin accessing vehicle detail
        $response = $this->actingAs($admin)->get(route('customer.vehicles.show', $vehicle));
        $response->assertStatus(200);
    }

    public function test_customer_accessing_admin_routes_redirects_gracefully()
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertRedirect(route('customer.dashboard'));
        $response->assertSessionHas('error', 'Bạn không có quyền truy cập vào khu vực này.');
    }

    public function test_authenticated_admin_visiting_login_redirects_to_admin_dashboard()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('login'));
        $response->assertRedirect(route('admin.dashboard'));

        $responseHome = $this->actingAs($admin)->get(route('home'));
        $responseHome->assertRedirect(route('admin.dashboard'));
    }

    public function test_authenticated_customer_visiting_login_redirects_to_customer_dashboard()
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get(route('login'));
        $response->assertRedirect(route('customer.dashboard'));

        $responseHome = $this->actingAs($customer)->get(route('home'));
        $responseHome->assertRedirect(route('customer.dashboard'));
    }

    public function test_admin_cannot_demote_their_own_account()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'customer',
        ]);

        $response->assertSessionHas('error', 'Bạn không thể tự hạ quyền quản trị viên của chính mình.');
        $admin->refresh();
        $this->assertEquals('admin', $admin->role);
    }

    public function test_admin_can_view_vehicles_in_showroom_grid_and_table()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan 4 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '29A-888.66',
            'price_per_day' => 600000,
            'status' => 'available',
        ]);

        // Test default Grid Showroom view
        $responseGrid = $this->actingAs($admin)->get(route('admin.vehicles.index', ['view' => 'grid']));
        $responseGrid->assertStatus(200);
        $responseGrid->assertSee($vehicle->name);
        $responseGrid->assertSee($vehicle->license_plate);
        $responseGrid->assertSee('Giá thuê 1 ngày');
        $responseGrid->assertSee('Lưới thẻ xe');
        $responseGrid->assertSee('Xem như khách');

        // Test Table view
        $responseTable = $this->actingAs($admin)->get(route('admin.vehicles.index', ['view' => 'table']));
        $responseTable->assertStatus(200);
        $responseTable->assertSee($vehicle->name);
        $responseTable->assertSee('Bảng chi tiết');

        // Test Search & Filter
        $responseSearch = $this->actingAs($admin)->get(route('admin.vehicles.index', ['keyword' => 'Vios']));
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee($vehicle->name);

        // Test Admin Vehicle Details
        $responseShow = $this->actingAs($admin)->get(route('admin.vehicles.show', $vehicle));
        $responseShow->assertStatus(200);
        $responseShow->assertSee($vehicle->name);
        $responseShow->assertSee('Lịch sử thuê xe gần đây');
        $responseShow->assertSee('Doanh thu tích lũy');
    }

    public function test_admin_can_access_admin_home_page()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '29A-888.66',
            'price_per_day' => 600000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.home'));
        $response->assertStatus(200);
        $response->assertSee('Showroom Đội Xe Cao Cấp');
        $response->assertSee('Tổng Quan Hoạt Động Hệ Thống');
        $response->assertSee('Toyota Vios 1.5G 2024');
        $response->assertSee('Trang chủ');
    }

    public function test_admin_can_edit_vehicle_images_and_gallery()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $vehicle = Vehicle::create([
            'name' => 'Mazda CX-5 2.0 2024',
            'type' => 'SUV 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51H-999.88',
            'price_per_day' => 850000,
            'status' => 'available',
        ]);

        // 1. Kiểm tra trang chỉnh sửa có phần quản lý hình ảnh
        $responseEdit = $this->actingAs($admin)->get(route('admin.vehicles.edit', $vehicle));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Quản Lý & Chỉnh Sửa Hình Ảnh Cho Xe', false);
        $responseEdit->assertSee('Album ảnh đa góc chụp hiện tại');
        $responseEdit->assertSee('Tải ảnh mới từ máy tính');

        // 2. Admin cập nhật URL ảnh chính và danh sách ảnh góc chụp
        $customMain = 'https://example.com/custom_car_main.jpg';
        $customGallery = "https://example.com/goc_truoc.jpg\nhttps://example.com/goc_sau.jpg";

        $responseUpdate = $this->actingAs($admin)->put(route('admin.vehicles.update', $vehicle), [
            'name' => 'Mazda CX-5 2.0 2024',
            'type' => 'SUV 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51H-999.88',
            'price_per_day' => 850000,
            'status' => 'available',
            'image_url' => $customMain,
            'gallery_urls' => $customGallery,
        ]);

        $responseUpdate->assertRedirect(route('admin.vehicles.index'));
        $vehicle->refresh();

        $this->assertEquals($customMain, $vehicle->image_url);
        $this->assertCount(2, $vehicle->images);
        $this->assertEquals('https://example.com/goc_truoc.jpg', $vehicle->images[0]);
        $this->assertEquals('https://example.com/goc_sau.jpg', $vehicle->images[1]);

        // 3. Kiểm tra gallery_images accessor chứa cả ảnh chính và các góc chụp
        $gallery = $vehicle->gallery_images;
        $this->assertCount(3, $gallery);
        $this->assertEquals($customMain, $gallery[0]['url']);
        $this->assertTrue($gallery[0]['is_primary']);
        $this->assertEquals('https://example.com/goc_truoc.jpg', $gallery[1]['url']);
        $this->assertFalse($gallery[1]['is_primary']);
    }

    public function test_admin_can_attach_and_update_three_auxiliary_angle_photos_for_vehicle(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // 1. Kiểm tra trang create có 3 ô góc phụ chuyên biệt
        $responseCreate = $this->actingAs($admin)->get(route('admin.vehicles.create'));
        $responseCreate->assertStatus(200);
        $responseCreate->assertSee('Ảnh Góc Phụ 1');
        $responseCreate->assertSee('Ảnh Góc Phụ 2');
        $responseCreate->assertSee('Ảnh Góc Phụ 3');

        // 2. Thêm xe mới gắn đầy đủ 1 ảnh chính + 3 ảnh góc phụ
        $responseStore = $this->actingAs($admin)->post(route('admin.vehicles.store'), [
            'name' => 'Toyota Vios 1.5G 2024 New',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-888.99',
            'price_per_day' => 650000,
            'status' => 'available',
            'image_url' => 'https://example.com/vios_main.jpg',
            'angle_url_1' => 'https://example.com/vios_angle_front.jpg',
            'angle_url_2' => 'https://example.com/vios_angle_rear.jpg',
            'angle_url_3' => 'https://example.com/vios_angle_interior.jpg',
        ]);

        $responseStore->assertRedirect(route('admin.vehicles.index'));
        $createdVehicle = Vehicle::where('license_plate', '51K-888.99')->firstOrFail();

        $this->assertEquals('https://example.com/vios_main.jpg', $createdVehicle->image_url);
        $this->assertCount(3, $createdVehicle->images);
        $this->assertEquals('https://example.com/vios_angle_front.jpg', $createdVehicle->getAngleImage(0));
        $this->assertEquals('https://example.com/vios_angle_rear.jpg', $createdVehicle->getAngleImage(1));
        $this->assertEquals('https://example.com/vios_angle_interior.jpg', $createdVehicle->getAngleImage(2));

        // 3. Kiểm tra trang edit hiển thị các góc phụ
        $responseEdit = $this->actingAs($admin)->get(route('admin.vehicles.edit', $createdVehicle));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Ảnh Góc Phụ 1');
        $responseEdit->assertSee('Ảnh Góc Phụ 2');
        $responseEdit->assertSee('Ảnh Góc Phụ 3');

        // 4. Cập nhật góc phụ 2 và xóa góc phụ 3
        $responseUpdate = $this->actingAs($admin)->put(route('admin.vehicles.update', $createdVehicle), [
            'name' => 'Toyota Vios 1.5G 2024 Updated',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-888.99',
            'price_per_day' => 700000,
            'status' => 'available',
            'image_url' => 'https://example.com/vios_main.jpg',
            'angle_url_1' => 'https://example.com/vios_angle_front.jpg',
            'angle_url_2' => 'https://example.com/vios_angle_rear_v2.jpg',
            'clear_angle_3' => 1,
        ]);

        $responseUpdate->assertRedirect(route('admin.vehicles.index'));
        $createdVehicle->refresh();

        $this->assertCount(2, $createdVehicle->images);
        $this->assertEquals('https://example.com/vios_angle_front.jpg', $createdVehicle->images[0]);
        $this->assertEquals('https://example.com/vios_angle_rear_v2.jpg', $createdVehicle->images[1]);
    }
}
