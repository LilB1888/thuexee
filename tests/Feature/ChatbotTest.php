<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 01: Trang /chatbot tải thành công và trả về mã HTTP 200.
     */
    public function test_01_chatbot_page_loads_successfully(): void
    {
        $response = $this->get('/chatbot');

        $response->assertStatus(200);
        $response->assertSee('Trợ Lý Ảo Tư Vấn Thuê Xe');
    }

    /**
     * Test 02: Trang /chatbot hiển thị đầy đủ giao diện chat, form nhập và các câu hỏi gợi ý.
     */
    public function test_02_chatbot_page_renders_form_and_quick_suggestions(): void
    {
        $response = $this->get('/chatbot');

        $response->assertStatus(200);
        $response->assertSee('chat-form', false);
        $response->assertSee('chat-input', false);
        $response->assertSee('Thủ tục thuê xe', false);
        $response->assertSee('Hotline: 0981632437', false);
    }

    /**
     * Test 03: Gửi tin nhắn rỗng sẽ bị từ chối với mã lỗi 422 (Validation error).
     */
    public function test_03_send_message_validates_required_message(): void
    {
        $response = $this->postJson('/chatbot/send', [
            'message' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
    }

    /**
     * Test 04: Gửi tin nhắn vượt quá 1000 ký tự sẽ bị từ chối với mã lỗi 422.
     */
    public function test_04_send_message_validates_max_length(): void
    {
        $longMessage = str_repeat('a', 1001);

        $response = $this->postJson('/chatbot/send', [
            'message' => $longMessage,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
    }

    /**
     * Test 05: Gửi tin nhắn hợp lệ trả về HTTP 200 kèm phản hồi JSON đúng cấu trúc.
     */
    public function test_05_send_message_returns_reply_with_json_structure(): void
    {
        $response = $this->postJson('/chatbot/send', [
            'message' => 'Giá thuê xe 7 chỗ bao nhiêu?',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'reply',
            'user_message_id',
            'bot_message_id',
        ]);
        $this->assertEquals('success', $response->json('status'));
        $this->assertNotEmpty($response->json('reply'));
    }

    /**
     * Test 06: Khách vãng lai chat thì tin nhắn và phản hồi được lưu vào bảng chat_messages với user_id = null.
     */
    public function test_06_guest_chat_is_persisted_to_chat_messages_table_with_null_user_id(): void
    {
        $userPrompt = 'Thủ tục thuê xe tự lái cần những gì?';

        $response = $this->postJson('/chatbot/send', [
            'message' => $userPrompt,
        ]);

        $response->assertStatus(200);

        // Kiểm tra tin nhắn người dùng được lưu trong bảng chat_messages
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => null,
            'sender' => 'user',
            'message' => $userPrompt,
        ]);

        // Kiểm tra phản hồi của bot được lưu trong bảng chat_messages
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => null,
            'sender' => 'bot',
        ]);
    }

    /**
     * Test 07: Người dùng đã đăng nhập chat thì tin nhắn được gắn với user_id trong bảng chat_messages.
     */
    public function test_07_authenticated_user_chat_is_persisted_with_user_id(): void
    {
        $user = User::factory()->create();
        $userPrompt = 'Tôi muốn tìm xe dưới 1 triệu';

        $response = $this->actingAs($user)->postJson('/chatbot/send', [
            'message' => $userPrompt,
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $user->id,
            'sender' => 'user',
            'message' => $userPrompt,
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $user->id,
            'sender' => 'bot',
        ]);
    }

    /**
     * Test 08: Endpoint lấy lịch sử chat (GET /chatbot/history) và xóa lịch sử (POST /chatbot/clear) hoạt động chuẩn.
     */
    public function test_08_chat_history_and_clear_endpoints_work(): void
    {
        $user = User::factory()->create();

        // Tạo sẵn 2 tin nhắn trong bảng chat_messages
        ChatMessage::create([
            'user_id' => $user->id,
            'sender' => 'user',
            'message' => 'Xin chào bot',
        ]);
        ChatMessage::create([
            'user_id' => $user->id,
            'sender' => 'bot',
            'message' => 'Chào bạn! Mình có thể giúp gì?',
        ]);

        // Kiểm tra lấy lịch sử
        $historyResponse = $this->actingAs($user)->getJson('/chatbot/history');
        $historyResponse->assertStatus(200);
        $historyResponse->assertJsonStructure([
            'status',
            'messages',
        ]);
        $this->assertCount(2, $historyResponse->json('messages'));

        // Kiểm tra xóa lịch sử
        $clearResponse = $this->actingAs($user)->postJson('/chatbot/clear');
        $clearResponse->assertStatus(200);

        $afterClearResponse = $this->actingAs($user)->getJson('/chatbot/history');
        $this->assertCount(0, $afterClearResponse->json('messages'));
    }

    /**
     * Test 09: Các hàm truy vấn an toàn (timXeTheoGia, timXeTheoSoCho, kiemTraXeKhaDung) hoạt động an toàn và chính xác.
     */
    public function test_09_safe_query_functions_tim_xe_theo_gia_and_so_cho(): void
    {
        // Tạo xe mẫu trong database
        Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-12345',
            'price_per_day' => 600000,
            'status' => 'available',
            'description' => 'Xe 5 chỗ tiện lợi',
        ]);

        Vehicle::create([
            'name' => 'Ford Everest Titanium 2024',
            'type' => 'SUV',
            'seats' => 7,
            'transmission' => 'Tự động',
            'fuel' => 'Dầu',
            'license_plate' => '51K-67890',
            'price_per_day' => 1400000,
            'status' => 'available',
            'description' => 'Xe 7 chỗ rộng rãi',
        ]);

        $service = app(GeminiService::class);

        // 1. Kiểm tra hàm tìm xe theo mức giá tối đa (tương tự timSanPham($giaToiDa))
        $cheapCars = $service->timXeTheoGia(800000);
        $this->assertCount(1, $cheapCars);
        $this->assertEquals('Toyota Vios 1.5G 2024', $cheapCars[0]['name']);

        // 2. Kiểm tra hàm tìm xe theo số chỗ ngồi
        $cars7Seats = $service->timXeTheoSoCho(7);
        $this->assertCount(1, $cars7Seats);
        $this->assertEquals('Ford Everest Titanium 2024', $cars7Seats[0]['name']);

        // 3. Kiểm tra hàm kiểm tra tính khả dụng của dòng xe
        $checkAvailability = $service->kiemTraXeKhaDung('Vios');
        $this->assertTrue($checkAvailability['found']);
        $this->assertTrue($checkAvailability['available']);
    }

    /**
     * Test 10: Chatbot từ chối các câu hỏi ngoài lề (toán học, thời tiết, v.v.) và chỉ tập trung vào dịch vụ thuê xe.
     */
    public function test_10_chatbot_rejects_off_topic_questions(): void
    {
        $response = $this->postJson('/chatbot/send', [
            'message' => '1+1 bằng mấy?',
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $this->assertStringContainsString('Thuê Xe', $reply);
        $this->assertStringContainsString('dịch vụ', $reply);
        // Đảm bảo không giải toán ra kết quả "2"
        $this->assertStringNotContainsString('kết quả là 2', mb_strtolower($reply, 'UTF-8'));
    }

    /**
     * Test 11: Khi hỏi tìm xe, kết quả trả về chứa đường dẫn bấm trực tiếp tới trang xe đó (/customer/vehicles/{id}).
     */
    public function test_11_vehicle_recommendations_contain_clickable_links(): void
    {
        $vehicle = Vehicle::create([
            'name' => 'Toyota Vios 1.5G 2024',
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-12345',
            'price_per_day' => 600000,
            'status' => 'available',
            'description' => 'Xe 5 chỗ',
        ]);

        $response = $this->postJson('/chatbot/send', [
            'message' => 'Tìm xe dưới 1 triệu/ngày',
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $expectedUrl = "/customer/vehicles/{$vehicle->id}";
        $this->assertStringContainsString($expectedUrl, $reply);
    }

    /**
     * Test 12: Admin hỏi tổng doanh thu hoặc thống kê thì bot trả về doanh thu thực tế và đường dẫn tới Dashboard.
     */
    public function test_12_admin_revenue_and_stats_query(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Mazda CX-5 2024',
            'type' => 'SUV',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-99999',
            'price_per_day' => 900000,
            'status' => 'available',
            'description' => 'SUV cao cấp',
        ]);

        RentalContract::create([
            'user_id' => $admin->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->subDays(2),
            'end_date' => now()->subDay(),
            'total_amount' => 1800000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->postJson('/chatbot/send', [
            'message' => 'tổng doanh thu hiện tại của hệ thống',
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $this->assertStringContainsString('1.800.000', $reply);
        $this->assertStringContainsString('/admin/dashboard', $reply);
    }

    /**
     * Test 13: Khách hàng hỏi "đơn thuê của tôi" thì bot hiển thị lịch sử đơn thuê và link xem chi tiết.
     */
    public function test_13_customer_my_rentals_query(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $vehicle = Vehicle::create([
            'name' => 'Kia Seltos 2024',
            'type' => 'Crossover',
            'seats' => 5,
            'transmission' => 'Tự động',
            'fuel' => 'Xăng',
            'license_plate' => '51K-88888',
            'price_per_day' => 800000,
            'status' => 'available',
            'description' => 'Crossover tiện lợi',
        ]);

        $contract = RentalContract::create([
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'total_amount' => 1600000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($customer)->postJson('/chatbot/send', [
            'message' => 'đơn thuê của tôi',
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $this->assertStringContainsString('Kia Seltos 2024', $reply);
        $this->assertTrue(
            str_contains($reply, '/customer/rentals') || str_contains($reply, "/customer/rentals/{$contract->id}")
        );
    }
}
