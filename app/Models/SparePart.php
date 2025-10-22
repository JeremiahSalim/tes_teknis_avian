<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{

    public $timestamps = false;
    protected $fillable = [
        'part_code',
        'part_name',
        'category',
        'current_stock',
        'minimum_stock',
        'price',
        'last_updated'
    ];

    //Alasan: 1 SpartPart memiliki banyak SparePartUsage
    public function usages(){
        return $this->hasMany(SparePartUsage::class);
    }

    public function histories(){
        return $this->hasMany(StockHistory::class);
    }
}
