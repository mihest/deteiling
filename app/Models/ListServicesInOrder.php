<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListServicesInOrder extends Model
{
    protected $fillable = [
        'order_id',
        'service_id',
        'master_id',
        'start_date',
        'end_date',
        'comments',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
