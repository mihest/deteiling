<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'date_of_visit',
        'auto_id',
        'date_add_order',
        'time_of_visit',
        'service',
        'total_cost',
        'customer_status',
        'master_id',
        'rejection_reason',
        'rejection_comment',
        'reschedule_reason',
    ];

    public function auto()
    {
        return $this->belongsTo(Auto::class);
    }

    public function services()
    {
        return $this->hasMany(ListServicesInOrder::class);
    }

    public function master()
    {
        return $this->belongsTo(Worker::class, 'master_id');
    }

    public function comments()
    {
        return $this->hasMany(OrderComment::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}

