<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Các cột được phép Mass Assignment
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'citizen_id',
        'driver_license',
        'address',
        'password',
        'role',
    ];

    /**
     * Các thuộc tính ẩn
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Quan hệ với hợp đồng thuê xe
     */
    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class);
    }

    /**
     * Quan hệ với lịch sử tin nhắn chatbot
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Kiểm tra người dùng đã nhập đầy đủ thông tin bắt buộc để đặt xe chưa
     */
    public function hasCompleteBookingProfile(): bool
    {
        return count($this->missingBookingProfileFields()) === 0;
    }

    /**
     * Danh sách các thông tin bắt buộc còn thiếu để đặt xe
     *
     * @return array<int, string>
     */
    public function missingBookingProfileFields(): array
    {
        $missing = [];

        if (trim((string) $this->citizen_id) === '') {
            $missing[] = 'Số CCCD / CMND gắn chip';
        }

        if (trim((string) $this->driver_license) === '') {
            $missing[] = 'Số Giấy phép lái xe (GPLX)';
        }

        if (trim((string) $this->address) === '') {
            $missing[] = 'Địa chỉ thường trú / hiện tại';
        }

        return $missing;
    }

    /**
     * Kiểm tra tài khoản có phải Admin không
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Kiểm tra quyền
     */
    public function hasRole($roles): bool
    {
        if (is_string($roles)) {
            $roles = explode('|', $roles);
        }

        return in_array($this->role, $roles);
    }
}
