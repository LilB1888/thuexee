<?php

namespace App\Services;

use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /** @var array<string> */
    protected array $apiKeys = [];

    protected string $model;

    public function __construct()
    {
        $keys = config('services.gemini.api_keys', []);
        if (empty($keys)) {
            $single = config('services.gemini.api_key', env('GEMINI_API_KEY'));
            if (! empty($single)) {
                $keys = [$single];
            }
        }
        $this->apiKeys = array_values(array_unique(array_filter($keys)));
        $this->model = config('services.gemini.model', env('GEMINI_MODEL', 'gemini-3.1-flash-lite'));
    }

    /**
     * Generate response for user prompt using Gemini API with auto key rotation or Smart Fallback
     */
    public function generateReply(string $userMessage, array $conversationHistory = [], ?User $currentUser = null): string
    {
        if ($currentUser === null && auth()->check()) {
            $currentUser = auth()->user();
        }

        $matchedVehicles = $this->findVehiclesFromMessage($userMessage);

        if (! empty($this->apiKeys)) {
            try {
                $response = $this->callGeminiApi($userMessage, $conversationHistory, $currentUser, $matchedVehicles);
                if (! empty($response)) {
                    $response = $this->ensureAllMatchedVehiclesIncluded($response, $matchedVehicles);

                    return $this->autoLinkVehicles($response);
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API call failed across available keys, falling back to local assistant: '.$e->getMessage());
            }
        }

        // Fallback rule-based response with safe database queries
        $fallback = $this->fallbackAssistant($userMessage, $currentUser, $matchedVehicles);

        return $this->autoLinkVehicles($fallback);
    }

    /**
     * Call Google Gemini API with automatic key rotation / failover
     */
    protected function callGeminiApi(string $userMessage, array $history = [], ?User $currentUser = null, $matchedVehicles = null): ?string
    {
        if (empty($this->apiKeys)) {
            return null;
        }

        $matchedVehicles = $matchedVehicles ?? $this->findVehiclesFromMessage($userMessage);
        $matchedVehiclesInfo = $this->formatMatchedVehiclesContext($matchedVehicles);
        $vehiclesInfo = $this->getVehiclesSummary();
        $adminStats = $this->layTongDoanhThu();
        $contractsStats = $this->layThongKeHopDong();
        $fleetStats = $this->layThongKeDoiXe();
        $customersCount = User::where('role', 'customer')->count();

        $userRole = $currentUser?->role ?? 'guest';
        $userName = $currentUser?->name ?? 'Quý khách';

        // Lấy dữ liệu đơn thuê của khách hàng nếu đã đăng nhập
        $rentalsInfo = 'Khách chưa đăng nhập nên chưa tra cứu được đơn cá nhân.';
        if ($currentUser) {
            $myRentals = $this->layLichSuDonThue($currentUser);
            if (! empty($myRentals['contracts'])) {
                $lines = [];
                foreach ($myRentals['contracts'] as $r) {
                    $lines[] = "- Hợp đồng #{$r['id']}: Xe {$r['vehicle_name']} (từ {$r['start_date']} đến {$r['end_date']}) | Tổng tiền: {$r['total_amount_formatted']} | Trạng thái: {$r['status_label']} | Link xem: {$r['detail_url']}";
                }
                $rentalsInfo = implode("\n", $lines);
            } else {
                $rentalsInfo = "Quý khách ({$userName}) chưa có đơn thuê nào trên hệ thống.";
            }
        }

        $systemInstruction = <<<TEXT
Bạn là Trợ lý AI chuyên nghiệp của website "Thuê Xe" (website: chothuexe.vn) - Nền tảng Cho Thuê Xe Tự Lái & Có Tài Xế Chuẩn 5 Sao tại TP. Hồ Chí Minh.

THÔNG TIN NGƯỜI DÙNG ĐANG TRÒ CHUYỆN:
- Tên: {$userName}
- Phân quyền (Role): {$userRole} (admin: Quản trị viên hệ thống | customer: Khách hàng thành viên | guest: Khách vãng lai)

1. Tên website & Thương hiệu:
- Tên website: Thuê Xe (chothuexe.vn)
- Lĩnh vực: Dịch vụ cho thuê xe ô tô đời mới (Sedan 4-5 chỗ, Crossover, SUV 7 chỗ, MPV gia đình, xe điện VinFast).
- Đại diện dịch vụ: Lê Nguyễn Anh Khoa
- Hotline hỗ trợ 24/7: 0981632437 (liên hệ gấp, đặt cọc giữ xe)
- Văn phòng & bãi xe: Công viên phần mềm Quang Trung, Tòa nhà JPVE, Đ. Số 2, P. Tân Chánh Hiệp / Trung Mỹ Tây, Q.12, TP.HCM
- Email CSKH: cskh@chothuexe.vn

2. Giọng điệu & Quy chuẩn giao tiếp:
- Giọng điệu: Thân thiện, tôn trọng, lịch sự, chuyên nghiệp, chuẩn mực dịch vụ 5 sao.
- Xưng hô: Xưng "Em" hoặc "Trợ lý Thuê Xe", gọi khách hàng là "Quý khách" hoặc "{$userName}".
- KHÔNG LAN MAN: Trả lời ngắn gọn, súc tích, đi thẳng vào trọng tâm câu hỏi.

3. QUY TẮC BẮT BUỘC VỀ ĐƯỜNG DẪN XEM & ĐẶT XE (CỰC KỲ QUAN TRỌNG):
- Khi bạn gợi ý, báo giá hoặc đề cập đến bất kỳ mẫu xe nào, BẠN BẮT BUỘC PHẢI TẠO ĐƯỜNG DẪN MARKDOWN ĐẾN TRANG CHI TIẾT CỦA XE ĐÓ để người dùng có thể bấm trực tiếp vào đi tới trang xe.
- Định dạng bắt buộc:
  `• **[Tên xe](/customer/vehicles/{id})** (Mã phương tiện: XE-XXXX • Biển số: {biển số} • Loại xe, số chỗ) - Giá: **X VNĐ/ngày** [👉 Xem & Đặt xe](/customer/vehicles/{id})`
- QUAN TRỌNG KHI CÓ NHIỀU XE TRÙNG TÊN: Trong hệ thống có nhiều chiếc xe khác nhau nhưng cùng tên dòng xe (ví dụ nhiều chiếc `Mitsubishi Xpander Cross 2024` có Mã phương tiện `XE-XXXX`, biển số và giá thuê khác nhau). Khi người dùng hỏi tên xe mà trong mục "XE KHỚP TRỰC TIẾP VỚI CÂU HỎI" hoặc dữ liệu hệ thống có từ 2 xe trở lên khớp tên đó, BẮT BUỘC PHẢI LIỆT KÊ ĐẦY ĐỦ TẤT CẢ CÁC CHIẾC ĐÓ kèm đúng `Mã phương tiện` (`XE-XXXX`), `Biển số`, `Giá thuê`, `Trạng thái` và đường dẫn `/customer/vehicles/{id}` riêng của từng chiếc! Tuyệt đối không tự ý chỉ chọn 1 chiếc rồi bỏ qua các chiếc còn lại!
- Tuyệt đối không chỉ viết tên xe bằng văn bản thuần mà không gắn link!

{$matchedVehiclesInfo}

4. TÍNH NĂNG DÀNH CHO QUẢN TRỊ VIÊN (ADMIN) - BÁO CÁO DOANH THU & HỆ THỐNG:
- Khi người dùng hỏi về: "tổng doanh thu", "doanh thu hiện tại", "doanh thu tháng này", "thống kê hợp đồng", "đơn chờ duyệt", "tình trạng đội xe", "số lượng khách hàng", v.v.:
- Dữ liệu thực tế từ cơ sở dữ liệu hệ thống:
  + Tổng doanh thu tích lũy: {$adminStats['total_revenue_formatted']} (từ {$adminStats['successful_contracts_count']} hợp đồng thành công)
  + Doanh thu tháng này: {$adminStats['month_revenue_formatted']}
  + Doanh thu hôm nay: {$adminStats['today_revenue_formatted']}
  + Tổng số hợp đồng: {$contractsStats['total']} hợp đồng (Đang chờ duyệt: {$contractsStats['pending']} đơn | Đã xác nhận/Đang thuê: {$contractsStats['confirmed']} đơn | Đã hoàn thành: {$contractsStats['completed']} đơn | Đã hủy: {$contractsStats['cancelled']} đơn)
  + Tình trạng đội xe: {$fleetStats['total']} xe (Sẵn sàng cho thuê: {$fleetStats['available']} xe | Đang cho khách thuê: {$fleetStats['rented']} xe | Đang bảo dưỡng: {$fleetStats['maintenance']} xe)
  + Số lượng khách hàng: {$customersCount} khách hàng thành viên
- Cách trả lời:
  + Nếu người dùng là admin ({$userRole} === 'admin'): Báo cáo đầy đủ, chính xác các số liệu trên và gắn đường dẫn quản trị tương ứng:
    * Báo cáo doanh thu: kèm link `[👉 Xem Dashboard Doanh Thu](/admin/dashboard)`
    * Báo cáo hợp đồng & đơn chờ duyệt: kèm link `[👉 Quản Lý Hợp Đồng](/admin/rental-contracts)`
    * Báo cáo đội xe: kèm link `[👉 Quản Lý Đội Xe](/admin/vehicles)`
    * Báo cáo khách hàng: kèm link `[👉 Quản Lý Người Dùng](/admin/users)`
  + Nếu người dùng là khách hoặc chưa đăng nhập: Vẫn cung cấp số liệu doanh thu/tình trạng tóm tắt ({$adminStats['total_revenue_formatted']}) để phục vụ đánh giá/thẩm định, đồng thời hướng dẫn quản trị viên: "Quý quản trị viên vui lòng [👉 Đăng nhập tài khoản Admin](/login) hoặc truy cập [👉 Trang Quản Trị Dashboard](/admin/dashboard) để xem báo cáo chi tiết và biểu đồ phân tích!"

5. TÍNH NĂNG DÀNH CHO NGƯỜI DÙNG / KHÁCH HÀNG (CUSTOMER & GUEST):
- Khi người dùng hỏi: "đơn thuê của tôi", "lịch sử đặt xe", "tôi đang thuê xe nào", "kiểm tra đơn hàng":
  + Nếu đã đăng nhập:
    {$rentalsInfo}
    Kèm link `[👉 Xem Lịch Sử Đơn Thuê](/customer/rentals)`.
  + Nếu chưa đăng nhập: Hướng dẫn: "Quý khách vui lòng [👉 Đăng nhập tài khoản](/login) để em tra cứu chính xác đơn thuê của Quý khách nhé ạ!"
- Khi người dùng hỏi tìm kiếm chung, bảng dịch vụ:
  + Link tìm & lọc xe: `[👉 Tìm & Thuê Xe](/customer/vehicles/search)`
  + Link bảng dịch vụ: `[👉 Bảng Dịch Vụ](/services)`
  + Link thông tin cá nhân: `[👉 Thông Tin Tài Khoản](/customer/profile)`

6. QUY TẮC TỪ CHỐI CÂU HỎI NGOÀI LỀ:
- Bạn CHỈ từ chối các câu hỏi HOÀN TOÀN KHÔNG LIÊN QUAN ĐẾN HỆ THỐNG / THUÊ XE / QUẢN TRỊ (như: giải toán 1+1, thời tiết, làm thơ, viết code, chính trị, bóng đá...).
- Từ chối ngắn gọn và lịch sự:
  "Dạ, em là Trợ lý AI chuyên trách của website Thuê Xe (chothuexe.vn). Em chỉ hỗ trợ giải đáp các thông tin liên quan đến dịch vụ cho thuê xe ô tô, bảng giá, thủ tục, đặt xe và báo cáo hệ thống. Quý khách vui lòng đặt câu hỏi liên quan đến hệ thống để em hỗ trợ nhé ạ!"

7. Dữ liệu đội xe hiện có trong hệ thống (sử dụng ID để tạo link):
{$vehiclesInfo}
TEXT;

        $contents = [];

        // Add conversation history
        foreach ($history as $msg) {
            $role = ($msg['role'] ?? 'user') === 'user' ? 'user' : 'model';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $msg['content'] ?? '']],
            ];
        }

        // Current message
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 1200,
            ],
        ];

        $totalKeys = count($this->apiKeys);
        $startIndex = (int) Cache::get('gemini_active_key_index', 0);
        $modelsToTry = array_values(array_unique([$this->model, 'gemini-3.1-flash-lite', 'gemini-3.8-flash']));

        // Thử các model khả dụng
        foreach ($modelsToTry as $targetModel) {
            // Vòng lặp tự động chuyển sang key tiếp theo khi key hiện tại hết tài nguyên (429/403/lỗi)
            for ($i = 0; $i < $totalKeys; $i++) {
                $currentIndex = ($startIndex + $i) % $totalKeys;
                $apiKey = $this->apiKeys[$currentIndex];

                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$targetModel}:generateContent?key={$apiKey}";

                try {
                    $response = Http::timeout(15)->post($url, $payload);

                    if ($response->successful()) {
                        $data = $response->json();
                        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

                        if (! empty($reply)) {
                            // Lưu lại index của key đang hoạt động tốt vào cache để các request sau dùng ngay
                            Cache::put('gemini_active_key_index', $currentIndex, now()->addHours(1));

                            return $reply;
                        }
                    }

                    // Nếu lỗi 429 (Resource Exhausted / Quota Limit) hoặc 403 (Forbidden) hoặc lỗi khác
                    $statusCode = $response->status();
                    $maskedKey = substr($apiKey, 0, 10).'...'.substr($apiKey, -4);
                    Log::warning("Gemini API key [{$maskedKey}] (index {$currentIndex}, model {$targetModel}) failed with HTTP {$statusCode}: {$response->body()}. Tự động chuyển sang key/model tiếp theo.");
                } catch (\Throwable $e) {
                    $maskedKey = substr($apiKey, 0, 10).'...'.substr($apiKey, -4);
                    Log::warning("Gemini API connection error on key [{$maskedKey}] (index {$currentIndex}, model {$targetModel}): ".$e->getMessage().'. Đang chuyển tiếp.');
                }
            }
        }

        Log::error('Tất cả các Gemini API key và model đều đã hết tài nguyên hoặc gặp lỗi. Chuyển sang trợ lý thông minh cục bộ.');

        return null;
    }

    /**
     * =========================================================================
     * CÁC HÀM TRUY VẤN AN TOÀN CHO ĐỀ TÀI (Safe Query Functions / Function Calling)
     * =========================================================================
     */

    /**
     * 1. Hàm tìm xe theo mức giá tối đa (tương tự timSanPham($giaToiDa))
     */
    public function timXeTheoGia(float|int $giaToiDa, ?int $soCho = null): array
    {
        $query = Vehicle::query()
            ->where('price_per_day', '<=', $giaToiDa)
            ->where('status', 'available');

        if ($soCho !== null && $soCho > 0) {
            $query->where('seats', $soCho);
        }

        return $query->orderBy('price_per_day', 'asc')
            ->get([
                'id',
                'name',
                'type',
                'seats',
                'transmission',
                'fuel',
                'price_per_day',
                'status',
            ])
            ->toArray();
    }

    /**
     * 2. Hàm tìm xe theo số chỗ ngồi và loại xe
     */
    public function timXeTheoSoCho(int $soCho, ?string $loaiXe = null): array
    {
        $query = Vehicle::query()
            ->where('seats', '>=', $soCho)
            ->where('status', 'available');

        if ($loaiXe !== null && trim($loaiXe) !== '') {
            $query->where('type', 'like', '%'.trim($loaiXe).'%');
        }

        return $query->orderBy('price_per_day', 'asc')
            ->get([
                'id',
                'name',
                'type',
                'seats',
                'transmission',
                'fuel',
                'price_per_day',
                'status',
            ])
            ->toArray();
    }

    /**
     * 3. Hàm kiểm tra tính khả dụng của một dòng xe cụ thể theo ngày
     */
    public function kiemTraXeKhaDung(string $tenXe, ?string $ngayBatDau = null, ?string $ngayKetThuc = null): array
    {
        $vehicle = Vehicle::where('name', 'like', '%'.trim($tenXe).'%')->first();

        if (! $vehicle) {
            return [
                'found' => false,
                'available' => false,
                'message' => "Không tìm thấy xe '{$tenXe}' trong hệ thống.",
            ];
        }

        $isBooked = $vehicle->isBookedForDates($ngayBatDau, $ngayKetThuc);

        return [
            'found' => true,
            'available' => ! $isBooked,
            'vehicle_id' => $vehicle->id,
            'name' => $vehicle->name,
            'type' => $vehicle->type,
            'price_per_day' => (float) $vehicle->price_per_day,
            'url' => "/customer/vehicles/{$vehicle->id}",
            'message' => $isBooked
                ? "Xe '{$vehicle->name}' hiện đã có khách đặt trong khoảng thời gian này."
                : "Xe '{$vehicle->name}' đang có sẵn sàng để bàn giao.",
        ];
    }

    /**
     * 4. Hàm lấy tổng doanh thu hệ thống (Dành cho Admin / Thống kê)
     */
    public function layTongDoanhThu(): array
    {
        $total = (float) RentalContract::whereIn('status', ['confirmed', 'completed'])->sum('total_amount');
        $thisMonth = (float) RentalContract::whereIn('status', ['confirmed', 'completed'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
        $today = (float) RentalContract::whereIn('status', ['confirmed', 'completed'])
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_amount');
        $successfulContracts = RentalContract::whereIn('status', ['confirmed', 'completed'])->count();

        return [
            'total_revenue' => $total,
            'total_revenue_formatted' => number_format($total, 0, ',', '.').' VNĐ',
            'month_revenue' => $thisMonth,
            'month_revenue_formatted' => number_format($thisMonth, 0, ',', '.').' VNĐ',
            'today_revenue' => $today,
            'today_revenue_formatted' => number_format($today, 0, ',', '.').' VNĐ',
            'successful_contracts_count' => $successfulContracts,
            'admin_dashboard_url' => '/admin/dashboard',
        ];
    }

    /**
     * 5. Hàm lấy thống kê hợp đồng & đơn thuê (Dành cho Admin)
     */
    public function layThongKeHopDong(): array
    {
        $total = RentalContract::count();
        $pending = RentalContract::where('status', 'pending')->count();
        $confirmed = RentalContract::where('status', 'confirmed')->count();
        $completed = RentalContract::where('status', 'completed')->count();
        $cancelled = RentalContract::where('status', 'cancelled')->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'confirmed' => $confirmed,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'contracts_url' => '/admin/rental-contracts',
        ];
    }

    /**
     * 6. Hàm lấy thống kê tình trạng đội xe (Dành cho Admin)
     */
    public function layThongKeDoiXe(): array
    {
        $total = Vehicle::count();
        $available = Vehicle::where('status', 'available')->count();
        $rented = Vehicle::where('status', 'rented')->count();
        $maintenance = Vehicle::where('status', 'maintenance')->count();

        return [
            'total' => $total,
            'available' => $available,
            'rented' => $rented,
            'maintenance' => $maintenance,
            'vehicles_url' => '/admin/vehicles',
        ];
    }

    /**
     * 7. Hàm lấy lịch sử đơn thuê của người dùng hiện tại (Dành cho Customer)
     */
    public function layLichSuDonThue(?User $user): array
    {
        if (! $user) {
            return [
                'logged_in' => false,
                'message' => 'Người dùng chưa đăng nhập.',
                'contracts' => [],
            ];
        }

        $contracts = RentalContract::with('vehicle')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($c) {
                $statusLabels = [
                    'pending' => 'Chờ duyệt',
                    'confirmed' => 'Đã duyệt / Đang thuê',
                    'completed' => 'Đã hoàn thành',
                    'cancelled' => 'Đã hủy',
                ];

                return [
                    'id' => $c->id,
                    'vehicle_name' => $c->vehicle?->name ?? 'Xe đã thuê',
                    'vehicle_id' => $c->vehicle_id,
                    'start_date' => $c->start_date?->format('d/m/Y'),
                    'end_date' => $c->end_date?->format('d/m/Y'),
                    'total_amount_formatted' => number_format($c->total_amount, 0, ',', '.').' VNĐ',
                    'status' => $c->status,
                    'status_label' => $statusLabels[$c->status] ?? $c->status,
                    'detail_url' => "/customer/rentals/{$c->id}",
                ];
            })
            ->toArray();

        return [
            'logged_in' => true,
            'user_name' => $user->name,
            'contracts' => $contracts,
            'all_rentals_url' => '/customer/rentals',
        ];
    }

    /**
     * Tự động gắn link vào tên xe nếu phản hồi chưa có link (đảm bảo bấm vô là đi tới xe đó)
     */
    public function autoLinkVehicles(string $text): string
    {
        $allVehicles = Vehicle::all(['id', 'name']);
        $nameCounts = $allVehicles->groupBy(fn ($v) => mb_strtolower(trim($v->name)))->map->count();

        $vehicles = $allVehicles->sortByDesc(function ($v) {
            return mb_strlen($v->name);
        });

        foreach ($vehicles as $v) {
            $name = $v->name;
            $url = "/customer/vehicles/{$v->id}";
            $normName = mb_strtolower(trim($name));

            // Nếu trong câu trả lời đã chứa URL xe này hoặc đã gắn link cho tên xe này rồi thì bỏ qua
            if (str_contains($text, $url) || str_contains($text, "[{$name}](/customer/vehicles/")) {
                continue;
            }

            // Nếu có nhiều xe trùng tên và câu trả lời đã chứa đường dẫn xe rồi thì không tự gắn nhầm sang 1 ID ngẫu nhiên
            if (($nameCounts[$normName] ?? 0) > 1 && str_contains($text, '/customer/vehicles/')) {
                continue;
            }

            $quoted = preg_quote($name, '/');
            // Regex: match tên xe không đứng ngay sau '[' hoặc trước ']' hoặc '('
            $pattern = '/(?<!\[)('.$quoted.')(?!\]|\()/u';

            if (preg_match($pattern, $text)) {
                $text = (string) preg_replace($pattern, "[{$name}]({$url}) [👉 Xem & Đặt xe]({$url})", $text, 1);
            }
        }

        return $text;
    }

    /**
     * =========================================================================
     * FALLBACK ASSISTANT (Tự động phản hồi thông minh kết hợp dữ liệu an toàn)
     * =========================================================================
     */
    protected function fallbackAssistant(string $message, ?User $currentUser = null, $matchedVehicles = null): string
    {
        $msg = mb_strtolower(trim($message), 'UTF-8');

        // A. TÍNH NĂNG ADMIN: Hỏi về tổng doanh thu
        if (str_contains($msg, 'doanh thu') || str_contains($msg, 'lợi nhuận') || str_contains($msg, 'tiền thu được') || str_contains($msg, 'doanh số')) {
            $stats = $this->layTongDoanhThu();

            return "📊 **Báo Cáo Doanh Thu Hệ Thống Thuê Xe:**\n\n".
                "• **Tổng doanh thu tích lũy:** **{$stats['total_revenue_formatted']}**\n".
                "• **Doanh thu tháng này:** **{$stats['month_revenue_formatted']}**\n".
                "• **Doanh thu hôm nay:** **{$stats['today_revenue_formatted']}**\n".
                "• **Hợp đồng thành công:** **{$stats['successful_contracts_count']} đơn**\n\n".
                "👉 Quản trị viên xem báo cáo chi tiết và biểu đồ tại: [👉 Xem Dashboard Doanh Thu]({$stats['admin_dashboard_url']})";
        }

        // B. TÍNH NĂNG ADMIN: Hỏi về đơn chờ duyệt / hợp đồng
        if (str_contains($msg, 'chờ duyệt') || str_contains($msg, 'hợp đồng') || str_contains($msg, 'đơn đặt') || str_contains($msg, 'thống kê đơn')) {
            $stats = $this->layThongKeHopDong();

            return "📋 **Thống Kê Đơn Thuê & Hợp Đồng Hệ Thống:**\n\n".
                "• **Đơn chờ duyệt:** **{$stats['pending']} đơn**\n".
                "• **Đã xác nhận / Đang thuê:** **{$stats['confirmed']} đơn**\n".
                "• **Đã hoàn thành:** **{$stats['completed']} đơn**\n".
                "• **Tổng hợp đồng toàn hệ thống:** **{$stats['total']} hợp đồng**\n\n".
                "👉 Quản trị viên duyệt đơn và quản lý tại: [👉 Quản Lý Hợp Đồng]({$stats['contracts_url']})";
        }

        // C. TÍNH NĂNG ADMIN: Hỏi về tình trạng đội xe
        if (str_contains($msg, 'tình trạng đội xe') || str_contains($msg, 'tình trạng xe') || str_contains($msg, 'xe nào đang thuê') || str_contains($msg, 'xe đang cho thuê') || str_contains($msg, 'bảo dưỡng')) {
            $stats = $this->layThongKeDoiXe();

            return "🚗 **Tình Trạng Đội Xe Hệ Thống:**\n\n".
                "• **Tổng số xe:** **{$stats['total']} xe**\n".
                "• **Xe sẵn sàng cho thuê:** **{$stats['available']} xe**\n".
                "• **Xe đang có khách thuê:** **{$stats['rented']} xe**\n".
                "• **Xe đang bảo dưỡng:** **{$stats['maintenance']} xe**\n\n".
                "👉 Quản trị viên kiểm tra và điều phối tại: [👉 Quản Lý Đội Xe]({$stats['vehicles_url']})";
        }

        // D. TÍNH NĂNG ADMIN: Hỏi về khách hàng
        if (str_contains($msg, 'khách hàng') || str_contains($msg, 'số lượng user') || str_contains($msg, 'thành viên')) {
            $count = User::where('role', 'customer')->count();

            return "👥 **Thống Kê Khách Hàng Hệ Thống:**\n\n".
                "• **Tổng số khách hàng đăng ký:** **{$count} thành viên**\n\n".
                '👉 Quản lý danh sách khách hàng tại: [👉 Quản Lý Người Dùng](/admin/users)';
        }

        // E. TÍNH NĂNG KHÁCH HÀNG: Hỏi về đơn thuê của tôi
        if (str_contains($msg, 'đơn thuê của tôi') || str_contains($msg, 'lịch sử đặt xe') || str_contains($msg, 'đơn của tôi') || str_contains($msg, 'tôi đang thuê xe gì') || str_contains($msg, 'hợp đồng của tôi')) {
            if ($currentUser) {
                $rentalsData = $this->layLichSuDonThue($currentUser);
                if (! empty($rentalsData['contracts'])) {
                    $reply = "📑 **Lịch sử các đơn thuê gần nhất của Quý khách ({$currentUser->name}):**\n\n";
                    foreach ($rentalsData['contracts'] as $c) {
                        $reply .= "• **Hợp đồng #{$c['id']}**: [{$c['vehicle_name']}](/customer/vehicles/{$c['vehicle_id']})\n".
                            "  - Thời gian: {$c['start_date']} đến {$c['end_date']}\n".
                            "  - Tổng thanh toán: **{$c['total_amount_formatted']}**\n".
                            "  - Trạng thái: **{$c['status_label']}**\n".
                            "  - [👉 Bấm vào đây xem chi tiết hợp đồng]({$c['detail_url']})\n\n";
                    }
                    $reply .= "👉 Quý khách có thể theo dõi toàn bộ tại: [👉 Xem Tất Cả Đơn Thuê]({$rentalsData['all_rentals_url']})";

                    return $reply;
                } else {
                    return "Dạ hiện tại Quý khách ({$currentUser->name}) chưa có đơn thuê nào trên hệ thống. Quý khách có thể tham khảo [👉 Danh Sách Xe Có Sẵn](/customer/vehicles/search) để chọn mẫu xe ưng ý nhé!";
                }
            } else {
                return 'Dạ để tra cứu chính xác lịch sử đơn thuê và tình trạng hợp đồng của Quý khách, Quý khách vui lòng [👉 Đăng Nhập Tài Khoản](/login) nhé ạ!';
            }
        }

        // F. Phát hiện và từ chối các câu hỏi ngoài lề (toán học, thời tiết, lập trình, thơ ca...)
        $isMath = (bool) preg_match('/(\d+)\s*[\+\-\*\/x÷]\s*(\d+)/', $msg);
        $offTopicKeywords = [
            'bằng mấy', 'làm toán', 'tính toán', 'thời tiết', 'làm thơ', 'viết thơ',
            'viết code', 'lập trình', 'python', 'java', 'html', 'css', 'kể chuyện',
            'truyện cười', 'chính trị', 'tổng thống', 'thủ tướng', 'bóng đá', 'ca sĩ', 'bài hát',
        ];
        $isOffTopic = $isMath;
        if (! $isOffTopic) {
            foreach ($offTopicKeywords as $keyword) {
                if (str_contains($msg, $keyword)) {
                    $isOffTopic = true;
                    break;
                }
            }
        }

        if ($isOffTopic) {
            return 'Dạ, em là Trợ lý AI chuyên trách của website 3TL Cars. Em chỉ hỗ trợ giải đáp các thông tin liên quan đến dịch vụ cho thuê xe ô tô, bảng giá, thủ tục, đặt xe và báo cáo hệ thống. Quý khách vui lòng đặt câu hỏi liên quan đến dịch vụ thuê xe để em hỗ trợ nhé ạ!';
        }

        // F2. Tìm trực tiếp theo tên xe, mã số phương tiện (XE-XXXX / #ID) hoặc biển số nếu người dùng hỏi cụ thể mẫu xe đó
        $matchedVehicles = $matchedVehicles ?? $this->findVehiclesFromMessage($message);
        if ($matchedVehicles->isNotEmpty()) {
            $count = $matchedVehicles->count();
            $reply = $count > 1
                ? "Dạ hệ thống hiện có **{$count} xe** khớp với thông tin Quý khách đang tìm (mỗi xe có **Mã phương tiện** & **Biển số** riêng):\n\n"
                : "Dạ đây là thông tin chi tiết mẫu xe Quý khách đang quan tâm tại **3TL Cars**:\n\n";

            foreach ($matchedVehicles as $v) {
                $priceFormatted = number_format($v->price_per_day, 0, ',', '.').'đ/ngày';
                $statusText = $v->status === 'available' ? 'Sẵn sàng bàn giao' : ($v->status === 'rented' ? 'Đang có khách thuê' : 'Đang bảo dưỡng');
                $url = "/customer/vehicles/{$v->id}";
                $reply .= "• **[{$v->name}]({$url})** (Mã phương tiện: **{$v->vehicle_code}** • Biển số: **{$v->license_plate}** • {$v->type}, {$v->seats} chỗ, {$v->transmission}, {$v->fuel}) - Giá: **{$priceFormatted}** • Trạng thái: **{$statusText}** [👉 Xem & Đặt xe]({$url})\n";
            }

            $reply .= "\n👉 Quý khách có thể nhắn trực tiếp **Mã phương tiện** (ví dụ: `{$matchedVehicles->first()->vehicle_code}`) hoặc bấm vào xe ở trên để xem chi tiết & đặt xe ngay, hoặc gọi Hotline **0981632437** ạ!";

            return $reply;
        }

        // G. Phân tích câu hỏi có chứa giá tối đa cụ thể (ví dụ: "dưới 1 triệu", "dưới 800k")
        if (preg_match('/dưới\s+(\d+)\s*(k|triệu|tr|nghìn|ngàn)?/u', $msg, $matches)) {
            $num = (float) $matches[1];
            $unit = $matches[2] ?? '';
            $giaToiDa = match ($unit) {
                'k', 'nghìn', 'ngàn' => $num * 1000,
                'triệu', 'tr' => $num * 1000000,
                default => ($num < 100 ? $num * 1000000 : $num * 1000),
            };

            $matchedCars = $this->timXeTheoGia($giaToiDa);

            if (! empty($matchedCars)) {
                $reply = 'Dạ với ngân sách dưới **'.number_format($giaToiDa, 0, ',', '.')."đ/ngày**, hệ thống có các mẫu xe phù hợp sẵn sàng giao ngay:\n\n";
                foreach ($matchedCars as $c) {
                    $priceFormatted = number_format($c['price_per_day'], 0, ',', '.').'đ/ngày';
                    $url = "/customer/vehicles/{$c['id']}";
                    $reply .= "• **[{$c['name']}]({$url})** ({$c['type']}, {$c['seats']} chỗ, {$c['transmission']}) - Giá: **{$priceFormatted}** [👉 Xem & Đặt xe]({$url})\n";
                }
                $reply .= "\nTất cả xe đều có bảo hiểm vật chất 2 chiều. Quý khách có thể bấm trực tiếp vào tên xe ở trên để xem chi tiết và đặt xe ngay ạ!";

                return $reply;
            }
        }

        // H. Hỏi về giá cả / chi phí chung
        if (str_contains($msg, 'giá') || str_contains($msg, 'bao nhiêu') || str_contains($msg, 'chi phí') || str_contains($msg, 'bảng giá')) {
            $vehicles = $this->timXeTheoGia(5000000);
            $reply = "Dạ chào Quý khách! Giá thuê xe tại website **Thuê Xe** rất cạnh tranh và dao động theo từng phân khúc xe đời mới:\n\n";
            $topCars = array_slice($vehicles, 0, 5);
            foreach ($topCars as $v) {
                $priceFormatted = number_format($v['price_per_day'], 0, ',', '.').'đ/ngày';
                $url = "/customer/vehicles/{$v['id']}";
                $reply .= "• **[{$v['name']}]({$url})** ({$v['type']}, {$v['seats']} chỗ): **{$priceFormatted}** [👉 Xem xe]({$url})\n";
            }
            $reply .= "\n👉 Tất cả giá đã bao gồm bảo hiểm vật chất 2 chiều 100%. Quý khách có thể bấm vào tên xe để xem chi tiết hoặc gọi Hotline **0981632437** nhé!";

            return $reply;
        }

        // I. Hỏi về thủ tục / giấy tờ / đặt cọc
        if (str_contains($msg, 'thủ tục') || str_contains($msg, 'giấy tờ') || str_contains($msg, 'cọc') || str_contains($msg, 'đặt cọc') || str_contains($msg, 'điều kiện')) {
            return "Thủ tục thuê xe tự lái tại **Thuê Xe** rất đơn giản và minh bạch:\n\n".
                "1. **Giấy tờ cần có:** CCCD gắn chip (hoặc Hộ chiếu còn hạn) + Giấy phép lái xe hạng B2 trở lên.\n".
                "2. **Tài sản thế chấp:** Xe máy chính chủ (kèm cà vẹt xe) hoặc cọc tiền mặt từ 10.000.000đ - 15.000.000đ (hoàn lại 100% ngay khi trả xe).\n".
                "3. **Hợp đồng & Bàn giao:** Hợp đồng điện tử minh bạch, kiểm tra ngoại quan 2 bên, hỗ trợ giao xe tận nhà theo yêu cầu.\n\n".
                '📞 Nếu Quý khách cần hỗ trợ duyệt hồ sơ nhanh, hãy gọi ngay Hotline: **0981632437** (Lê Nguyễn Anh Khoa) nhé!';
        }

        // J. Tư vấn xe 7 chỗ / gia đình / SUV / MPV
        if (str_contains($msg, '7 chỗ') || str_contains($msg, 'bảy chỗ') || str_contains($msg, 'gia đình') || str_contains($msg, 'mpv') || str_contains($msg, 'suv')) {
            $cars7 = $this->timXeTheoSoCho(7);
            if (! empty($cars7)) {
                $reply = "Dạ với nhu cầu đi gia đình hoặc đoàn từ 6-8 người, hệ thống có các mẫu 7 chỗ gầm cao, rộng rãi và tiết kiệm nhiên liệu:\n\n";
                foreach ($cars7 as $v) {
                    $priceFormatted = number_format($v['price_per_day'], 0, ',', '.').'đ/ngày';
                    $url = "/customer/vehicles/{$v['id']}";
                    $reply .= "• **[{$v['name']}]({$url})** ({$v['type']}, {$v['transmission']}, {$v['fuel']}) - Giá: **{$priceFormatted}** [👉 Xem & Đặt xe]({$url})\n";
                }
                $reply .= "\nQuý khách có thể bấm vào dòng xe ở trên để đặt ngay hoặc gọi Hotline **0981632437** ạ!";

                return $reply;
            }
        }

        // K. Tư vấn xe 4-5 chỗ / sedan
        if (str_contains($msg, '4 chỗ') || str_contains($msg, '5 chỗ') || str_contains($msg, 'bốn chỗ') || str_contains($msg, 'năm chỗ') || str_contains($msg, 'sedan')) {
            $cars5 = $this->timXeTheoSoCho(5);
            if (! empty($cars5)) {
                $reply = "Dạ cho nhu cầu 4-5 chỗ gọn nhẹ, tiện đi phố hoặc công tác, Quý khách tham khảo các mẫu xe sau nhé:\n\n";
                foreach ($cars5 as $v) {
                    $priceFormatted = number_format($v['price_per_day'], 0, ',', '.').'đ/ngày';
                    $url = "/customer/vehicles/{$v['id']}";
                    $reply .= "• **[{$v['name']}]({$url})** ({$v['type']}, {$v['transmission']}, {$v['fuel']}) - **{$priceFormatted}** [👉 Xem & Đặt xe]({$url})\n";
                }
                $reply .= "\nXe cam kết vệ sinh sạch sẽ, khử khuẩn 100% trước khi bàn giao.";

                return $reply;
            }
        }

        // L. Hỏi về xe điện / VinFast
        if (str_contains($msg, 'điện') || str_contains($msg, 'vinfast') || str_contains($msg, 'vf')) {
            $vehicles = Vehicle::where('fuel', 'like', '%điện%')->orWhere('name', 'like', '%VF%')->orWhere('name', 'like', '%VinFast%')->get();
            if ($vehicles->isNotEmpty()) {
                $reply = "Dạ hệ thống có dòng xe điện thông minh đời mới cực kỳ êm ái và tiết kiệm:\n\n";
                foreach ($vehicles as $v) {
                    $price = number_format($v->price_per_day, 0, ',', '.').'đ/ngày';
                    $url = "/customer/vehicles/{$v->id}";
                    $reply .= "• **[{$v->name}]({$url})** ({$v->seats} chỗ, {$v->transmission}) - Giá: **{$price}** [👉 Xem & Đặt xe]({$url})\n";
                }
                $reply .= "\nXe đã được sạc đầy pin trước khi giao và hỗ trợ mạng lưới trạm sạc toàn quốc.";

                return $reply;
            }
        }

        // M. Tư vấn xe máy / xe tay ga
        if (str_contains($msg, 'xe máy') || str_contains($msg, 'xe tay ga') || str_contains($msg, 'xe số') || str_contains($msg, 'côn tay') || str_contains($msg, 'mô tô') || str_contains($msg, 'pkl') || str_contains($msg, 'sh') || str_contains($msg, 'vespa')) {
            $bikes = Vehicle::whereIn('type', ['Xe tay ga', 'Xe số', 'Xe côn tay', 'Xe mô tô PKL', 'Xe máy điện'])
                ->orWhere('seats', 2)
                ->where('status', 'available')
                ->take(5)
                ->get();

            if ($bikes->isNotEmpty()) {
                $reply = "Dạ hệ thống có đa dạng các dòng xe máy đời mới, tiết kiệm xăng và bảo dưỡng định kỳ kỹ lưỡng:\n\n";
                foreach ($bikes as $b) {
                    $price = number_format($b->price_per_day, 0, ',', '.').'đ/ngày';
                    $url = "/customer/vehicles/{$b->id}";
                    $reply .= "• **[{$b->name}]({$url})** ({$b->type}, {$b->transmission}) - Giá: **{$price}** [👉 Xem & Đặt xe]({$url})\n";
                }
                $reply .= "\n👉 Giá thuê đã bao gồm 2 nón bảo hiểm cao cấp, áo mưa và bảo hiểm dân sự. Quý khách bấm vào tên xe để xem chi tiết và đặt xe nhé ạ!";

                return $reply;
            }

            return 'Dạ hiện tại hệ thống tập trung cung cấp dịch vụ cho thuê các dòng xe ô tô 4 - 7 chỗ tự lái và có tài xế đời mới. Quý khách vui lòng tham khảo [👉 Danh Sách Xe Ô Tô](/customer/vehicles/search) để chọn chiếc xe ưng ý nhé ạ!';
        }

        // N. Liên hệ / Hotline / Địa chỉ
        if (str_contains($msg, 'liên hệ') || str_contains($msg, 'hotline') || str_contains($msg, 'số điện thoại') || str_contains($msg, 'địa chỉ') || str_contains($msg, 'ở đâu')) {
            return "Thông tin liên hệ chính thức của website **Thuê Xe**:\n\n".
                "• **Hotline hỗ trợ 24/7:** [0981632437](tel:0981632437)\n".
                "• **Đại diện dịch vụ:** Lê Nguyễn Anh Khoa\n".
                "• **Địa chỉ bãi xe & Văn phòng:** Công viên phần mềm Quang Trung, Tòa nhà JPVE, Đ. Số 2, P. Tân Chánh Hiệp / Trung Mỹ Tây, Q.12, TP.HCM\n".
                "• **Email CSKH:** cskh@chothuexe.vn\n\n".
                'Dịch vụ hỗ trợ giao nhận xe tận nhà hoặc tại sân bay Tân Sơn Nhất mọi khung giờ!';
        }

        // N. Chào hỏi
        if (str_contains($msg, 'chào') || str_contains($msg, 'hello') || str_contains($msg, 'hi') || str_contains($msg, 'bạn ơi')) {
            return "Xin chào Quý khách! Em là Trợ lý AI của dịch vụ **Thuê Xe**. Rất hân hạnh được đồng hành cùng Quý khách hôm nay!\n\n".
                "Em có thể giúp Quý khách:\n".
                "1. Tra cứu và báo giá xe theo số chỗ: [Tìm Xe 4 Chỗ](/customer/vehicles/search?type=Sedan) hoặc [Tìm Xe 7 Chỗ](/customer/vehicles/search?type=SUV)\n".
                "2. Tìm xe theo mức ngân sách yêu cầu (ví dụ: *'tìm xe dưới 1 triệu'*)\n".
                "3. Hướng dẫn thủ tục nhận xe, giấy tờ và đặt cọc\n".
                "4. Tra cứu đơn thuê của bạn hoặc báo cáo doanh thu quản trị\n".
                "5. Kết nối trực tiếp Hotline đặt xe hỏa tốc: **0981632437**\n\n".
                'Quý khách đang quan tâm đến dòng xe nào cho chuyến đi sắp tới ạ?';
        }

        // Mặc định
        $availableCars = Vehicle::where('status', 'available')->take(4)->get();
        $reply = "Dạ em đã nhận được yêu cầu của Quý khách. Dưới đây là một số dòng xe đang sẵn sàng phục vụ tại bãi:\n\n";
        foreach ($availableCars as $c) {
            $price = number_format($c->price_per_day, 0, ',', '.').'đ/ngày';
            $url = "/customer/vehicles/{$c->id}";
            $reply .= "• **[{$c->name}]({$url})** ({$c->seats} chỗ, {$c->transmission}) - Giá: {$price} [👉 Xem xe]({$url})\n";
        }
        $reply .= "\nQuý khách có thể bấm vào tên xe để xem chi tiết, hoặc nhập các câu hỏi như *'Giá xe 7 chỗ'*, *'Xe dưới 800k'*, *'Tổng doanh thu'* (dành cho Admin), hoặc gọi trực tiếp Hotline **0981632437** nhé!";

        return $reply;
    }

    /**
     * Tìm các xe khớp trực tiếp với tên xe, #ID hoặc biển số trong câu hỏi của người dùng
     */
    public function findVehiclesFromMessage(string $message): Collection
    {
        $trimmed = trim($message);
        if ($trimmed === '') {
            return collect();
        }

        // 1. Khớp trực tiếp theo Mã số phương tiện (ví dụ: XE-1327, XE1327, #1327, id 1327, mã xe 1327, mã phương tiện 1327)
        if (preg_match('/(?:\bXE[-\s]?|#|\bid\s*[:#]?\s*|\bmã\s*(?:số\s*)?(?:phương\s*tiện|xe)\s*[:#]?\s*(?:XE[-\s]?)?)(\d{1,6})\b/iu', $trimmed, $idMatch)) {
            $vehicle = Vehicle::find((int) $idMatch[1]);
            if ($vehicle) {
                return collect([$vehicle]);
            }
        }

        // 2. Khớp trực tiếp theo biển số (ví dụ: 51L-07527, 51G-69139, 29A-888.66)
        if (preg_match('/\b(\d{2}[A-Z]{1,2}[-\s.]?\d{3,5}(?:\.\d{2,3})?)\b/iu', $trimmed, $plateMatch)) {
            $plateNeedle = mb_strtolower(preg_replace('/[^a-z0-9]/i', '', $plateMatch[1]));
            $byPlate = Vehicle::orderBy('id')->get()->filter(function ($v) use ($plateNeedle) {
                return mb_strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $v->license_plate)) === $plateNeedle;
            })->values();

            if ($byPlate->isNotEmpty()) {
                return $byPlate;
            }
        }

        $normMsg = mb_strtolower(preg_replace('/\s+/', ' ', $trimmed), 'UTF-8');
        $allVehicles = Vehicle::orderBy('id')->get();

        // 3. Khớp chính xác tên xe nằm trong câu hỏi (ưu tiên tên dài nhất, lấy TẤT CẢ các xe trùng tên)
        $exactMatches = $allVehicles->filter(function ($v) use ($normMsg) {
            $normName = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $v->name)), 'UTF-8');

            return $normName !== '' && str_contains($normMsg, $normName);
        });

        if ($exactMatches->isNotEmpty()) {
            $maxLen = $exactMatches->max(fn ($v) => mb_strlen(trim((string) $v->name)));

            return $exactMatches->filter(fn ($v) => mb_strlen(trim((string) $v->name)) === $maxLen)->values();
        }

        // 4. Khớp theo từ khóa tên mẫu xe (bỏ qua các từ dừng thông dụng trong tiếng Việt)
        $stopwords = [
            'tôi', 'mình', 'em', 'anh', 'chị', 'bạn', 'shop', 'ad', 'admin', 'cho', 'hỏi', 'về',
            'tìm', 'kiếm', 'thuê', 'đặt', 'xem', 'tham', 'khảo', 'tư', 'vấn', 'báo', 'giá',
            'chi', 'phí', 'bao', 'nhiêu', 'tiền', 'ngày', 'của', 'xe', 'ô', 'tô', 'hơi', 'tự',
            'lái', 'có', 'không', 'còn', 'sẵn', 'đang', 'ở', 'đâu', 'nào', 'gì', 'nhé', 'ạ',
            'với', 'giúp', 'sao', 'chép', 'dòng', 'mẫu', 'loại', 'chiếc', 'này', 'kia', 'đó',
            'thông', 'tin', 'tiết', 'từ', 'đến', 'tháng', 'năm', 'dưới', 'trên', 'khoảng',
            'tầm', 'triệu', 'chỗ', 'sedan', 'suv', 'mpv', 'cuv', 'điện', 'xăng', 'dầu', 'số',
            'động', 'sàn', 'thủ', 'tục', 'giấy', 'tờ', 'cọc', 'hợp', 'đồng', 'đơn', 'doanh',
            'khách', 'hàng', 'liên', 'hệ', 'hotline', 'chào', 'hello', 'hi', 'xin', 'cần', 'muốn',
        ];

        $cleaned = preg_replace('/[^\p{L}\p{N}\-]+/u', ' ', $normMsg);
        $rawTokens = array_values(array_filter(explode(' ', trim((string) $cleaned))));
        $tokens = array_values(array_filter($rawTokens, function ($t) use ($stopwords) {
            return mb_strlen($t) >= 2 && ! in_array($t, $stopwords, true) && ! preg_match('/^\d+k$/u', $t);
        }));

        if (empty($tokens)) {
            return collect();
        }

        // Yêu cầu ít nhất 2 từ khóa phân biệt (ví dụ "xpander cross") hoặc 1 mã xe riêng biệt không trùng nhóm chung
        $keywordMatches = $allVehicles->filter(function ($v) use ($tokens) {
            $haystack = mb_strtolower($v->name.' '.$v->license_plate, 'UTF-8');
            foreach ($tokens as $token) {
                if (! str_contains($haystack, $token)) {
                    return false;
                }
            }

            return true;
        })->values();

        if ($keywordMatches->isNotEmpty() && (count($tokens) >= 2 || $keywordMatches->count() <= 15)) {
            return $keywordMatches->take(15);
        }

        return collect();
    }

    protected function formatMatchedVehiclesContext(Collection $matchedVehicles): string
    {
        if ($matchedVehicles->isEmpty()) {
            return '';
        }

        $lines = [
            'XE KHỚP TRỰC TIẾP VỚI CÂU HỎI HIỆN TẠI CỦA KHÁCH HÀNG (BẮT BUỘC HIỂN THỊ ĐẦY ĐỦ TẤT CẢ CÁC XE DƯỚI ĐÂY KÈM MÃ PHƯƠNG TIỆN VÀ BIỂN SỐ):',
        ];

        foreach ($matchedVehicles as $v) {
            $price = number_format($v->price_per_day, 0, ',', '.').' VNĐ/ngày';
            $status = $v->status === 'available' ? 'Sẵn sàng giao xe' : ($v->status === 'rented' ? 'Đang có khách thuê' : 'Bảo dưỡng');
            $lines[] = "- Mã phương tiện: {$v->vehicle_code} (#{$v->id}) | Tên xe: {$v->name} | Biển số: {$v->license_plate} | Link: /customer/vehicles/{$v->id} | Loại: {$v->type} | Số chỗ: {$v->seats} | Hộp số: {$v->transmission} | Nhiên liệu: {$v->fuel} | Giá: {$price} | Trạng thái: {$status}";
        }

        return implode("\n", $lines);
    }

    protected function ensureAllMatchedVehiclesIncluded(string $reply, Collection $matchedVehicles): string
    {
        if ($matchedVehicles->count() <= 1) {
            return $reply;
        }

        $missing = $matchedVehicles->filter(function ($v) use ($reply) {
            return ! str_contains($reply, "/customer/vehicles/{$v->id}");
        });

        if ($missing->isEmpty()) {
            return $reply;
        }

        $extra = "\n\n📋 **Các chiếc xe cùng dòng tại hệ thống (khác Mã phương tiện & Biển số để Quý khách chọn đúng chiếc):**\n";
        foreach ($missing as $v) {
            $price = number_format($v->price_per_day, 0, ',', '.').'đ/ngày';
            $status = $v->status === 'available' ? 'Sẵn sàng giao xe' : ($v->status === 'rented' ? 'Đang có khách thuê' : 'Bảo dưỡng');
            $url = "/customer/vehicles/{$v->id}";
            $extra .= "• **[{$v->name}]({$url})** (Mã phương tiện: **{$v->vehicle_code}** • Biển số: **{$v->license_plate}** • {$v->type}, {$v->seats} chỗ) - Giá: **{$price}** • {$status} [👉 Xem & Đặt xe]({$url})\n";
        }

        return rtrim($reply).$extra;
    }

    /**
     * Get vehicles summary for Gemini context (kèm mã phương tiện, biển số và URL chi tiết để AI tạo link)
     */
    protected function getVehiclesSummary(): string
    {
        $vehicles = Vehicle::all();
        if ($vehicles->isEmpty()) {
            return 'Hiện chưa có xe trong hệ thống.';
        }

        $lines = [];
        foreach ($vehicles as $v) {
            $price = number_format($v->price_per_day, 0, ',', '.').' VNĐ/ngày';
            $status = $v->status === 'available' ? 'Sẵn sàng giao xe' : ($v->status === 'rented' ? 'Đang có khách thuê' : 'Bảo dưỡng');
            $lines[] = "- Mã phương tiện: {$v->vehicle_code} (ID: {$v->id}) | Tên xe: {$v->name} | Biển số: {$v->license_plate} | Link chi tiết & đặt xe: /customer/vehicles/{$v->id} | Loại: {$v->type} | Số chỗ: {$v->seats} | Hộp số: {$v->transmission} | Nhiên liệu: {$v->fuel} | Giá: {$price} | Trạng thái: {$status}";
        }

        return implode("\n", $lines);
    }
}
