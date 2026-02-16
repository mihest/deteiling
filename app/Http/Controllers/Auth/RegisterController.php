<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\BonusProgram;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/profile';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'last_name'      => ['required', 'string', 'max:50'],
            'first_name'     => ['required', 'string', 'max:50'],
            'patronymic'     => ['nullable', 'string', 'max:50'],
            'birthday_date'  => ['nullable', 'date'],
            'email'          => ['required', 'string', 'email', 'max:50', 'unique:users,email'],
            'tel'            => ['required', 'string', 'max:20'],
            'login'          => ['nullable', 'string', 'max:50', 'unique:users,login'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $bonusProgram = BonusProgram::orderBy('from_sum_expenses', 'asc')->first();
        if (!$bonusProgram) {
            // Если бонусные уровни не настроены — не даём зарегистрироваться, иначе FK сломает insert
            abort(422, 'Не настроена бонусная программа.');
        }

        $role = Role::where('name', 'user')->first() ?: Role::first();
        if (!$role) {
            abort(422, 'Не настроены роли пользователей.');
        }

        // login: берём с формы, иначе генерируем из email и делаем уникальным
        $loginBase = $data['login'] ?? null;
        if (!$loginBase) {
            $loginBase = Str::lower(Str::before($data['email'], '@'));
            $loginBase = preg_replace('/[^a-z0-9._-]/', '', $loginBase) ?: 'user';
        } else {
            $loginBase = preg_replace('/[^a-zA-Z0-9._-]/', '', $loginBase) ?: 'user';
        }

        $login = $loginBase;
        $counter = 0;
        while (User::where('login', $login)->exists()) {
            $counter++;
            $login = $loginBase . $counter;
        }

        return User::create([
            'last_name'        => $data['last_name'],
            'first_name'       => $data['first_name'],
            'patronymic'       => $data['patronymic'] ?? null,
            'birthday_date'    => $data['birthday_date'] ?? null,
            'email'            => $data['email'],
            'tel'              => $data['tel'],
            'login'            => $login,
            'password'         => Hash::make($data['password']),
            'bonus_program_id' => $bonusProgram->id,
            'role_id'          => $role->id,
            'balance_bon'      => 0,
        ]);
    }
}
