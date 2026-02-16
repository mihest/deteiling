<?php

namespace Database\Seeders;

use App\Models\BonusProgram;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Базовые справочники (если пусто)
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $baseProgram = BonusProgram::orderBy('from_sum_expenses', 'asc')->first();
        if (!$baseProgram) {
            $baseProgram = BonusProgram::create([
                'name' => 'Base',
                'from_sum_expenses' => 0,
                'to_sum_expenses' => null,
                'sale' => 0,
                'basic_privileges' => 'Базовый уровень',
            ]);
        }

        // Тестовый пользователь
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'last_name' => 'Test',
                'first_name' => 'User',
                'patronymic' => null,
                'birthday_date' => null,
                'tel' => '+70000000000',
                'login' => 'test',
                'password' => Hash::make('password'),
                'bonus_program_id' => $baseProgram->id,
                'role_id' => $userRole->id,
                'balance_bon' => 0,
            ]
        );
    }
}
