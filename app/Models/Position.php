<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ServiceRecord;

class Position extends Model
{ 
    protected $fillable = ['name'];
    
    public function serviceRecords(): HasMany
    {
        return $this->hasMany(\App\Models\ServiceRecord::class);
    }
}
