<?php
// app/Models/MonthlyPayrollExclusion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyPayrollExclusion extends Model
{
    protected $table = 'v_monthly_payroll_exclusions';
    
    protected $fillable = [
        'employee_id',
        'payroll_month',
        'reason'
    ];
}