<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SparePart;
use App\Models\Machine;

class SparePartController extends Controller
{
    public function viewDashboard()
    {
        // Ambil semua category tanpa duplikasi untuk dropdown filter
        $categories = SparePart::select('category')->distinct()->pluck('category');

        // Ambil id dan nama pada tabel Machine untuk form
        $machines = Machine::all(['id', 'machine_name']); 

        // Ambil id dan nama pada tabel SparePart untuk form
        $spareParts = SparePart::all(['id', 'part_name']);

        return view('dashboard', compact('categories', 'machines', 'spareParts'));
    }

    public function index(Request $request)
    {
        $query = SparePart::query();

        // Search Logic
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('part_name', 'like', "%{$searchTerm}%")
                  ->orWhere('part_code', 'like', "%{$searchTerm}%");
            });
        }
        
        // Logic Filter Category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Logic Filter Status
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'critical') {
                $query->whereColumn('current_stock', '<=', 'minimum_stock');
            } else {
                $query->whereColumn('current_stock', '>', 'minimum_stock');
            }
        }

        $data = $query->get();
        return response()->json(['data' => $data]);
    }
}