<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VehicleController extends Controller
{
    /**
     * Danh sách xe
     */
    public function index(Request $request)
    {
        $keyword = $request->query('keyword');
        $type = $request->query('type');
        $status = $request->query('status');
        $view = $request->query('view', 'grid'); // Mặc định hiển thị dạng lưới thẻ xe như bên trang khách hàng

        $query = Vehicle::query();

        if ($keyword) {
            $query->searchKeyword($keyword);
        }

        if ($type) {
            $query->where('type', 'like', "%{$type}%");
        }

        if ($status && in_array($status, ['available', 'rented', 'maintenance'])) {
            $query->where('status', $status);
        }

        $vehicles = $query->latest()->paginate(12)->withQueryString();
        $availableTypes = Vehicle::select('type')->whereNotNull('type')->distinct()->pluck('type');

        return view('admin.vehicles.index', compact('vehicles', 'view', 'keyword', 'type', 'status', 'availableTypes'));
    }

    /**
     * Form thêm xe
     */
    public function create()
    {
        return view('admin.vehicles.create');
    }

    /**
     * Tải file JSON mẫu cấu trúc dữ liệu xe
     */
    public function sampleJson(): StreamedResponse
    {
        $samples = [
            [
                'name' => 'Mercedes-Benz C300 AMG 2024',
                'type' => 'Sedan 5 chỗ',
                'license_plate' => '51K-988.66',
                'price_per_day' => 1500000,
                'seats' => 5,
                'transmission' => 'Tự động',
                'fuel' => 'Xăng',
                'status' => 'available',
                'description' => 'Xe cao cấp bản AMG thể thao, nội thất da Nappa, dàn loa Burmester, cửa sổ trời panorama, gói an toàn Driving Assistance.',
                'image_url' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'name' => 'VinFast VF8 Plus 2024',
                'type' => 'SUV 5 chỗ',
                'license_plate' => '51K-678.90',
                'price_per_day' => 1200000,
                'seats' => 5,
                'transmission' => 'Tự động',
                'fuel' => 'Điện',
                'status' => 'available',
                'description' => 'SUV điện thông minh 402 mã lực, phạm vi 471 km/lần sạc, trợ lý ảo ViVi, hệ thống an toàn nâng cao ADAS cấp độ 2.',
                'image_url' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
                ],
            ],
        ];

        return response()->streamDownload(function () use ($samples): void {
            echo json_encode($samples, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }, 'vehicles_sample.json', [
            'Content-Type' => 'application/json; charset=utf-8',
        ]);
    }

    /**
     * Nhập danh sách xe từ file JSON hoặc nội dung JSON
     */
    public function importJson(Request $request): RedirectResponse
    {
        $request->validate([
            'json_file' => ['nullable', 'file', 'max:10240'],
            'json_content' => ['nullable', 'string'],
            'on_duplicate' => ['nullable', 'in:skip,update'],
        ], [
            'json_file.file' => 'File tải lên không hợp lệ.',
            'json_file.max' => 'Dung lượng file JSON tối đa là 10MB.',
            'on_duplicate.in' => 'Lựa chọn xử lý trùng lặp không hợp lệ.',
        ]);

        $rawJson = null;

        if ($request->hasFile('json_file')) {
            $rawJson = file_get_contents($request->file('json_file')->getRealPath());
        } elseif ($request->filled('json_content')) {
            $rawJson = $request->input('json_content');
        }

        if (empty($rawJson)) {
            return back()
                ->withErrors(['json_file' => 'Vui lòng chọn một file .json hoặc dán nội dung JSON vào ô nhập liệu.'])
                ->withInput();
        }

        $decoded = json_decode($rawJson, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            return back()
                ->withErrors(['json_file' => 'File JSON không hợp lệ hoặc sai cấu trúc cú pháp: '.json_last_error_msg()])
                ->withInput();
        }

        // Nếu dữ liệu được bọc trong key "vehicles" hoặc "data"
        if (isset($decoded['vehicles']) && is_array($decoded['vehicles'])) {
            $items = $decoded['vehicles'];
        } elseif (isset($decoded['data']) && is_array($decoded['data'])) {
            $items = $decoded['data'];
        } elseif (array_is_list($decoded) === false && (isset($decoded['name']) || isset($decoded['license_plate']))) {
            // Định dạng 1 xe đơn lẻ
            $items = [$decoded];
        } else {
            $items = $decoded;
        }

        if (empty($items)) {
            return back()
                ->withErrors(['json_file' => 'Không tìm thấy dữ liệu phương tiện nào trong tệp JSON.'])
                ->withInput();
        }

        $onDuplicate = $request->input('on_duplicate', 'skip');
        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($items as $index => $item) {
            $rowNum = $index + 1;

            if (! is_array($item)) {
                $errors[] = "Phần tử thứ {$rowNum}: Dữ liệu xe phải là một JSON object.";
                $skippedCount++;

                continue;
            }

            $name = trim($item['name'] ?? '');
            $licensePlate = strtoupper(trim($item['license_plate'] ?? ''));
            $type = trim($item['type'] ?? 'Sedan 4-5 chỗ');
            $pricePerDay = isset($item['price_per_day']) ? (float) $item['price_per_day'] : null;

            if (empty($name)) {
                $errors[] = "Phần tử thứ {$rowNum}: Thiếu tên xe ('name').";
                $skippedCount++;

                continue;
            }

            if (empty($licensePlate)) {
                $errors[] = "Phần tử thứ {$rowNum} ('{$name}'): Thiếu biển số xe ('license_plate').";
                $skippedCount++;

                continue;
            }

            if ($pricePerDay === null || $pricePerDay < 0) {
                $errors[] = "Phần tử thứ {$rowNum} ('{$name}'): Giá thuê ('price_per_day') không hợp lệ.";
                $skippedCount++;

                continue;
            }

            $status = trim($item['status'] ?? 'available');
            if (! in_array($status, ['available', 'rented', 'maintenance'], true)) {
                $status = 'available';
            }

            $seats = isset($item['seats']) ? (int) $item['seats'] : 5;
            if ($seats < 2 || $seats > 50) {
                $seats = 5;
            }

            $transmission = trim($item['transmission'] ?? 'Tự động');
            $fuel = trim($item['fuel'] ?? 'Xăng');
            $description = isset($item['description']) ? trim($item['description']) : null;
            $imageUrl = isset($item['image_url']) ? trim($item['image_url']) : null;

            // Xử lý bộ ảnh phụ (gallery)
            $images = [];
            if (isset($item['images']) && is_array($item['images'])) {
                foreach ($item['images'] as $img) {
                    if (is_string($img) && ! empty(trim($img))) {
                        $images[] = trim($img);
                    }
                }
            }

            // Hỗ trợ thêm các trường góc chụp angle_url_1, angle_url_2, angle_url_3
            foreach ([1, 2, 3] as $angleIndex) {
                $angleKey = "angle_url_{$angleIndex}";
                if (! empty($item[$angleKey]) && is_string($item[$angleKey])) {
                    $val = trim($item[$angleKey]);
                    if (! in_array($val, $images, true)) {
                        $images[] = $val;
                    }
                }
            }

            $vehicleData = [
                'name' => $name,
                'type' => $type,
                'license_plate' => $licensePlate,
                'price_per_day' => $pricePerDay,
                'seats' => $seats,
                'transmission' => $transmission,
                'fuel' => $fuel,
                'status' => $status,
                'description' => $description,
                'image_url' => $imageUrl,
                'images' => ! empty($images) ? array_values(array_unique($images)) : null,
            ];

            $existing = Vehicle::where('license_plate', $licensePlate)->first();

            if ($existing) {
                if ($onDuplicate === 'update') {
                    $existing->update($vehicleData);
                    $updatedCount++;
                } else {
                    $skippedCount++;
                }
            } else {
                Vehicle::create($vehicleData);
                $createdCount++;
            }
        }

        if ($createdCount === 0 && $updatedCount === 0) {
            $msg = 'Không có xe nào được lưu vào hệ thống.';
            if (! empty($errors)) {
                $msg .= ' Lỗi: '.implode(' | ', array_slice($errors, 0, 3));
            } elseif ($skippedCount > 0) {
                $msg .= " Đã bỏ qua {$skippedCount} xe do trùng biển số (hãy chọn 'Cập nhật' nếu muốn ghi đè thông tin).";
            }

            return back()->withErrors(['json_file' => $msg])->withInput();
        }

        $successMsg = "Nhập dữ liệu JSON thành công: Đã thêm mới {$createdCount} xe"
            .($updatedCount > 0 ? ", cập nhật {$updatedCount} xe." : '.');

        if ($skippedCount > 0) {
            $successMsg .= " (Bỏ qua {$skippedCount} xe trùng lặp hoặc lỗi định dạng)";
        }

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', $successMsg);
    }

    /**
     * Lưu xe mới
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:100'],
            'license_plate' => [
                'required',
                'string',
                'max:20',
                'unique:vehicles,license_plate',
            ],
            'price_per_day' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                'in:available,rented,maintenance',
            ],
            'seats' => ['nullable', 'integer', 'min:2', 'max:50'],
            'transmission' => ['nullable', 'string', 'max:50'],
            'fuel' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'primary_image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_1' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_2' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_3' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_url_1' => ['nullable', 'string'],
            'angle_url_2' => ['nullable', 'string'],
            'angle_url_3' => ['nullable', 'string'],
            'gallery_images.*' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'gallery_urls' => ['nullable', 'string'],
        ], [
            'name.required' => 'Vui lòng nhập tên xe.',
            'type.required' => 'Vui lòng nhập loại xe.',
            'license_plate.required' => 'Vui lòng nhập biển số xe.',
            'license_plate.unique' => 'Biển số xe đã tồn tại.',
            'price_per_day.required' => 'Vui lòng nhập giá thuê.',
            'price_per_day.numeric' => 'Giá thuê phải là số.',
            'price_per_day.min' => 'Giá thuê không được âm.',
            'status.required' => 'Vui lòng chọn tình trạng xe.',
            'primary_image.image' => 'File tải lên ảnh chính phải là hình ảnh hợp lệ.',
            'primary_image.max' => 'Dung lượng ảnh chính tối đa là 5MB.',
            'angle_image_1.image' => 'File ảnh góc phụ 1 phải là hình ảnh hợp lệ.',
            'angle_image_1.max' => 'Dung lượng ảnh góc phụ 1 tối đa là 5MB.',
            'angle_image_2.image' => 'File ảnh góc phụ 2 phải là hình ảnh hợp lệ.',
            'angle_image_2.max' => 'Dung lượng ảnh góc phụ 2 tối đa là 5MB.',
            'angle_image_3.image' => 'File ảnh góc phụ 3 phải là hình ảnh hợp lệ.',
            'angle_image_3.max' => 'Dung lượng ảnh góc phụ 3 tối đa là 5MB.',
        ]);

        $uploadDir = public_path('images/vehicles/uploads');
        if (! file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Xử lý ảnh đại diện chính
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $fileName = 'car_main_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $data['image_url'] = 'images/vehicles/uploads/'.$fileName;
        } elseif ($request->filled('image_url')) {
            $data['image_url'] = trim($request->input('image_url'));
        }

        // Xử lý 3 ảnh góc phụ chuyên biệt
        $galleryImages = [];
        $angleSlots = [
            1 => ['file' => 'angle_image_1', 'url' => 'angle_url_1'],
            2 => ['file' => 'angle_image_2', 'url' => 'angle_url_2'],
            3 => ['file' => 'angle_image_3', 'url' => 'angle_url_3'],
        ];

        foreach ($angleSlots as $slotNum => $slotKeys) {
            if ($request->hasFile($slotKeys['file'])) {
                $file = $request->file($slotKeys['file']);
                $fileName = 'car_angle'.$slotNum.'_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move($uploadDir, $fileName);
                $galleryImages[] = 'images/vehicles/uploads/'.$fileName;
            } elseif ($request->filled($slotKeys['url'])) {
                $galleryImages[] = trim($request->input($slotKeys['url']));
            }
        }

        // Xử lý danh sách ảnh phụ bổ sung (Gallery)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file && $file->isValid()) {
                    $fileName = 'car_gallery_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                    $file->move($uploadDir, $fileName);
                    $galleryImages[] = 'images/vehicles/uploads/'.$fileName;
                }
            }
        }

        if ($request->filled('gallery_urls')) {
            $urls = preg_split('/\r\n|\r|\n/', $request->input('gallery_urls'));
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (! empty($trimmed) && ! in_array($trimmed, $galleryImages, true)) {
                    $galleryImages[] = $trimmed;
                }
            }
        }

        $data['images'] = ! empty($galleryImages) ? array_values(array_unique($galleryImages)) : null;

        unset(
            $data['primary_image'],
            $data['angle_image_1'], $data['angle_image_2'], $data['angle_image_3'],
            $data['angle_url_1'], $data['angle_url_2'], $data['angle_url_3'],
            $data['gallery_images'],
            $data['gallery_urls']
        );

        Vehicle::create($data);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Thêm xe thành công.');
    }

    /**
     * Xem chi tiết xe
     */
    public function show(Vehicle $vehicle)
    {
        return view('admin.vehicles.show', compact('vehicle'));
    }

    /**
     * Form sửa xe
     */
    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    /**
     * Cập nhật xe
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:100'],
            'license_plate' => [
                'required',
                'string',
                'max:20',
                'unique:vehicles,license_plate,'.$vehicle->id,
            ],
            'price_per_day' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                'in:available,rented,maintenance',
            ],
            'seats' => ['nullable', 'integer', 'min:2', 'max:50'],
            'transmission' => ['nullable', 'string', 'max:50'],
            'fuel' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'primary_image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_1' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_2' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_image_3' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'angle_url_1' => ['nullable', 'string'],
            'angle_url_2' => ['nullable', 'string'],
            'angle_url_3' => ['nullable', 'string'],
            'clear_primary_image' => ['nullable', 'boolean'],
            'clear_angle_1' => ['nullable', 'boolean'],
            'clear_angle_2' => ['nullable', 'boolean'],
            'clear_angle_3' => ['nullable', 'boolean'],
            'gallery_images.*' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'gallery_urls' => ['nullable', 'string'],
            'remove_images' => ['nullable', 'array'],
        ], [
            'name.required' => 'Vui lòng nhập tên xe.',
            'type.required' => 'Vui lòng nhập loại xe.',
            'license_plate.required' => 'Vui lòng nhập biển số xe.',
            'license_plate.unique' => 'Biển số xe đã tồn tại.',
            'price_per_day.required' => 'Vui lòng nhập giá thuê.',
            'price_per_day.numeric' => 'Giá thuê phải là số.',
            'price_per_day.min' => 'Giá thuê không được âm.',
            'status.required' => 'Vui lòng chọn tình trạng xe.',
            'primary_image.image' => 'File tải lên ảnh chính phải là hình ảnh hợp lệ.',
            'primary_image.max' => 'Dung lượng ảnh chính tối đa là 5MB.',
            'angle_image_1.image' => 'File ảnh góc phụ 1 phải là hình ảnh hợp lệ.',
            'angle_image_1.max' => 'Dung lượng ảnh góc phụ 1 tối đa là 5MB.',
            'angle_image_2.image' => 'File ảnh góc phụ 2 phải là hình ảnh hợp lệ.',
            'angle_image_2.max' => 'Dung lượng ảnh góc phụ 2 tối đa là 5MB.',
            'angle_image_3.image' => 'File ảnh góc phụ 3 phải là hình ảnh hợp lệ.',
            'angle_image_3.max' => 'Dung lượng ảnh góc phụ 3 tối đa là 5MB.',
        ]);

        $uploadDir = public_path('images/vehicles/uploads');
        if (! file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Xử lý ảnh đại diện chính
        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $fileName = 'car_main_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $data['image_url'] = 'images/vehicles/uploads/'.$fileName;
        } elseif ($request->filled('image_url')) {
            $data['image_url'] = trim($request->input('image_url'));
        } elseif ($request->boolean('clear_primary_image')) {
            $data['image_url'] = null;
        }

        // Xử lý 3 ảnh góc phụ chuyên biệt
        $currentImages = is_array($vehicle->images) ? array_values($vehicle->images) : [];
        $slot1 = $currentImages[0] ?? null;
        $slot2 = $currentImages[1] ?? null;
        $slot3 = $currentImages[2] ?? null;
        $extraImages = array_slice($currentImages, 3);

        // Góc 1
        if ($request->hasFile('angle_image_1')) {
            $file = $request->file('angle_image_1');
            $fileName = 'car_angle1_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $slot1 = 'images/vehicles/uploads/'.$fileName;
        } elseif ($request->filled('angle_url_1')) {
            $slot1 = trim($request->input('angle_url_1'));
        } elseif ($request->boolean('clear_angle_1')) {
            $slot1 = null;
        }

        // Góc 2
        if ($request->hasFile('angle_image_2')) {
            $file = $request->file('angle_image_2');
            $fileName = 'car_angle2_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $slot2 = 'images/vehicles/uploads/'.$fileName;
        } elseif ($request->filled('angle_url_2')) {
            $slot2 = trim($request->input('angle_url_2'));
        } elseif ($request->boolean('clear_angle_2')) {
            $slot2 = null;
        }

        // Góc 3
        if ($request->hasFile('angle_image_3')) {
            $file = $request->file('angle_image_3');
            $fileName = 'car_angle3_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $slot3 = 'images/vehicles/uploads/'.$fileName;
        } elseif ($request->filled('angle_url_3')) {
            $slot3 = trim($request->input('angle_url_3'));
        } elseif ($request->boolean('clear_angle_3')) {
            $slot3 = null;
        }

        // Xóa các ảnh được đánh dấu xóa
        if ($request->has('remove_images') && is_array($request->input('remove_images'))) {
            $removeList = $request->input('remove_images');
            if (in_array($slot1, $removeList, true)) {
                $slot1 = null;
            }
            if (in_array($slot2, $removeList, true)) {
                $slot2 = null;
            }
            if (in_array($slot3, $removeList, true)) {
                $slot3 = null;
            }
            $extraImages = array_values(array_filter($extraImages, fn ($img) => ! in_array($img, $removeList, true)));
        }

        // Thêm ảnh upload mới cho thư viện
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file && $file->isValid()) {
                    $fileName = 'car_gallery_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                    $file->move($uploadDir, $fileName);
                    $extraImages[] = 'images/vehicles/uploads/'.$fileName;
                }
            }
        }

        // Thêm các URL ảnh phụ từ textarea
        if ($request->filled('gallery_urls')) {
            $urls = preg_split('/\r\n|\r|\n/', $request->input('gallery_urls'));
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (! empty($trimmed) && ! in_array($trimmed, $extraImages, true)) {
                    $extraImages[] = $trimmed;
                }
            }
        }

        // Hợp nhất lại 3 góc và ảnh bổ sung
        $updatedGallery = [];
        if (! empty($slot1)) {
            $updatedGallery[] = $slot1;
        }
        if (! empty($slot2)) {
            $updatedGallery[] = $slot2;
        }
        if (! empty($slot3)) {
            $updatedGallery[] = $slot3;
        }
        foreach ($extraImages as $extra) {
            if (! in_array($extra, $updatedGallery, true)) {
                $updatedGallery[] = $extra;
            }
        }

        $data['images'] = ! empty($updatedGallery) ? array_values(array_unique($updatedGallery)) : null;

        unset(
            $data['primary_image'],
            $data['angle_image_1'], $data['angle_image_2'], $data['angle_image_3'],
            $data['angle_url_1'], $data['angle_url_2'], $data['angle_url_3'],
            $data['gallery_images'],
            $data['gallery_urls'],
            $data['remove_images'],
            $data['clear_primary_image'],
            $data['clear_angle_1'], $data['clear_angle_2'], $data['clear_angle_3']
        );

        $vehicle->update($data);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Cập nhật xe thành công.');
    }

    /**
     * Xóa xe
     */
    public function destroy(Vehicle $vehicle)
    {
        // Không cho xóa xe đang được thuê
        if ($vehicle->status === 'rented') {
            return back()->with('error', 'Không thể xóa xe đang cho thuê.');
        }

        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Xóa xe thành công.');
    }
}
