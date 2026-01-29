<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRecord extends Model
{
    protected $fillable = [
        'date_start',
        'date_end',
        'employee_id',
        'position_id',
        'department_id',
        'salary'
    ];

     public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

     public function position()
    {
        return $this->belongsTo(Position::class);
    }

     public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
