<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/vehicles_500_sigo.json');

        if (file_exists($jsonPath)) {
            $jsonContent = file_get_contents($jsonPath);
            $vehicles = json_decode($jsonContent, true);

            if (is_array($vehicles) && ! empty($vehicles)) {
                $this->command?->info('Đang nạp '.count($vehicles).' xe từ file database/data/vehicles_500_sigo.json...');

                $chunks = array_chunk($vehicles, 50);
                foreach ($chunks as $chunk) {
                    foreach ($chunk as $v) {
                        Vehicle::firstOrCreate(
                            ['license_plate' => $v['license_plate']],
                            [
                                'name' => $v['name'],
                                'type' => $v['type'],
                                'price_per_day' => $v['price_per_day'],
                                'seats' => $v['seats'] ?? 5,
                                'transmission' => $v['transmission'] ?? 'Số tự động',
                                'fuel' => $v['fuel'] ?? 'Xăng',
                                'status' => $v['status'] ?? 'available',
                                'description' => $v['description'] ?? null,
                                'image_url' => $v['image_url'] ?? null,
                                'images' => $v['images'] ?? [],
                            ]
                        );
                    }
                }

                $this->command?->info('Đã nạp thành công '.count($vehicles).' xe từ sigo.vn vào cơ sở dữ liệu!');

                return;
            }
        }

        $defaultVehicles = [
            [
                'name' => 'Toyota Vios 1.5G 2024',
                'type' => 'Sedan 4 chỗ',
                'license_plate' => '29A-888.66',
                'price_per_day' => 600000,
                'status' => 'available',
            ],
            [
                'name' => 'Hyundai Accent 1.4 AT 2024',
                'type' => 'Sedan 4 chỗ',
                'license_plate' => '30F-123.88',
                'price_per_day' => 550000,
                'status' => 'available',
            ],
            [
                'name' => 'Honda City RS 2024',
                'type' => 'Sedan 4 chỗ',
                'license_plate' => '30E-999.28',
                'price_per_day' => 650000,
                'status' => 'available',
            ],
            [
                'name' => 'Mazda 3 1.5 Luxury 2023',
                'type' => 'Sedan 4 chỗ',
                'license_plate' => '51G-888.12',
                'price_per_day' => 750000,
                'status' => 'available',
            ],
            [
                'name' => 'Kia Seltos 1.4 Turbo Premium',
                'type' => 'Crossover 5 chỗ',
                'license_plate' => '51K-668.99',
                'price_per_day' => 800000,
                'status' => 'available',
            ],
            [
                'name' => 'Mazda CX-5 2.0 Premium',
                'type' => 'Crossover 5 chỗ',
                'license_plate' => '51H-777.89',
                'price_per_day' => 900000,
                'status' => 'available',
            ],
            [
                'name' => 'Hyundai Tucson 2.0 Turbo HTRAC',
                'type' => 'SUV 5 chỗ',
                'license_plate' => '43A-666.12',
                'price_per_day' => 950000,
                'status' => 'available',
            ],
            [
                'name' => 'VinFast VF8 Plus (Xe điện)',
                'type' => 'SUV điện 5 chỗ',
                'license_plate' => '29K-123.45',
                'price_per_day' => 1200000,
                'status' => 'available',
            ],
            [
                'name' => 'Toyota Fortuner 2.4 AT 4x2',
                'type' => 'SUV 7 chỗ',
                'license_plate' => '30H-889.99',
                'price_per_day' => 1100000,
                'status' => 'available',
            ],
            [
                'name' => 'Hyundai SantaFe 2.2D HTRAC',
                'type' => 'SUV 7 chỗ',
                'license_plate' => '30G-555.33',
                'price_per_day' => 1300000,
                'status' => 'available',
            ],
            [
                'name' => 'Ford Everest Titanium 4x4',
                'type' => 'SUV 7 chỗ',
                'license_plate' => '51K-333.99',
                'price_per_day' => 1400000,
                'status' => 'available',
            ],
            [
                'name' => 'Kia Carnival Signature 2.2D',
                'type' => 'MPV 7 chỗ cao cấp',
                'license_plate' => '29A-999.99',
                'price_per_day' => 1600000,
                'status' => 'available',
            ],
            [
                'name' => 'Toyota Innova Cross Hybrid 2024',
                'type' => 'MPV 7 chỗ',
                'license_plate' => '51F-444.22',
                'price_per_day' => 1050000,
                'status' => 'available',
            ],
            [
                'name' => 'Ford Ranger Wildtrak 2.0 Bi-Turbo',
                'type' => 'Bán tải 5 chỗ',
                'license_plate' => '29C-777.66',
                'price_per_day' => 900000,
                'status' => 'available',
            ],
        ];

        foreach ($defaultVehicles as $vehicle) {
            Vehicle::firstOrCreate(
                ['license_plate' => $vehicle['license_plate']],
                $vehicle
            );
        }
    }
}
