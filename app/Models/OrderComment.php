<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderComment extends Model
{
    protected $fillable = [
        'order_id',
        'author_name',
        'text',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

