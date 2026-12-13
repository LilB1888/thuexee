<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'seats',
        'transmission',
        'fuel',
        'license_plate',
        'price_per_day',
        'status',
        'description',
        'image_url',
        'images',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'seats' => 'integer',
        'images' => 'array',
    ];

    public function rentalContracts()
    {
        return $this->hasMany(RentalContract::class);
    }

    /**
     * Mã số phương tiện duy nhất cho từng xe (ví dụ: XE-1327, XE-0001)
     */
    public function getVehicleCodeAttribute(): string
    {
        return 'XE-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Lọc xe theo từ khóa tên xe, biển số, phân khúc hoặc mã số phương tiện (XE-XXXX / #ID).
     * Hỗ trợ tìm kiếm không phân biệt hoa thường, bỏ qua khoảng trắng thừa và khớp từng từ khóa thành phần.
     */
    public function scopeSearchKeyword($query, string $keyword)
    {
        $normalized = preg_replace('/\s+/u', ' ', trim($keyword)) ?? '';
        if ($normalized === '') {
            return $query;
        }

        $parsedId = null;
        if (preg_match('/^(?:XE[-\s]?|#)(\d+)$/i', $normalized, $m)) {
            $parsedId = (int) $m[1];
        } elseif (ctype_digit($normalized)) {
            $parsedId = (int) $normalized;
        }

        $lowerKeyword = mb_strtolower($normalized, 'UTF-8');
        $phrasePattern = '%'.self::escapeLikeWildcards($lowerKeyword).'%';

        $compactKeyword = str_replace(['-', '.', ' '], '', $lowerKeyword);
        $compactPattern = $compactKeyword !== '' ? '%'.self::escapeLikeWildcards($compactKeyword).'%' : null;

        $tokens = array_values(array_filter(
            preg_split('/\s+/u', $lowerKeyword) ?: [],
            fn (string $token): bool => $token !== ''
        ));

        return $query->where(function ($q) use ($phrasePattern, $compactPattern, $tokens, $parsedId) {
            $q->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", [$phrasePattern])
                ->orWhereRaw("LOWER(license_plate) LIKE ? ESCAPE '!'", [$phrasePattern])
                ->orWhereRaw("LOWER(COALESCE(type, '')) LIKE ? ESCAPE '!'", [$phrasePattern]);

            if ($compactPattern !== null) {
                $q->orWhereRaw("REPLACE(REPLACE(REPLACE(LOWER(name), '-', ''), '.', ''), ' ', '') LIKE ? ESCAPE '!'", [$compactPattern])
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(LOWER(license_plate), '-', ''), '.', ''), ' ', '') LIKE ? ESCAPE '!'", [$compactPattern]);
            }

            if (count($tokens) > 1) {
                $q->orWhere(function ($tokenQuery) use ($tokens) {
                    foreach ($tokens as $token) {
                        $tokenPattern = '%'.self::escapeLikeWildcards($token).'%';
                        $tokenQuery->where(function ($sub) use ($tokenPattern) {
                            $sub->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", [$tokenPattern])
                                ->orWhereRaw("LOWER(license_plate) LIKE ? ESCAPE '!'", [$tokenPattern])
                                ->orWhereRaw("LOWER(COALESCE(type, '')) LIKE ? ESCAPE '!'", [$tokenPattern]);
                        });
                    }
                });
            }

            if ($parsedId !== null && $parsedId > 0) {
                $q->orWhere('id', $parsedId);
            }
        });
    }

    /**
     * Lọc xe theo phân khúc không phân biệt hoa thường (hỗ trợ nhóm "Khác").
     */
    public function scopeFilterType($query, string $type)
    {
        $lowerType = mb_strtolower(trim($type), 'UTF-8');
        if ($lowerType === '') {
            return $query;
        }

        if ($lowerType === 'khác' || $lowerType === 'khac') {
            return $query->where(function ($q) {
                $q->whereRaw("LOWER(COALESCE(type, '')) LIKE ? ESCAPE '!'", ['%khác%'])
                    ->orWhere(function ($sub) {
                        $sub->whereRaw("LOWER(COALESCE(type, '')) NOT LIKE ? ESCAPE '!'", ['%sedan%'])
                            ->whereRaw("LOWER(COALESCE(type, '')) NOT LIKE ? ESCAPE '!'", ['%suv%'])
                            ->whereRaw("LOWER(COALESCE(type, '')) NOT LIKE ? ESCAPE '!'", ['%7 chỗ%'])
                            ->whereRaw("LOWER(COALESCE(type, '')) NOT LIKE ? ESCAPE '!'", ['%mpv%'])
                            ->whereRaw("LOWER(COALESCE(type, '')) NOT LIKE ? ESCAPE '!'", ['%điện%']);
                    });
            });
        }

        return $query->whereRaw("LOWER(COALESCE(type, '')) LIKE ? ESCAPE '!'", ['%'.self::escapeLikeWildcards($lowerType).'%']);
    }

    private static function escapeLikeWildcards(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }

    /**
     * Kiểm tra xe có đang bị người khác đặt hoặc đang thuê trong khoảng ngày này không
     */
    public function isBookedForDates(?string $startDate = null, ?string $endDate = null): bool
    {
        if ($this->status === 'rented' || $this->status === 'maintenance') {
            return true;
        }

        $query = $this->rentalContracts()->whereIn('status', ['pending', 'confirmed']);

        if ($startDate && $endDate) {
            $query->where('start_date', '<=', $endDate)
                ->where('end_date', '>=', $startDate);
        } else {
            // Nếu không truyền ngày, kiểm tra các hợp đồng đang có hiệu lực hôm nay trở đi
            $today = Carbon::today()->toDateString();
            $query->where('end_date', '>=', $today);
        }

        return $query->exists();
    }

    /**
     * Lấy hợp đồng đang đặt hoặc đang hoạt động của xe (nếu có)
     */
    public function currentActiveContract()
    {
        return $this->rentalContracts()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('end_date', '>=', Carbon::today()->toDateString())
            ->latest()
            ->first();
    }

    /**
     * Lấy ảnh chất lượng cao tương ứng với dòng xe (ảnh đại diện chính)
     */
    public function getImageUrlAttribute(): string
    {
        if (! empty($this->attributes['image_url'])) {
            $img = $this->attributes['image_url'];
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, 'data:')) {
                return $img;
            }

            return asset($img);
        }

        $name = mb_strtolower($this->name);
        $type = mb_strtolower($this->type ?? '');

        if (str_contains($name, 'vios')) {
            return asset('images/vehicles/vios/vios_1.jpg');
        }
        if (str_contains($name, 'cx-5') || str_contains($name, 'cx5')) {
            return asset('images/vehicles/cx5/cx5_1.jpg');
        }
        if (str_contains($name, 'tucson')) {
            return asset('images/vehicles/tucson/tucson_1.jpg');
        }
        if (str_contains($name, 'seltos')) {
            return asset('images/vehicles/seltos/seltos_1.jpg');
        }
        if (str_contains($name, 'ranger')) {
            return asset('images/vehicles/ranger/ranger_1.jpg');
        }
        if (str_contains($name, 'vf8') || str_contains($name, 'vf 8')) {
            return asset('images/vehicles/vf8/vf8_1.jpg');
        }

        if (str_contains($name, 'mercedes') || str_contains($name, 'c200')) {
            return 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($name, 'camry')) {
            return 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($name, 'carnival')) {
            return 'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($name, 'everest') || str_contains($name, 'fortuner') || str_contains($name, 'santafe')) {
            return 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($name, 'mazda 3') || str_contains($name, 'city') || str_contains($name, 'accent')) {
            return 'https://images.unsplash.com/photo-1590362891991-f776e747a588?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($type, '7') || str_contains($type, 'suv') || str_contains($type, 'mpv')) {
            return 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80';
        }

        return 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80';
    }

    /**
     * Danh sách ảnh đa góc chụp của xe (dành cho trang chi tiết xe)
     *
     * @return array<int, array{url: string, title: string, is_primary: bool}>
     */
    public function getGalleryImagesAttribute(): array
    {
        $customImages = is_array($this->images) ? $this->images : (json_decode($this->attributes['images'] ?? '[]', true) ?: []);

        if (! empty($customImages) || ! empty($this->attributes['image_url'])) {
            $gallery = [];
            $primaryUrl = $this->image_url;

            $gallery[] = [
                'url' => $primaryUrl,
                'title' => 'Ảnh đại diện chính',
                'is_primary' => true,
            ];

            $count = 0;
            foreach ($customImages as $img) {
                if (empty($img)) {
                    continue;
                }

                $imgUrl = (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, 'data:'))
                    ? $img
                    : asset($img);

                if ($imgUrl === $primaryUrl) {
                    continue;
                }

                $gallery[] = [
                    'url' => $imgUrl,
                    'title' => 'Ảnh '.($count + 1),
                    'is_primary' => false,
                ];
                $count++;
            }

            return $gallery;
        }

        $name = mb_strtolower($this->name);

        if (str_contains($name, 'vios')) {
            return [
                [
                    'url' => asset('images/vehicles/vios/vios_1.jpg'),
                    'title' => 'Chính diện đầu xe (Ảnh đại diện)',
                    'is_primary' => true,
                ],
                [
                    'url' => asset('images/vehicles/vios/vios_2.jpg'),
                    'title' => 'Ảnh 1',
                    'is_primary' => false,
                ],
                [
                    'url' => asset('images/vehicles/vios/vios_3.jpg'),
                    'title' => 'Ảnh 2',
                    'is_primary' => false,
                ],
                [
                    'url' => asset('images/vehicles/vios/vios_4.jpg'),
                    'title' => 'Ảnh 3',
                    'is_primary' => false,
                ],
            ];
        }

        $multiAngleConfigs = [
            'cx5' => [
                'match' => ['cx-5', 'cx5'],
                'folder' => 'cx5',
                'prefix' => 'cx5',
                'angles' => ['Chính diện đầu xe (Ảnh đại diện)', 'Ảnh 1', 'Ảnh 2', 'Ảnh 3'],
            ],
            'tucson' => [
                'match' => ['tucson'],
                'folder' => 'tucson',
                'prefix' => 'tucson',
                'angles' => ['Chính diện đầu xe (Ảnh đại diện)', 'Ảnh 1', 'Ảnh 2', 'Ảnh 3'],
            ],
            'seltos' => [
                'match' => ['seltos'],
                'folder' => 'seltos',
                'prefix' => 'seltos',
                'angles' => ['Chính diện đầu xe (Ảnh đại diện)', 'Ảnh 1', 'Ảnh 2', 'Ảnh 3'],
            ],
            'ranger' => [
                'match' => ['ranger'],
                'folder' => 'ranger',
                'prefix' => 'ranger',
                'angles' => ['Chính diện đầu xe (Ảnh đại diện)', 'Ảnh 1', 'Ảnh 2', 'Ảnh 3'],
            ],
            'vf8' => [
                'match' => ['vf8', 'vf 8'],
                'folder' => 'vf8',
                'prefix' => 'vf8',
                'angles' => ['Chính diện đầu xe (Ảnh đại diện)', 'Ảnh 1', 'Ảnh 2', 'Ảnh 3'],
            ],
        ];

        foreach ($multiAngleConfigs as $cfg) {
            foreach ($cfg['match'] as $keyword) {
                if (str_contains($name, $keyword)) {
                    $gallery = [];
                    foreach ($cfg['angles'] as $idx => $angleTitle) {
                        $num = $idx + 1;
                        $gallery[] = [
                            'url' => asset("images/vehicles/{$cfg['folder']}/{$cfg['prefix']}_{$num}.jpg"),
                            'title' => $angleTitle,
                            'is_primary' => $idx === 0,
                        ];
                    }

                    return $gallery;
                }
            }
        }

        return [
            [
                'url' => $this->image_url,
                'title' => 'Ngoại thất tiêu chuẩn',
                'is_primary' => true,
            ],
        ];
    }

    /**
     * Đánh giá sao mô phỏng (4.8 - 5.0)
     */
    public function getRatingAttribute(): string
    {
        return number_format(4.8 + (($this->id % 3) * 0.1), 1);
    }

    /**
     * Số lượt đánh giá
     */
    public function getReviewCountAttribute(): int
    {
        return 28 + (($this->id * 7) % 65);
    }

    /**
     * Lấy URL ảnh góc phụ thứ n (0: góc 1, 1: góc 2, 2: góc 3)
     */
    public function getAngleImage(int $index): ?string
    {
        $customImages = is_array($this->images) ? array_values($this->images) : (json_decode($this->attributes['images'] ?? '[]', true) ?: []);
        if (isset($customImages[$index]) && ! empty($customImages[$index])) {
            $img = $customImages[$index];

            return (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, 'data:'))
                ? $img
                : asset($img);
        }

        // Nếu chưa lưu mảng tùy chỉnh, lấy từ gallery_images mặc định (index 0 là ảnh chính, index + 1 là góc phụ)
        $gallery = $this->gallery_images;
        if (isset($gallery[$index + 1])) {
            return $gallery[$index + 1]['url'];
        }

        return null;
    }

    /**
     * Lấy chuỗi đường dẫn raw của ảnh góc phụ để điền vào ô input
     */
    public function getRawAngleImage(int $index): ?string
    {
        $customImages = is_array($this->images) ? array_values($this->images) : (json_decode($this->attributes['images'] ?? '[]', true) ?: []);

        return $customImages[$index] ?? null;
    }

    /**
     * Lấy đường dẫn relative hoặc URL của ảnh góc phụ mặc định (nếu chưa lưu tùy chỉnh)
     */
    public function getDefaultAnglePath(int $index): ?string
    {
        $raw = $this->getRawAngleImage($index);
        if ($raw) {
            return $raw;
        }

        $gallery = $this->gallery_images;
        if (isset($gallery[$index + 1])) {
            $url = $gallery[$index + 1]['url'];
            $appUrl = url('/');
            if (str_starts_with($url, $appUrl)) {
                return ltrim(substr($url, strlen($appUrl)), '/');
            }

            return $url;
        }

        return null;
    }
}
