<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    // Method untuk mengubah status meja
    public function changeStatus(Request $request, Table $table)
    {
        // Ubah status meja
        $table->is_occupied = !$table->is_occupied; // Toggle status
        $table->save(); // Simpan perubahan

        // Kembalikan respons JSON dengan status terbaru
        return response()->json([
            'is_occupied' => $table->is_occupied
        ]);
    }
    public function checkTableStatus($tableNumber)
    {
        $table = Table::where('table_number', $tableNumber)->first();
        return response()->json(['is_occupied' => $table ? $table->is_occupied : 0]);
    }

    public function getAvailableTables()
    {
        $availableTables = Table::where('is_occupied', 0)->get(['table_number']);
        return response()->json($availableTables);
    }

}
