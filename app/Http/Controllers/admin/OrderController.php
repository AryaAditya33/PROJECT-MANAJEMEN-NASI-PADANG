<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Simpan pesanan
        $order = new Order();
        $order->customer_name = $request->customer_name;
        $order->order_type = $request->order_type;
        $order->is_paid = false;

        // Jika makan di tempat, tentukan nomor meja
        if ($request->order_type == 'dine_in') {
            $table = Table::where('is_occupied', false)->first();  // Ambil meja yang kosong
            if ($table) {
                $order->table_number = $table->table_number;
                $table->is_occupied = true;  // Tandai meja sebagai terisi
                $table->save();
            }
        }

        // Jika bawa pulang, otomatis berikan nomor antrian
        if ($request->order_type == 'takeaway') {
            $order->queue_number = $this->getNextQueueNumber();
        }

        $order->save(); // Simpan order

        // Simpan data produk ke order_items
        if ($request->has('products')) {
            foreach ($request->products as $productId) {
                $orderItem = new OrderItem(); // Pastikan OrderItem sudah didefinisikan
                $orderItem->order_id = $order->id; // Hubungkan dengan order yang baru disimpan
                $orderItem->product_id = $productId; // Set ID produk
                $orderItem->save(); // Simpan item pesanan
            }
        }

        return redirect()->route('admin.dashboard');
    }


    // Menambahkan method untuk mendapatkan nomor antrian berikutnya
    public function getNextQueueNumber()
    {
        // Ambil nomor antrian terakhir yang ada
        $lastOrder = Order::whereNotNull('queue_number')->latest()->first();

        // Tentukan nomor antrian berikutnya
        return $lastOrder ? $lastOrder->queue_number + 1 : 1;  // Jika tidak ada antrian sebelumnya, mulai dari 1
    }


    public function markAsPaid($orderId)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->is_paid = true;
            $order->save();

            // Jika makan ditempat, kembalikan nomor meja
            if ($order->order_type == 'dine_in' && $order->table_number) {
                $table = Table::where('table_number', $order->table_number)->first();
                if ($table) {
                    $table->is_occupied = false;  // Meja dikembalikan menjadi kosong
                    $table->save();
                }
            }

            return redirect()->route('orders.index');
        }

        return redirect()->back();
    }

    // Menampilkan form untuk membuat pesanan baru
    public function create()
    {
        // Ambil nomor antrian terakhir untuk pesanan bawa pulang
        $lastQueueNumber = Order::where('order_type', 'takeaway')
                                ->whereNotNull('queue_number')
                                ->max('queue_number');

        // Tentukan nomor antrian berikutnya
        $nextQueueNumber = $lastQueueNumber ? $lastQueueNumber + 1 : 1;

        // Ambil menu untuk ditampilkan di form
        $menus = Menu::all();

        return view('admin.orders.create', compact('menus', 'nextQueueNumber'));
    }

    public function completeOrder($orderId)
    {
        // Ambil order berdasarkan ID
        $order = Order::findOrFail($orderId);

        // Periksa apakah order masih pending
        if ($order->is_paid == false) {
            // Ubah status menjadi completed
            $order->status = 'completed'; // Anda bisa menambahkan status baru jika diperlukan
            $order->is_paid = true; // Tandai sudah dibayar
            $order->save();

            // Jika order merupakan makan di tempat, reset meja yang digunakan
            if ($order->order_type == 'dine_in') {
                $table = Table::where('table_number', $order->table_number)->first();
                if ($table) {
                    $table->is_occupied = false;  // Tandai meja kosong
                    $table->save();
                }
            }

            return redirect()->route('admin.dashboard')->with('success', 'Transaksi berhasil diselesaikan dan meja dikosongkan.');
        }

        return redirect()->route('admin.dashboard')->with('error', 'Order sudah diselesaikan sebelumnya.');
    }

}
