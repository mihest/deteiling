<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auto extends Model
{
    protected $fillable = [
        'year_release',
        'color_id',
        'user_id',
        'model_id',
        'state_registration_plate',
    ];

    public function model() {
        return $this->belongsTo(AutoModel::class, 'model_id');
    }

    public function color() {
        return $this->belongsTo(Color::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
