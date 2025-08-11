@include('Admin.partials.head')
@include('Admin.partials.navbar')

<div class="h-screen flex flex-row flex-wrap">
    @include('admin.partials.sidebar')

    <div class="bg-gray-100 flex-1 p-6 md:mt-16">
        <!-- Feedback -->
        @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
        @endif

         <!-- Breadcrumb -->
    <nav class="flex mb-4 text-sm text-gray-600" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li>
          <a href="{{ route('admin.produk.index') }}" class="flex items-center text-dark-600 hover:text-blue-800">
            <svg class="w-4 h-4 mr-1 mb-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.707 2.293a1 1 0 00-1.414 0L3 8.586V17a1 1 0 001 1h4a1 1 0 001-1v-4h2v4a1 1 0 001 1h4a1 1 0 001-1V8.586l-6.293-6.293z"></path>
            </svg>
            Data Pemesanan
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-800">Penjualan</span>
          </div>
        </li>
      </ol>
    </nav>


<div class="bg-white p-4 rounded shadow-md">
    <!-- Card untuk Search dan Filter -->
    <div class="flex space-x-2 items-center mb-4">
        <!-- Filter Button -->
        <button type="button" onclick="toggleModal()"
            class="px-4 py-2 bg-teal-500 text-white rounded-md flex items-center gap-2">
            <i class="fas fa-filter"></i> Filter
        </button>

        <!-- Cetak Button dengan Icon -->
        <a href="" class="px-4 py-2 bg-yellow-500 text-white rounded-md flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak
        </a>

        <!-- Search Input (pindah ke sebelah kanan) -->
        <div class="ml-auto">
            <input type="text" id="searchInput" style="margin-left:500px" class="px-3 py-2 border border-gray-300 rounded-md" placeholder="Cari berdasarkan ID Pesanan" onkeyup="filterSearch()" />
        </div>

        <!-- Reset Filter Link -->
        <a href="{{ route('admin.data_penjualan.index') }}" class="px-4 py-2 text-gray-500 hover:text-gray-700 flex items-center gap-2">
            <i class="fas fa-undo"></i>
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                <tr>
                    <th scope="col" class="px-4 py-3">ID Pesanan</th>
                    <th scope="col" class="px-4 py-3">Tipe Order</th>
                    <th scope="col" class="px-4 py-3">Status</th>
                    <th scope="col" class="px-4 py-3">Total Produk</th>
                    <th scope="col" class="px-4 py-3">Tanggal Order</th>
                    <th scope="col" class="px-4 py-3">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="bg-white border-b text-gray-700">
                    <td class="px-4 py-3">{{ $order->id }}</td>
                    <td class="px-4 py-3 capitalize">
                        {{ $order->order_type == 'dine_in' ? 'Di tempat' : ($order->order_type == 'takeaway' ? 'Bawa Pulang' : $order->order_type) }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs font-medium rounded {{ $order->is_paid ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $order->is_paid ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $order->items->count() }}</td>
                    <td class="px-4 py-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <button onclick="toggleDetails({{ $order->id }})" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-xs">
                            Lihat Detail
                        </button>
                    </td>
                </tr>
                <tr id="details-{{ $order->id }}" class="hidden details-transition">
                    <td colspan="6" class="px-4 py-3 bg-gray-50">
                        <div class="bg-white p-4 border rounded-lg">
                            <h3 class="font-bold text-lg mb-4">Detail Produk</h3>
                            <div class="flex gap-6">
                                <div class="w-full">
                                    <ul class="space-y-3">
                                        @foreach ($order->items as $item)
                                            <li class="flex justify-between items-center">
                                                <span>{{ $item->menu->name ?? 'Nama tidak tersedia' }} (x{{ $item->quantity }})</span>
                                                <span>Rp {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <hr class="my-3">
                                    <div class="flex justify-between font-bold">
                                        <span>Total</span>
                                        <span>Rp {{ number_format($order->items->sum(function ($item) { return $item->menu ? $item->menu->price * $item->quantity : 0; }), 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-3 text-center text-gray-500">
                        Tidak ada data penjualan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>

<!-- Modal Filter -->
<div id="filterModal" class="fixed inset-0 z-50 bg-black hidden bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-96">
        <!-- Modal Header -->
        <div class="px-4 py-3 border-b mb-6 border-gray-300 flex justify-between items-center">
            <h2 class="text-lg font-semibold">Filter Data</h2>
        </div>
        <form id="filterForm">
            <!-- Tipe Order -->
            <div class="mb-4">
                <label for="order_type" class="block text-sm font-medium text-gray-700">Tipe Order</label>
                <select id="order_type" name="order_type" class="w-full p-2 border border-gray-300 rounded-md">
                    <option value="">Pilih Tipe Order</option>
                    <option value="dine_in">Di Tempat</option>
                    <option value="takeaway">Bawa Pulang</option>
                </select>
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="w-full p-2 border border-gray-300 rounded-md">
                    <option value="">Pilih Status</option>
                    <option value="paid">Sudah Dibayar</option>
                    <option value="unpaid">Belum Dibayar</option>
                </select>
            </div>

            <!-- Tanggal Order -->
            <div class="mb-4">
                <label for="date_order" class="block text-sm font-medium text-gray-700">Tanggal Order</label>
                <input type="date" id="date_order" name="date_order" class="w-full p-2 border border-gray-300 rounded-md">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="toggleModal()" class="px-4 py-2 bg-gray-500 text-white rounded-md">Tutup</button>
                <button type="submit" class="px-4 py-2 bg-indigo-500 text-white rounded-md">Terapkan</button>
            </div>
        </form>
    </div>
</div>
    </div>
</div>

@include('Admin.partials.footer')

<script>
    function toggleDetails(orderId) {
    const row = document.getElementById(`details-${orderId}`);
    const rowDetails = row.closest('tr');

    if (row.classList.contains('hidden')) {
        row.classList.remove('hidden');
        row.classList.add('show'); // Menampilkan detail produk dengan animasi transisi
        rowDetails.classList.add('highlight'); // Menambahkan highlight ke baris yang dibuka
    } else {
        row.classList.add('hidden'); // Menyembunyikan detail produk
        row.classList.remove('show');
        rowDetails.classList.remove('highlight'); // Menghapus highlight
    }
}


</script>

<!-- Scripts -->
<script>
    function toggleModal() {
    const modal = document.getElementById('filterModal');
    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.add('active');
        }, 10); // Tunggu sejenak agar transisi berjalan
    } else {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // Waktu sesuai durasi transisi CSS (300ms)
    }
}

    // Filter Search Function
    function filterSearch() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const idCell = row.querySelector('td:first-child');
            if (idCell && idCell.textContent.toLowerCase().includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<style>
    /* Efek saat membuka detail produk */
tr.highlight {
    background-color: #f5f5f5;
    transition: background-color 0.3s ease-in-out;
}

tr.highlight td {
    max-width: calc(100% - 90px); /* Menyesuaikan dengan margin-right:90px */
    overflow: hidden;
}

/* Animasi transisi pada detail produk */
tr.details-transition {
    transition: max-height 0.3s ease-out;
    overflow: hidden;
    max-height: 0; /* Mulai dengan tidak terlihat */
}

tr.details-transition.show {
    max-height: 500px; /* Atur tinggi maksimum saat menampilkan detail */
}

/* Sembunyikan row hanya dengan visibilitas */
tr.hidden {
    visibility: collapse; /* Memastikan elemen tetap ada, tapi tersembunyi */
}

#filterModal {
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

#filterModal.active {
    opacity: 1;
    pointer-events: auto;
}

#filterModal::before {
    content: '';
    position: absolute;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.3); /* Bayangan lebih halus */
    transition: opacity 0.3s ease;
    opacity: 0;
    z-index: -1; /* Pastikan di belakang modal */
}

#filterModal.active::before {
    opacity: 1;
}

</style>
