<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Table;

class Dashboard extends Controller
{
    public function index()
    {
        // Ambil nomor antrian terakhir untuk pesanan bawa pulang
        $lastQueueNumber = Order::where('order_type', 'takeaway')
        ->whereNotNull('queue_number')
        ->max('queue_number');

        // Tentukan nomor antrian berikutnya
        $nextQueueNumber = $lastQueueNumber ? $lastQueueNumber + 1 : 1;

        // Ambil menu untuk ditampilkan di form
        $menus = Menu::all();
        $tables = Table::all(); // Ambil semua data meja
        $orders = Order::where('is_paid', false)->get();
         // Ambil pesanan dine-in yang belum dibayar
        $dineInOrders = Order::where('order_type', 'dine_in')->where('is_paid', false)->get();

        // Ambil pesanan takeaway yang belum dibayar
        $takeawayOrders = Order::where('order_type', 'takeaway')->where('is_paid', false)->get();

        // Kirim data ke view dashboard
        return view('admin.dashboard', compact('nextQueueNumber', 'menus', 'tables', 'orders', 'dineInOrders', 'takeawayOrders'));
            }

    
}
