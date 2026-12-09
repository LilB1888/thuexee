<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class VehicleJsonImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_sample_json_template(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.vehicles.sample-json'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/json; charset=utf-8');
        $this->assertStringContainsString('Mercedes-Benz C300 AMG 2024', $response->streamedContent());
        $this->assertStringContainsString('VinFast VF8 Plus 2024', $response->streamedContent());
    }

    public function test_admin_can_import_multiple_vehicles_from_json_file(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $vehiclesData = [
            [
                'name' => 'Porsche Panamera 4S 2024',
                'type' => 'Sedan thể thao cao cấp',
                'license_plate' => '51K-123.45',
                'price_per_day' => 3500000,
                'seats' => 4,
                'transmission' => 'Tự động',
                'fuel' => 'Xăng',
                'status' => 'available',
                'description' => 'Sedan hạng sang hiệu năng cao Đức.',
                'image_url' => 'https://example.com/porsche_main.jpg',
                'images' => [
                    'https://example.com/porsche_1.jpg',
                    'https://example.com/porsche_2.jpg',
                ],
            ],
            [
                'name' => 'BMW 330i M Sport 2024',
                'type' => 'Sedan 5 chỗ',
                'license_plate' => '51K-678.99',
                'price_per_day' => 1400000,
                'seats' => 5,
                'transmission' => 'Tự động',
                'fuel' => 'Xăng',
                'status' => 'available',
                'description' => 'BMW 3-Series bản M Sport thể thao.',
                'image_url' => 'https://example.com/bmw_main.jpg',
                'images' => [],
            ],
        ];

        $jsonFile = UploadedFile::fake()->createWithContent(
            'vehicles.json',
            json_encode($vehiclesData, JSON_THROW_ON_ERROR)
        );

        $response = $this->actingAs($admin)->post(route('admin.vehicles.import-json'), [
            'json_file' => $jsonFile,
            'on_duplicate' => 'skip',
        ]);

        $response->assertRedirect(route('admin.vehicles.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '51K-123.45',
            'name' => 'Porsche Panamera 4S 2024',
            'price_per_day' => 3500000,
        ]);

        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '51K-678.99',
            'name' => 'BMW 330i M Sport 2024',
            'price_per_day' => 1400000,
        ]);
    }

    public function test_admin_can_import_single_vehicle_from_json_content(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $singleCar = [
            'name' => 'Audi A6 45 TFSI 2024',
            'type' => 'Sedan sang trọng',
            'license_plate' => '30H-999.88',
            'price_per_day' => 2000000,
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'status' => 'available',
        ];

        $response = $this->actingAs($admin)->post(route('admin.vehicles.import-json'), [
            'json_content' => json_encode($singleCar, JSON_THROW_ON_ERROR),
            'on_duplicate' => 'skip',
        ]);

        $response->assertRedirect(route('admin.vehicles.index'));
        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '30H-999.88',
            'name' => 'Audi A6 45 TFSI 2024',
        ]);
    }

    public function test_duplicate_license_plate_skip_behavior(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Vehicle::create([
            'name' => 'Xe cũ nguyên bản',
            'type' => 'Sedan 4 chỗ',
            'license_plate' => '51A-999.99',
            'price_per_day' => 500000,
            'status' => 'available',
        ]);

        $newCarData = [
            [
                'name' => 'Xe mới trùng biển số',
                'type' => 'SUV 7 chỗ',
                'license_plate' => '51A-999.99',
                'price_per_day' => 9999999,
            ],
            [
                'name' => 'Xe mới biển số khác',
                'type' => 'Sedan 4 chỗ',
                'license_plate' => '51B-111.11',
                'price_per_day' => 800000,
            ],
        ];

        $response = $this->actingAs($admin)->post(route('admin.vehicles.import-json'), [
            'json_content' => json_encode($newCarData, JSON_THROW_ON_ERROR),
            'on_duplicate' => 'skip',
        ]);

        $response->assertRedirect(route('admin.vehicles.index'));

        // Xe cũ phải giữ nguyên tên và giá
        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '51A-999.99',
            'name' => 'Xe cũ nguyên bản',
            'price_per_day' => 500000,
        ]);

        // Xe mới được thêm bình thường
        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '51B-111.11',
            'name' => 'Xe mới biển số khác',
        ]);
    }

    public function test_duplicate_license_plate_update_behavior(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Vehicle::create([
            'name' => 'Xe cần cập nhật',
            'type' => 'Sedan 4 chỗ',
            'license_plate' => '51A-888.88',
            'price_per_day' => 500000,
            'status' => 'available',
        ]);

        $updateData = [
            'name' => 'Xe đã được cập nhật giá mới',
            'type' => 'Sedan VIP',
            'license_plate' => '51A-888.88',
            'price_per_day' => 1200000,
        ];

        $response = $this->actingAs($admin)->post(route('admin.vehicles.import-json'), [
            'json_content' => json_encode($updateData, JSON_THROW_ON_ERROR),
            'on_duplicate' => 'update',
        ]);

        $response->assertRedirect(route('admin.vehicles.index'));

        $this->assertDatabaseHas('vehicles', [
            'license_plate' => '51A-888.88',
            'name' => 'Xe đã được cập nhật giá mới',
            'price_per_day' => 1200000,
            'type' => 'Sedan VIP',
        ]);
    }

    public function test_invalid_json_returns_validation_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.vehicles.import-json'), [
            'json_content' => '{invalid_json: true, broken...}',
        ]);

        $response->assertSessionHasErrors('json_file');
    }

    public function test_customer_cannot_access_json_import_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $responseGet = $this->actingAs($customer)->get(route('admin.vehicles.sample-json'));
        $responseGet->assertRedirect(route('customer.dashboard'));

        $responsePost = $this->actingAs($customer)->post(route('admin.vehicles.import-json'), [
            'json_content' => json_encode([['name' => 'Test Car', 'license_plate' => '51Z-999.99', 'price_per_day' => 500000]], JSON_THROW_ON_ERROR),
        ]);
        $responsePost->assertRedirect(route('customer.dashboard'));
    }
}
