<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoModel extends Model
{
    protected $table = 'models';

    protected $fillable = [
        'name',
        'brand_id',
    ];
    public $timestamps = false;

    public function brand() {
        return $this->belongsTo(Brand::class);
    }
}
