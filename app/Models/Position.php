<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $table = 'PositionTbl';

    protected $primaryKey = 'position_id';

    public $timestamps = false;

    protected $fillable = [
        'department_id',
        'position_name',
    ];
}