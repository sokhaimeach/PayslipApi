<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'EmployeeTbl';

    protected $primaryKey = 'employee_id';

    public $timestamps = false;

    protected $fillable = [
        'employee_name',
        'employee_code',
        'gender',
        'start_date',
        'position_id',
    ];
}