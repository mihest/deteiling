<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Worker;
use App\Models\BonusProgram;
use App\Models\JobType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminProfileController extends Controller
{
    /** Роли сотрудников (не клиенты). */
    private const EMPLOYEE_ROLES = ['manager', 'master', 'content_manager', 'admin'];

    private function employeesQuery()
    {
        return User::with('role')
            ->whereHas('role', fn ($q) => $q->whereIn('name', self::EMPLOYEE_ROLES));
    }

    public function overview()
    {
        $employeesCount = $this->employeesQuery()->count();

        return view('profile.admin.overview', [
            'employeesCount' => $employeesCount,
        ]);
    }

    public function employees()
    {
        $query = $this->employeesQuery();

        // Фильтр по должности (роли)
        $position = request('position', 'all');
        if ($position !== 'all') {
            $query->whereHas('role', fn ($q) => $q->where('name', $position));
        }

        // Фильтр по поиску (ФИО, логин)
        $search = request('search');
        if ($search && trim($search) !== '') {
            $term = '%' . trim($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('last_name', 'like', $term)
                    ->orWhere('first_name', 'like', $term)
                    ->orWhere('patronymic', 'like', $term)
                    ->orWhere('login', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        $employees = $query->with('worker')->orderBy('last_name')->orderBy('first_name')->get();

        $roleLabels = [
            'master'          => 'Мастер',
            'manager'         => 'Менеджер по заявкам',
            'content_manager' => 'Менеджер по контенту',
            'admin'           => 'Системный администратор',
        ];

        return view('profile.admin.employees', [
            'employees'   => $employees,
            'roleLabels'  => $roleLabels,
        ]);
    }

    /**
     * Создание сотрудника (POST).
     */
    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'last_name'   => ['required', 'string', 'max:50'],
            'first_name'  => ['required', 'string', 'max:50'],
            'patronymic'  => ['nullable', 'string', 'max:50'],
            'birth_date'  => ['nullable', 'date'],
            'position'    => ['required', 'string', 'in:master,manager,content_manager,admin'],
            'email'       => ['required', 'email', 'max:50', 'unique:users,email'],
            'tel'         => ['required', 'string', 'max:20'],
            'experience'  => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $role = Role::where('name', $data['position'])->first();
        if (!$role) {
            return response()->json(['message' => 'Роль не найдена.'], 422);
        }

        $bonusProgram = BonusProgram::orderBy('from_sum_expenses')->first();
        if (!$bonusProgram) {
            return response()->json(['message' => 'Не настроена бонусная программа.'], 422);
        }

        $loginBase = Str::lower(Str::before($data['email'], '@'));
        $loginBase = preg_replace('/[^a-z0-9._-]/', '', $loginBase) ?: 'user';
        $login = $loginBase;
        $counter = 0;
        while (User::where('login', $login)->exists()) {
            $counter++;
            $login = $loginBase . $counter;
        }

        $plainPassword = Str::random(12);

        $user = User::create([
            'last_name'         => $data['last_name'],
            'first_name'        => $data['first_name'],
            'patronymic'        => $data['patronymic'] ?? null,
            'birthday_date'     => $data['birth_date'] ?? null,
            'email'             => $data['email'],
            'tel'               => $data['tel'],
            'login'             => $login,
            'password'          => Hash::make($plainPassword),
            'bonus_program_id'  => $bonusProgram->id,
            'role_id'           => $role->id,
            'balance_bon'       => 0,
        ]);

        if ($data['position'] === 'master') {
            $jobType = JobType::first();
            if ($jobType) {
                Worker::create([
                    'user_id'      => $user->id,
                    'job_type_id'  => $jobType->id,
                    'experience'   => $data['experience'] ?? null,
                    'status'       => 'active',
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Сотрудник создан. Передайте ему логин и пароль для первого входа.',
            'user'    => [
                'id'       => $user->id,
                'login'    => $login,
                'password' => $plainPassword,
            ],
        ], 201);
    }

    /**
     * Обновление сотрудника (PUT).
     */
    public function updateEmployee(Request $request, User $user)
    {
        $user->load('role');
        $employeeRoles = self::EMPLOYEE_ROLES;
        $isEmployee = $user->role && in_array($user->role->name, $employeeRoles);
        if (!$isEmployee) {
            return response()->json(['message' => 'Пользователь не является сотрудником.'], 403);
        }

        $data = $request->validate([
            'last_name'   => ['required', 'string', 'max:50'],
            'first_name'  => ['required', 'string', 'max:50'],
            'patronymic'  => ['nullable', 'string', 'max:50'],
            'birth_date'  => ['nullable', 'date'],
            'position'    => ['required', 'string', 'in:master,manager,content_manager,admin'],
            'email'       => ['required', 'email', 'max:50', 'unique:users,email,' . $user->id],
            'tel'         => ['required', 'string', 'max:20'],
            'experience'  => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $role = Role::where('name', $data['position'])->first();
        if (!$role) {
            return response()->json(['message' => 'Роль не найдена.'], 422);
        }

        $user->last_name = $data['last_name'];
        $user->first_name = $data['first_name'];
        $user->patronymic = $data['patronymic'] ?? null;
        $user->birthday_date = $data['birth_date'] ?? null;
        $user->email = $data['email'];
        $user->tel = $data['tel'];
        $user->role_id = $role->id;
        $user->save();

        if ($data['position'] === 'master') {
            $worker = $user->worker;
            if ($worker) {
                $worker->experience = $data['experience'] ?? null;
                $worker->save();
            } else {
                $jobType = JobType::first();
                if ($jobType) {
                    Worker::create([
                        'user_id'      => $user->id,
                        'job_type_id'  => $jobType->id,
                        'experience'   => $data['experience'] ?? null,
                        'status'       => 'active',
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Данные сотрудника обновлены.',
        ]);
    }

    public function access()
    {
        return view('profile.admin.access');
    }

    public function backup()
    {
        return view('profile.admin.backup');
    }

    public function logs()
    {
        return view('profile.admin.logs');
    }
}
