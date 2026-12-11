<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $table = 'SalaryTbl';

    protected $primaryKey = 'salary_id';

    public $timestamps = false;

    protected $fillable = [
        'basic_salary',
        'allowance',
        'overtime',
        'employee_id',
        'status',
        'salary_month',
    ];
}