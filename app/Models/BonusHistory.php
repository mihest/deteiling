<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonusHistory extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'operation_type',
        'bonus_count',
        'date_add',
        'reason',
    ];

    protected $casts = [
        'operation_type' => 'boolean',
        'date_add' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
