<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartUsage extends Model
{
    protected $table = 'spare_part_usage';

    public $timestamps = true;
    const UPDATED_AT = null;

    protected $fillable =
    [
        'machine_id',
        'spare_part_id',
        'quantity_used',
        'usage_date',
        'notes',
        'recorded_by'
    ];

    //1 data Sparepart Usage dimiliki 1 Mesin
    public function machine(){
        return $this->belongsTo(Machine::class);
    }

    //1 data Sparepart Usage dimiliki 1 SparePart
    public function sparePart(){
        return $this->belongsTo(SparePart::class);
    }
}
