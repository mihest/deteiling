<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonusProgram extends Model
{
    protected $fillable = [
        'name',
        'from_sum_expenses',
        'to_sum_expenses',
        'sale',
        'basic_privileges',
    ];
}
