<?php

namespace Database\Factories;

use App\Models\BonusProgram;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
        $role = Role::where('name', 'user')->first() ?: Role::first();
        $bonusProgram = BonusProgram::orderBy('from_sum_expenses', 'asc')->first();

        return [
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'patronymic' => fake()->boolean(60) ? fake()->firstName() : null,
            'birthday_date' => fake()->boolean(50) ? fake()->date() : null,
            'email' => fake()->unique()->safeEmail(),
            'tel' => fake()->phoneNumber(),
            'login' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'bonus_program_id' => $bonusProgram?->id ?? 1,
            'role_id' => $role?->id ?? 1,
            'balance_bon' => 0,
            'remember_token' => Str::random(10),
        ];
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
