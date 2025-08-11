<!-- start navbar -->
<div class="md:fixed md:w-full md:top-0 md:z-20 flex flex-row flex-wrap items-center bg-white p-6 border-b border-gray-300">
    
    <!-- logo -->
    <div class="flex-none w-56 flex flex-row items-center">
      <img src="{{ asset('img/logoo.jpeg') }}" class="w-10 flex-none rounded mr-2">
      <strong class="capitalize ml-1 flex-1">nasi padangs</strong>

      <button id="sliderBtn" class="flex-none text-right text-gray-900 hidden md:block">
        <i class="fad fa-list-ul"></i>
      </button>
    </div>
    <!-- end logo -->   
    
    <!-- navbar content toggle -->
    <button id="navbarToggle" class="hidden md:block md:fixed right-0 mr-6">
      <i class="fad fa-chevron-double-down"></i>
    </button>
    <!-- end navbar content toggle -->

    <!-- navbar content -->
    <div id="navbar" class="animated md:hidden md:fixed md:top-0 md:w-full md:left-0 md:mt-16 md:border-t md:border-b md:border-gray-200 md:p-10 md:bg-white flex-1 pl-3 flex flex-row flex-wrap justify-between items-center md:flex-col md:items-center">
      <!-- left -->
      <div class="text-gray-600 md:w-full md:flex md:flex-row md:justify-evenly md:pb-10 md:mb-10 md:border-b md:border-gray-200">
        <a class="mr-2 transition duration-500 ease-in-out hover:text-gray-900" href="#" title="email"><i class="fad fa-envelope-open-text"></i></a>        
        <a class="mr-2 transition duration-500 ease-in-out hover:text-gray-900" href="#" title="email"><i class="fad fa-comments-alt"></i></a>        
        <a class="mr-2 transition duration-500 ease-in-out hover:text-gray-900" href="#" title="email"><i class="fad fa-check-circle"></i></a>        
        <!-- Tombol Kalender dengan class khusus -->
        <a id="calendarExclamation" class="calendar-icon mr-2 transition duration-500 ease-in-out hover:text-gray-900" href="#" title="calendar">
          <i class="fad fa-calendar-exclamation"></i>
        </a>        
      </div>
      <!-- end left -->  
      
      <!-- Modal Kalender -->
      <div id="calendarModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center opacity-0 transition-opacity duration-500">
        <div class="bg-white p-6 rounded shadow-lg w-96">
          <h2 class="text-xl font-semibold mb-4">Pilih Tanggal</h2>

          <!-- Kalender (gunakan JS untuk menambahkan tanggal) -->
          <div id="calendar" class="calendar"></div>

          <button class="close-modal-btn mt-4 bg-red-500 text-white p-2 w-full rounded hover:bg-red-600">Tutup</button>
        </div>
      </div>

      <!-- right -->
      <div class="flex flex-row-reverse items-center"> 

        <!-- user -->
        <div class="dropdown relative md:static">

          <button class="menu-btn focus:outline-none focus:shadow-outline flex flex-wrap items-center">
            <div class="w-8 h-8 overflow-hidden rounded-full">
              <img class="w-full h-full object-cover" src="{{ asset('img/user.svg') }}" >
            </div> 

            <div class="ml-2 capitalize flex ">
              <h1 class="text-sm text-gray-800 font-semibold m-0 p-0 leading-none">
                @auth
                    {{ Auth::user()->name }}
                @else
                    Guest
                @endauth</h1>
              <i class="fad fa-chevron-down ml-2 text-xs leading-none"></i>
            </div>                        
          </button>

          <button class="hidden fixed top-0 left-0 z-10 w-full h-full menu-overflow"></button>

          <div class="text-gray-500 menu hidden md:mt-10 md:w-full rounded bg-white shadow-md absolute z-20 right-0 w-40 mt-5 py-2 animated faster">

            <!-- item -->
            <a class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out" href="#">
              <i class="fad fa-user-edit text-xs mr-1"></i> 
              edit my profile
            </a>     
            <!-- end item -->

            <!-- item -->
            <a class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out" href="#">
              <i class="fad fa-inbox-in text-xs mr-1"></i> 
              my inbox
            </a>     
            <!-- end item -->

            <!-- item -->
            <a class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out" href="#">
              <i class="fad fa-badge-check text-xs mr-1"></i> 
              tasks
            </a>     
            <!-- end item -->

            <!-- item -->
            <a class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out" href="#">
              <i class="fad fa-comment-alt-dots text-xs mr-1"></i> 
              chats
            </a>     
            <!-- end item -->

            <hr>

            <!-- item -->
            <a class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="fad fa-user-times text-xs mr-1"></i> 
              log out
            </a>     
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <!-- end item -->

          </div>
        </div>
        <!-- end user -->

       <!-- notification -->
      <div class="dropdown relative mr-5 md:static">
        <button class="text-gray-500 menu-btn p-0 m-0 hover:text-gray-900 focus:text-gray-900 focus:outline-none transition-all ease-in-out duration-300">
          <i class="fad fa-bells"></i>
        </button>

        <button class="hidden fixed top-0 left-0 z-10 w-full h-full menu-overflow"></button>

        <div class="menu hidden rounded bg-white md:right-0 md:w-full shadow-md absolute z-20 right-0 w-96 mt-5 py-2 animated faster">
          <!-- top -->
          <div class="px-4 py-2 flex flex-row justify-between items-center capitalize font-semibold text-sm">
            <h1>Meja Status</h1>
          </div>
          <hr>
          <!-- end top -->

          <!-- body -->
          <div class="px-4 py-4"> <!-- Menambahkan jarak antara isi dan header/footer -->
            <!-- Grid Layout -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4"> <!-- 2 kolom di mobile, 3 kolom di desktop -->
              @foreach ($tables->take(4) as $table) <!-- Membatasi data yang ditampilkan hingga 4 -->
              <div class="flex flex-row items-center bg-white p-4 rounded shadow-md" id="table-{{ $table->id }}">
                <div class="px-3 py-2 rounded mr-3 bg-gray-100 border border-gray-300">
                  <i class="fad fa-chair text-sm"></i>
                </div>
                <div>
                  <h1 class="text-sm font-semibold">Meja {{ $table->table_number }}</h1>
                  <p class="text-xs flex items-center">
                    <span class="text-xs font-semibold {{ $table->is_occupied ? 'text-red-500' : 'text-green-500' }}">
                      {{ $table->is_occupied ? 'Terisi' : 'Kosong' }}
                    </span>
                    <i class="fad fa-exchange-alt ml-2 text-teal-500 cursor-pointer" onclick="changeStatus({{ $table->id }})"></i>
                  </p>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          <!-- end body -->

          <!-- bottom -->
          <hr>
          <div class="px-4 py-2 mt-2">
            <a href="#" class="border border-gray-300 block text-center text-xs uppercase rounded p-1 hover:text-teal-500 transition-all ease-in-out duration-500" data-modal-target="modal-all-tables">
              Lihat Semua
            </a>
          </div>
          <!-- end bottom -->
        </div>
      </div>
      <!-- end notification -->

      <!-- Modal -->
      <div id="modal-all-tables" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex justify-center items-center transition-opacity duration-300 ease-in-out">
        <div class="bg-white p-6 rounded-lg shadow-md w-128 opacity-0 transform translate-y-10 transition-all duration-300 ease-in-out relative">
          <!-- Close Button (X) -->
          <div class="px-4 py-2 flex flex-row justify-between items-center capitalize font-semibold text-sm relative">
            <h1>Semua Meja</h1>
            <!-- Tombol Tutup (X) -->
            <button class="absolute top-0 right-0 p-2 text-gray-500 hover:text-gray-700" id="close-modal" type="button">
              <i class="fas fa-times"></i> <!-- Tombol X -->
            </button>
          </div>
          <hr class="mb-3">
          <div class="grid grid-cols-5 gap-4"> <!-- Menampilkan 5 item per baris -->
            @foreach ($tables as $table)
            <div class="flex flex-row items-center bg-white p-4 rounded shadow-md"  id="table-{{ $table->id }}">
              <div class="px-3 py-2 rounded mr-3 bg-gray-100 border border-gray-300">
                <i class="fad fa-chair text-sm"></i>
              </div>
              <div>
                <h1 class="text-sm font-semibold">Meja {{ $table->table_number }}</h1>
                <p class="text-xs flex items-center">
                  <span class="text-xs font-semibold {{ $table->is_occupied ? 'text-red-500' : 'text-green-500' }}">
                    {{ $table->is_occupied ? 'Terisi' : 'Kosong' }}
                  </span>
                  <i class="fad fa-exchange-alt ml-2 text-teal-500 cursor-pointer" onclick="changeStatus({{ $table->id }})"></i>
                </p>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Modal Kalkulator Navbar -->
      <div id="calculatorModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center opacity-0 transition-opacity duration-500">
        <div class="bg-white p-6 rounded shadow-lg w-96">
          <h2 class="text-xl font-semibold mb-4">Kalkulator</h2>
          
          <!-- Layar kalkulator -->
          <input type="text" id="expression" class="border p-2 w-full mb-4 text-right font-semibold text-xl" readonly>
          
          <!-- Tombol Kalkulator -->
          <div class="grid grid-cols-4 gap-2">
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('7')">7</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('8')">8</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('9')">9</button>
            <button class="bg-teal-500 text-white p-2 rounded" onclick="appendToExpression('/')">/</button>

            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('4')">4</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('5')">5</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('6')">6</button>
            <button class="bg-teal-500 text-white p-2 rounded" onclick="appendToExpression('*')">*</button>

            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('1')">1</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('2')">2</button>
            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('3')">3</button>
            <button class="bg-teal-500 text-white p-2 rounded" onclick="appendToExpression('-')">-</button>

            <button class="bg-gray-200 p-2 rounded" onclick="appendToExpression('0')">0</button>
            <button class="bg-gray-200 p-2 rounded" onclick="clearExpression()">C</button>
            <button class="bg-teal-500 text-white p-2 rounded" onclick="calculate()">=</button>
            <button class="bg-teal-500 text-white p-2 rounded" onclick="appendToExpression('+')">+</button>
          </div>

          <!-- Hasil kalkulasi -->
          <div id="result" class="mt-4 text-right font-semibold text-xl"></div>

          <button class="mt-4 bg-red-500 text-white p-2 w-full" onclick="closeModal()">Tutup</button>
        </div>
      </div>

      <!-- Icon untuk membuka modal -->
      <div class="dropdown relative mr-5 md:static">
        <button class="text-gray-500 menu-btn p-0 m-0 hover:text-gray-900 focus:text-gray-900 focus:outline-none transition-all ease-in-out duration-300" onclick="openModal()">
          <i class="fad fa-calculator-alt"></i>
        </button>
      </div>
      </div>
      <!-- end right -->
    </div>
    <!-- end navbar content -->

  </div>
