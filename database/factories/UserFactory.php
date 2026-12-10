<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'citizen_id' => '0'.fake()->numerify('###########'),
            'driver_license' => 'B2-'.fake()->numerify('############'),
            'address' => fake()->address(),
        ];
    }

    /**
     * Tạo người dùng chưa bổ sung thông tin giấy tờ / địa chỉ
     */
    public function withoutVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'citizen_id' => null,
            'driver_license' => null,
            'address' => null,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
