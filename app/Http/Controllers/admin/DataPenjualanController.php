<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Table;

class DataPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data filter dari request
        $search = $request->get('search');
        $orderType = $request->get('order_type');
        $status = $request->get('status');
        $dateOrder = $request->get('date_order');
        $tables = Table::all(); // Ambil semua data meja

        // Ambil data orders beserta order_items dan menus
        $orders = Order::with(['items.menu']) // Eager load items dan menu
            ->when($search, function ($query, $search) {
                return $query->where('customer_name', 'like', "%{$search}%");
            })
            ->when($orderType, function ($query, $orderType) {
                return $query->where('order_type', $orderType);
            })
            ->when($status, function ($query, $status) {
                if ($status == 'paid') {
                    return $query->where('is_paid', true);
                } elseif ($status == 'unpaid') {
                    return $query->where('is_paid', false);
                }
            })
            ->when($dateOrder, function ($query, $dateOrder) {
                return $query->whereDate('created_at', $dateOrder);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Kembalikan data ke view dengan kompilen orders dan tables
        return view('admin.data_penjualan.index', compact('orders', 'tables'));
    }

}
