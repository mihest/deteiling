<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'text',
        'order_id',
        'rating',
        'cause',
        'rejection_message',
        'manager_id',
        'moderated_by_user_id',
        'date_public',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function manager()
    {
        return $this->belongsTo(Worker::class, 'manager_id');
    }

    public function moderatedByUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'moderated_by_user_id');
    }
}
