<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_vehicle_details()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $vehicle = Vehicle::create([
            'name' => 'Toyota Camry 2.5Q',
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '30A-999.88',
            'price_per_day' => 1200000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->get(route('customer.vehicles.show', $vehicle));

        $response->assertStatus(200);
        $response->assertSee($vehicle->name);
        $response->assertSee($vehicle->license_plate);
        $response->assertSee('Chi Tiết Phương Tiện');
        $response->assertSee('Tiện nghi', false);
        $response->assertSee('Quy định & Thủ tục', false);
    }

    public function test_booking_creates_payment_record_and_contract()
    {
        $user = User::factory()->create(['role' => 'customer']);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Camry Test '.uniqid(),
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '29A-'.rand(10000, 99999),
            'price_per_day' => 1000000,
            'status' => 'available',
        ]);

        $startDate = Carbon::today()->addDays(5)->toDateString();
        $endDate = Carbon::today()->addDays(7)->toDateString(); // 3 days

        $response = $this->actingAs($user)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => 'bank_transfer',
        ]);

        $contract = RentalContract::where('vehicle_id', $vehicle->id)->first();
        $this->assertNotNull($contract);
        $this->assertEquals(3000000, (float) $contract->total_amount);

        // Check payment record
        $payment = Payment::where('rental_contract_id', $contract->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('bank_transfer', $payment->payment_method);
        $this->assertEquals('pending', $payment->status);
        $this->assertEquals(3000000, (float) $payment->amount);

        $response->assertRedirect(route('customer.rentals.show', $contract));
    }

    public function test_double_booking_is_prevented_when_already_booked()
    {
        $user1 = User::factory()->create(['role' => 'customer']);
        $user2 = User::factory()->create(['role' => 'customer']);

        $vehicle = Vehicle::create([
            'name' => 'Honda CR-V Test '.uniqid(),
            'type' => 'SUV',
            'seats' => 7,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '30E-'.rand(10000, 99999),
            'price_per_day' => 1200000,
            'status' => 'available',
        ]);

        $startDate = Carbon::today()->addDays(10)->toDateString();
        $endDate = Carbon::today()->addDays(12)->toDateString();

        // User 1 books the car
        RentalContract::create([
            'user_id' => $user1->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_amount' => 3600000,
            'total_price' => 3600000,
            'status' => 'pending',
        ]);

        // Vehicle isBookedForDates should return true
        $this->assertTrue($vehicle->isBookedForDates($startDate, $endDate));

        // User 2 tries to book the same vehicle for overlapping dates
        $response = $this->actingAs($user2)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('customer.vehicles.show', [
            'vehicle' => $vehicle,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));
        $response->assertSessionHas('error');
    }

    public function test_admin_can_update_payment_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $vehicle = Vehicle::create([
            'name' => 'Mazda CX-5 Test',
            'type' => 'Crossover',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51H-123.45',
            'price_per_day' => 1000000,
            'status' => 'available',
        ]);

        $contract = RentalContract::create([
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => Carbon::today()->addDays(1)->toDateString(),
            'end_date' => Carbon::today()->addDays(2)->toDateString(),
            'total_amount' => 2000000,
            'total_price' => 2000000,
            'status' => 'pending',
        ]);

        Payment::create([
            'rental_contract_id' => $contract->id,
            'amount' => 2000000,
            'payment_method' => 'bank_transfer',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.rental-contracts.payment.update', $contract), [
            'status' => 'paid',
        ]);

        $response->assertSessionHas('success');
        $payment = $contract->fresh()->latestPayment;
        $this->assertEquals('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_customer_can_book_with_cash_and_must_confirm_payment_before_handover()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Camry Cash '.uniqid(),
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-'.rand(10000, 99999),
            'price_per_day' => 800000,
            'status' => 'available',
        ]);

        $startDate = Carbon::today()->addDays(3)->toDateString();
        $endDate = Carbon::today()->addDays(4)->toDateString(); // 2 days = 1,600,000

        // 1. Customer books with cash
        $response = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => 'cash',
        ]);

        $contract = RentalContract::where('vehicle_id', $vehicle->id)->first();
        $this->assertNotNull($contract);
        $this->assertEquals(1600000, (float) $contract->total_amount);

        $payment = $contract->latestPayment;
        $this->assertNotNull($payment);
        $this->assertEquals('cash', $payment->payment_method);
        $this->assertEquals('pending', $payment->status);

        // 2. Admin cannot confirm handover without confirming payment first
        $failConfirm = $this->actingAs($admin)->patch(route('admin.rental-contracts.confirm', $contract));
        $failConfirm->assertSessionHas('error');
        $this->assertEquals('pending', $contract->fresh()->status);
        $this->assertEquals('available', $vehicle->fresh()->status);

        // 3. Admin confirms cash payment & vehicle handover
        $successConfirm = $this->actingAs($admin)->patch(route('admin.rental-contracts.confirm', $contract), [
            'confirm_with_payment' => '1',
        ]);

        $successConfirm->assertSessionHas('success');
        $this->assertEquals('confirmed', $contract->fresh()->status);
        $this->assertEquals('paid', $payment->fresh()->status);
        $this->assertEquals('rented', $vehicle->fresh()->status);
    }

    public function test_toyota_vios_has_avatar_image_and_multi_angle_gallery()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $vios = Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan 4 chỗ',
            'seats' => 4,
            'transmission' => 'Tự động CVT',
            'fuel' => 'Xăng',
            'license_plate' => '51K-123.45',
            'price_per_day' => 600000,
            'status' => 'available',
        ]);

        // Check primary avatar image is vios_1.jpg
        $this->assertStringContainsString('vios_1.jpg', $vios->image_url);

        // Check gallery has 4 angles
        $gallery = $vios->gallery_images;
        $this->assertCount(4, $gallery);
        $this->assertStringContainsString('vios_1.jpg', $gallery[0]['url']);
        $this->assertStringContainsString('vios_2.jpg', $gallery[1]['url']);
        $this->assertStringContainsString('vios_3.jpg', $gallery[2]['url']);
        $this->assertStringContainsString('vios_4.jpg', $gallery[3]['url']);

        // Check customer detail page displays the gallery angles
        $response = $this->actingAs($user)->get(route('customer.vehicles.show', $vios));
        $response->assertStatus(200);
        $response->assertSee('vios_1.jpg');
        $response->assertSee('vios_2.jpg');
        $response->assertSee('vios_3.jpg');
        $response->assertSee('vios_4.jpg');
        $response->assertSee('3 Góc Chụp Thực Tế Khác Của Xe');
    }

    public function test_multiple_vehicles_have_avatar_and_multi_angle_gallery()
    {
        $user = User::factory()->create(['role' => 'customer']);

        $vehicles = [
            ['name' => 'Mazda CX-5 2.0 Premium', 'prefix' => 'cx5'],
            ['name' => 'Hyundai Tucson 2.0 Turbo HTRAC', 'prefix' => 'tucson'],
            ['name' => 'Kia Seltos 1.4 Turbo Premium', 'prefix' => 'seltos'],
            ['name' => 'Ford Ranger Wildtrak 2.0 Bi-Turbo', 'prefix' => 'ranger'],
            ['name' => 'VinFast VF8 Plus (Xe điện)', 'prefix' => 'vf8'],
        ];

        foreach ($vehicles as $item) {
            $vehicle = Vehicle::create([
                'name' => $item['name'],
                'type' => 'SUV / Crossover',
                'seats' => 5,
                'transmission' => 'Tự động',
                'fuel' => 'Xăng',
                'license_plate' => '51K-'.rand(10000, 99999),
                'price_per_day' => 900000,
                'status' => 'available',
            ]);

            // Avatar matches _1.jpg
            $this->assertStringContainsString("{$item['prefix']}_1.jpg", $vehicle->image_url);

            // Gallery count is 4
            $this->assertCount(4, $vehicle->gallery_images);

            // Detail page renders all 4 angles
            $response = $this->actingAs($user)->get(route('customer.vehicles.show', $vehicle));
            $response->assertStatus(200);
            $response->assertSee("{$item['prefix']}_1.jpg");
            $response->assertSee("{$item['prefix']}_2.jpg");
            $response->assertSee("{$item['prefix']}_3.jpg");
            $response->assertSee("{$item['prefix']}_4.jpg");
            $response->assertSee('3 Góc Chụp Thực Tế Khác Của Xe');
        }
    }

    public function test_customer_cannot_book_vehicle_without_complete_verification_info(): void
    {
        $customer = User::factory()->withoutVerification()->create([
            'role' => 'customer',
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Toyota Vios 2024',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-99111',
            'price_per_day' => 700000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('rental_contracts', 0);

        $emptyFieldsResponse = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'cash',
            'citizen_id' => '',
            'driver_license' => '',
            'address' => '',
        ]);

        $emptyFieldsResponse->assertSessionHasErrors(['citizen_id', 'driver_license', 'address']);
        $this->assertDatabaseCount('rental_contracts', 0);
    }

    public function test_customer_can_book_by_submitting_verification_info_on_booking_form(): void
    {
        $customer = User::factory()->withoutVerification()->create([
            'role' => 'customer',
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Honda City RS 2024',
            'type' => 'Sedan 5 chỗ',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-99222',
            'price_per_day' => 750000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'payment_method' => 'cash',
            'citizen_id' => '079200012345',
            'driver_license' => 'B2-790123456789',
            'address' => '123 Nguyễn Huệ, Quận 1, TP.HCM',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('rental_contracts', 1);

        $customer->refresh();
        $this->assertSame('079200012345', $customer->citizen_id);
        $this->assertSame('B2-790123456789', $customer->driver_license);
        $this->assertSame('123 Nguyễn Huệ, Quận 1, TP.HCM', $customer->address);
    }

    public function test_customer_profile_update_requires_complete_verification_info(): void
    {
        $customer = User::factory()->withoutVerification()->create([
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->put(route('customer.profile.update'), [
            'name' => 'Nguyễn Văn A',
            'phone' => '0909123456',
            'citizen_id' => '',
            'driver_license' => '',
            'address' => '',
        ]);

        $response->assertSessionHasErrors(['citizen_id', 'driver_license', 'address']);
    }
}
