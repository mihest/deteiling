<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'first_name',
        'patronymic',
        'birthday_date',
        'email',
        'tel',
        'login',
        'password',
        'avatar',
        'balance_bon',
        'bonus_program_id',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role() {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string|array $roles): bool {
        $roles = is_string($roles) ? [$roles] : $roles;
        return in_array($this->role->name, $roles);
    }

    public function autos() {
        return $this->hasMany(Auto::class);
    }

    public function bonus_program() {
        return $this->belongsTo(BonusProgram::class);
    }

    public function full_name () {
        return $this->last_name . ' ' . $this->first_name . ' ' . $this->patronymic;
    }

    public function worker()
    {
        return $this->hasOne(Worker::class);
    }

}