<!-- end navbar -->

<!-- Script untuk menampilkan dan menyembunyikan kalkulator -->
<script>
// Fungsi untuk membuka modal kalkulator
function openModal() {
  const modal = document.getElementById('calculatorModal');
  modal.classList.remove('hidden');
  setTimeout(() => {
    modal.classList.add('opacity-100');
  }, 10); // Menambahkan efek transisi setelah modal ditampilkan
}

// Fungsi untuk menutup modal kalkulator
function closeModal() {
  const modal = document.getElementById('calculatorModal');
  modal.classList.remove('opacity-100');  // Menghilangkan opacity
  setTimeout(() => {
    modal.classList.add('hidden');  // Menyembunyikan modal setelah transisi selesai
  }, 500); // Waktu yang sama dengan durasi transisi untuk memastikan transisi selesai
}

// Fungsi untuk menambahkan angka atau operator ke layar ekspresi
function appendToExpression(value) {
  const expression = document.getElementById('expression');
  expression.value += value;
}

// Fungsi untuk menghapus ekspresi (clear)
function clearExpression() {
  document.getElementById('expression').value = '';
  document.getElementById('result').innerText = '';
}

// Fungsi untuk menghitung ekspresi menggunakan Math.js
function calculate() {
  const expression = document.getElementById('expression').value;
  try {
    const result = math.evaluate(expression);
    document.getElementById('result').innerText = `Hasil: ${result}`;
  } catch (error) {
    document.getElementById('result').innerText = 'Ekspresi tidak valid!';
  }
}

</script>

