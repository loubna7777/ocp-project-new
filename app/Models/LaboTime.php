<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaboTime extends Model
{
   
    protected $fillable = [
        'operation_id',
        'heure',
        'p2o5',
        'se',
        'h2o',
        'acide',
        'mm4',
        'mm315',
        'mm25',
        'mm2'
    ];

  
    public function operation()
    {
        return $this->belongsTo(Operation::class);
    }
}