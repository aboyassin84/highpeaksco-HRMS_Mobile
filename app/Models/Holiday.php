<?php
// app/Models/Holiday.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $table = 'tzqjcipe_HRMS.holidays';
    
    protected $fillable = [
        'name',
        'date',
        'is_recurring'
    ];
}