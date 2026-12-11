<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deduction extends Model
{
    protected $table = 'DeductionTbl';

    protected $primaryKey = 'deduction_id';

    public $timestamps = false;

    protected $fillable = [
        'tax',
        'other_deduction',
        'type',
        'employee_id',
    ];
}