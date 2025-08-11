<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Table;

class Statistic extends Controller
{
    public function index()
    {
        $tables = Table::all(); // Ambil semua data meja
        return view('admin.statistic', compact('tables'));
    }
}
