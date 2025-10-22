<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\SparePartUsage;
use App\Models\SparePart;
use App\Models\StockHistory;

class SparePartUsageController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'machine_id'     => 'required|exists:machines,id',
            'spare_part_id'  => 'required|exists:spare_parts,id',
            'quantity_used'  => 'required|integer|min:1',
            'notes'          => 'required|string',
            'recorded_by'    => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        //Menyimpan seluruh data sesuai tabel dengan transaction agar data tersimpan bersamaan (kalau error, semua ga kesimpan)
        $usage = DB::transaction(function () use ($request) {

            $sparePart = SparePart::findOrFail($request->spare_part_id);
            $oldStock  = $sparePart->current_stock;
            $newStock  = $oldStock - $request->quantity_used;

            $usage = SparePartUsage::create([
                'machine_id'    => $request->machine_id,
                'spare_part_id' => $request->spare_part_id,
                'quantity_used' => $request->quantity_used,
                'notes'         => $request->notes,
                'recorded_by'   => $request->recorded_by,
                'usage_date'    => now(),
            ]);

            $sparePart->update([
                'current_stock' => $newStock,
                'last_updated'  => now(),
            ]);

            return $usage;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Penggunaan spare part berhasil dicatat.',
            'data' => $usage
        ], 201);
    }
}
