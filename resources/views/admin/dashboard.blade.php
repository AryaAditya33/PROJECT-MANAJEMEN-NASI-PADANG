@include('Admin.partials.head')


@include('Admin.partials.navbar')


<div class="h-screen flex flex-row flex-wrap">
  
  @include('admin.partials.sidebar')

    <div class="bg-gray-100 flex-1 p-6 md:mt-16"> 

        <nav class="flex mb-4 text-sm text-gray-600" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
                <a href="{{ route('admin.produk.index') }}" class="flex items-center text-dark-600 hover:text-blue-800">
                <svg class="w-4 h-4 mr-1 mb-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0L3 8.586V17a1 1 0 001 1h4a1 1 0 001-1v-4h2v4a1 1 0 001 1h4a1 1 0 001-1V8.586l-6.293-6.293z"></path>
                </svg>
                Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-gray-800">Dashboard</span>
                </div>
            </li>
            </ol>
        </nav>

        <div x-data="{ open: false, openPesananCalculator: false }" class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Card Trigger -->
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">
        <div>
            <h3 class="text-xl font-semibold text-gray-700">Buat Pesanan Baru</h3>
            <p class="text-gray-500 mt-2">Klik tombol di kanan untuk mencatat pesanan baru</p>
        </div>
        <!-- Button to Trigger Modal -->
        <button @click="open = true" class="bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </div>

    <div x-show="open"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        x-cloak
        class="fixed inset-0 flex justify-center items-center z-40">

        <!-- Background Overlay -->
        <div x-show="open"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-50"
            x-transition:leave="transition-opacity duration-200"
            x-transition:leave-start="opacity-50"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-gray-600 bg-opacity-50 z-40"></div>

        <!-- Modal Content -->
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg z-50">
            <div class="flex justify-between items-center border-b pb-4">
                <h2 class="text-lg font-bold text-gray-700">Form Pencatatan Pesanan</h2>
                <button @click="open = false" class="text-gray-600 text-xl p-2 rounded-lg hover:bg-gray-200">×</button>
            </div>
            <form action="{{ route('orders.store') }}" method="POST" class="mt-4">
                @csrf

                <!-- Nama Pembeli dan Tipe Pesanan (2 Kolom) -->
                <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mb-4">
                    <!-- Nama Pembeli -->
                    <div>
                        <label for="customer_name" class="block text-sm font-semibold text-gray-700">Nama Pembeli</label>
                        <input type="text" id="customer_name" name="customer_name" class="mt-2 block w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan Nama Pembeli" required />
                    </div>

                    <!-- Tipe Pesanan -->
                    <div>
                        <label for="order_type" class="block text-sm font-semibold text-gray-700">Tipe Pesanan</label>
                        <select name="order_type" id="order_type" class="mt-2 block w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="toggleFields()" required>
                            <option value="dine_in">Makan di Tempat</option>
                            <option value="takeaway">Bawa Pulang</option>
                        </select>
                    </div>
                </div>

                <!-- Pemilihan Menu -->
                <div class="mb-4">
                    <label for="products" class="block text-sm font-semibold text-gray-700">Pilih Menu</label>
                    <select name="products[]" id="products" multiple class="mt-2 block w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" class="py-2 border-b border-gray-300">{{ $menu->name }} - Rp{{ number_format($menu->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    <small class="block mt-2 text-sm text-gray-500">Ctrl+Klik untuk memilih beberapa menu</small>
                </div>

                <!-- Additional Fields -->
                <div class="mb-4" id="additional-field">
                    <!-- Konten dinamis akan ditambahkan melalui JavaScript -->
                </div>

                <!-- Additional Buttons -->
                <div class="flex justify-end items-center mt-4">
                    <button type="submit" class="py-2 px-4 bg-blue-600 mr-1 text-white rounded-lg hover:bg-blue-700 transition-all duration-300">Simpan Pesanan</button>
                    <button type="button" @click="openPesananCalculator = true" class="py-2 px-4 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-300" onclick="">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6a2 2 0 012 2v14a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 11h6M11 15h2M13 15h2" />
                        </svg>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Modal Kalkulator yang Terpisah dengan Fitur Drag -->
    <div x-show="openPesananCalculator"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        x-cloak
        id="modal-kalkulator"
        class="fixed inset-0 flex justify-center items-center z-40">

        <!-- Background Overlay -->
        <div x-show="openPesananCalculator"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-50"
            x-transition:leave="transition-opacity duration-200"
            x-transition:leave-start="opacity-50"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-gray-600 bg-opacity-50 z-40"></div>

        <!-- Modal Content -->
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg z-50" id="calculator-content" style="position: absolute;">
            <div class="flex justify-between items-center border-b pb-4">
                <h2 class="text-lg font-bold text-gray-700">Kalkulator Pesanan</h2>
                <button @click="openPesananCalculator = false" class="text-gray-600 text-xl p-2 rounded-lg hover:bg-gray-200">×</button>
            </div>
            <div class="p-4">
                <div id="calculator">
                    <!-- Konten kalkulator di sini -->
                    <input type="text" id="display" class="w-full p-2 text-xl text-right border rounded-lg mb-4" disabled />

                    <div class="grid grid-cols-4 gap-4">
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('1')">1</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('2')">2</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('3')">3</button>
                        <button class="bg-blue-600 text-white p-3 rounded-lg" onclick="addToDisplay('+')">+</button>

                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('4')">4</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('5')">5</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('6')">6</button>
                        <button class="bg-blue-600 text-white p-3 rounded-lg" onclick="addToDisplay('-')">-</button>

                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('7')">7</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('8')">8</button>
                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('9')">9</button>
                        <button class="bg-blue-600 text-white p-3 rounded-lg" onclick="addToDisplay('*')">*</button>

                        <button class="bg-gray-200 p-3 rounded-lg" onclick="addToDisplay('0')">0</button>
                        <button class="bg-blue-600 text-white p-3 rounded-lg" onclick="clearDisplay()">C</button>
                        <button class="bg-blue-600 text-white p-3 rounded-lg" onclick="calculateTotal()">=</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 grid grid-cols-2 md:grid-cols-2 gap-6">
    <!-- Card Orders (Dine In & Takeaway) -->
    <div class="w-full md:w-1/2">
    <div class="bg-white p-6 rounded-lg shadow-md mb-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-semibold text-gray-700">Daftar Pesanan</h3>
            <div class="flex items-center space-x-2">
                <!-- Switch Button untuk filter Dine In -->
                <button id="dine-in-btn" class="toggle-btn bg-blue-600 text-white py-2 px-4 rounded-lg">
                    Dine In
                </button>
                <!-- Switch Button untuk filter Takeaway -->
                <button id="takeaway-btn" class="toggle-btn bg-green-600 text-white py-2 px-4 rounded-lg">
                    Takeaway
                </button>
            </div>
        </div>
        <hr class="mb-4">
        <div class="pb-4 fade-bottom" id="order-list">
            @if ($orders->isEmpty())
                <div class="flex items-center justify-center text-gray-500">
                    <img src="{{ asset('img/empty.svg') }}" alt="No Orders" class="w-24 h-24 mr-3">
                    <p>Belum Ada Pesanan</p>
                </div>
            @else
                <!-- Tampilkan pesanan jika ada -->
                <div class="fade-in scrollable-orders">
                    @foreach ($orders as $order)
                    <div class="order-item mb-6 p-4 border border-gray-200 rounded-lg shadow-sm order-item-{{ $order->id }} @if ($order->table_number) dine_in @else takeaway @endif">
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="text-sm text-gray-500"><strong>ID Pembeli:</strong></p>
                                <p class="font-medium text-gray-700">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">
                                    <strong>{{ $order->table_number ? 'Nomor Meja:' : 'Nomor Antrian:' }}</strong>
                                </p>
                                <p class="font-medium text-gray-700">
                                    {{ $order->table_number ?? $order->queue_number }}
                                </p>
                            </div>
                            <div class="text-right mt-1">
                                <span class="text-sm px-2 py-1 rounded-full {{ $order->table_number ? 'bg-blue-200 text-blue-800' : 'bg-green-200 text-green-800' }}">
                                    {{ $order->table_number ? 'Dine In' : 'Takeaway' }}
                                </span>
                            </div>
                        </div>
                        <!-- Menampilkan daftar item pesanan -->
                        @if ($order->items && $order->items->isNotEmpty())
                        <div class="mt-4">
                            <p class="text-sm text-gray-500"><strong>Pesanan:</strong></p>
                            @foreach ($order->items as $orderItem)
                            <div class="flex justify-between text-gray-700 text-sm">
                                <span>{{ $orderItem->menu->name }} (x{{ $orderItem->quantity }})</span>
                                <span>Rp {{ number_format($orderItem->menu->price * $orderItem->quantity, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        <!-- Footer dengan tombol kalkulator -->
                        <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                            <button onclick="updateCalculatorSubtotal({{ $order->id }}, {{ $order->items->sum(fn($item) => $item->menu->price * $item->quantity) }})" class="bg-indigo-600 text-white py-1 px-3 text-sm rounded-lg hover:bg-blue-700 transition duration-200">
                                Hitung
                            </button>
                            <form action="{{ route('orders.complete', $order->id) }}" method="POST" class="complete-order-form">
                                @csrf
                                @method('POST')
                                <button type="submit" style="margin-right:95px;" class="bg-teal-600 mt-4 mr-10 text-white py-1 px-3 text-sm rounded-lg hover:bg-green-700 transition duration-200">
                                    Tandai Selesai
                                </button>
                            </form>
                            <div class="text-sm text-gray-500">
                                <strong>Subtotal:</strong> Rp {{ number_format($order->items->sum(fn($item) => $item->menu->price * $item->quantity), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>


    <!-- Card Calculator -->
    <div class="w-full md:w-1/2">
        <div class="bg-white p-6 rounded-lg shadow-md mb-4">
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Kalkulator</h3>
            <hr class="mb-4">
            <div id="calculator-display" class="text-center text-gray-700 mb-4">
                <p class="text-sm">Subtotal akan muncul di sini</p>
            </div>
            <div class="grid grid-cols-4 gap-2">
                <!-- Calculator Buttons -->
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('7')">7</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('8')">8</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('9')">9</button>
                <button class="bg-blue-500 text-white py-2 text-lg font-bold rounded" onclick="setOperation('/')">/</button>

                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('4')">4</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('5')">5</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('6')">6</button>
                <button class="bg-blue-500 text-white py-2 text-lg font-bold rounded" onclick="setOperation('*')">*</button>

                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('1')">1</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('2')">2</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('3')">3</button>
                <button class="bg-blue-500 text-white py-2 text-lg font-bold rounded" onclick="setOperation('-')">-</button>

                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="appendToDisplay('0')">0</button>
                <button class="bg-gray-200 py-2 text-lg font-bold rounded" onclick="clearDisplay()">C</button>
                <button class="bg-green-500 text-white py-2 text-lg font-bold rounded" onclick="calculateResult()">=</button>
                <button class="bg-blue-500 text-white py-2 text-lg font-bold rounded" onclick="setOperation('+')">+</button>
            </div>
            <div class="mt-4">
                <input type="text" id="calc-display" class="w-full p-2 border border-gray-300 rounded-lg text-right text-lg" readonly>
            </div>
        </div>
    </div>
</div>

</div>

<script>
    let currentSubtotal = 0;
    let currentInput = '';
    let operation = null;

    function updateCalculatorSubtotal(orderId, subtotal) {
        currentSubtotal = subtotal;
        const calculatorDisplay = document.getElementById('calculator-display');
        calculatorDisplay.innerHTML = `
            <p class="text-sm text-gray-500">ID Pesanan: <strong>${orderId}</strong></p>
            <p class="text-xl font-semibold text-gray-800">Subtotal: Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</p>
        `;
        document.getElementById('calc-display').value = '';
        currentInput = '';
    }

    function appendToDisplay(value) {
        currentInput += value;
        document.getElementById('calc-display').value = currentInput;
    }

    function setOperation(op) {
        if (currentInput) {
            operation = op;
        }
    }

    function calculateResult() {
        if (currentInput && operation === '-') {
            const cash = parseFloat(currentInput);
            const change = cash - currentSubtotal;
            currentInput = change.toString();
            document.getElementById('calc-display').value = currentInput;
            operation = null;
        }
    }

    function clearDisplay() {
        currentInput = '';
        document.getElementById('calc-display').value = '';
    }
</script>


@include('Admin.partials.js')
@include('Admin.partials.footer')
