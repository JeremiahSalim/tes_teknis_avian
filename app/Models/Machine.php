<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{

    public $timestamps = true; // still use timestamps
    const UPDATED_AT = null;
    
    protected $fillable =
    [
        'machine_code',
        'machine_name',
        'location',
        'status'
    ];

    //Alasan: Karena 1 machine bisa memiliki banyak SparePartUsage
    public function usages(){
        return $this->hasMany(SparePartUsage::class);
    }
}
