@include('Admin.partials.head')

@include('Admin.partials.navbar')

<div class="h-screen flex flex-row flex-wrap">
  @include('admin.partials.sidebar')

  <div class="bg-gray-100 flex-1 p-6 md:mt-16"> 

    <!-- Alert untuk feedback -->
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
            Product Naspad
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-800">DAFTAR PRODUK</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Daftar Produk -->
    <div class="bg-white p-4 rounded shadow-md mb-8">
      <div class="flex items-center gap-2">
        <button
          class="bg-green-500 text-white px-4 py-2 mb-4 rounded shadow hover:bg-green-600 focus:outline-none flex items-center gap-2"
          onclick="toggleModal()">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
          </svg>
          Tambah Produk
      </button>
      <button
        class="bg-indigo-500 text-white px-4 py-2 mb-4 rounded shadow hover:bg-indigo-600 focus:outline-none flex items-center gap-2"
        onclick="window.print()">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path d="M6 2a2 2 0 00-2 2v3h12V4a2 2 0 00-2-2H6zM4 9a2 2 0 00-2 2v5h4v-3h8v3h4v-5a2 2 0 00-2-2H4zm2 7v2a2 2 0 002 2h4a2 2 0 002-2v-2H6z" />
          </svg>
          Cetak
      </button>
      <form action="{{ route('admin.produk.index') }}" method="GET" class="flex items-center gap-2 ml-auto">
        <input
          type="text"
          name="search"
          placeholder="Cari produk..."
          value="{{ request('search') }}"
          class="border rounded px-4 py-2"
        />
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M12.9 14.32a8 8 0 111.414-1.415l4.387 4.386a1 1 0 01-1.414 1.415l-4.387-4.386zm-4.9-1.32a6 6 0 100-12 6 6 0 000 12z" clip-rule="evenodd" />
          </svg>
          Cari
        </button>
      </form>
      </div>
      <!-- Tabel Produk -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
          <thead class="text-xs text-gray-700 uppercase bg-gray-200">
            <tr>
              <th scope="col" class="px-4 py-3">ID</th>
              <th scope="col" class="px-4 py-3">Nama Produk</th>
              <th scope="col" class="px-4 py-3">Deskripsi</th>
              <th scope="col" class="px-4 py-3">Harga</th>
              <th scope="col" class="px-4 py-3">Kategori</th>
              <th scope="col" class="px-4 py-3">Gambar</th>
            </tr>
          </thead>
          <tbody>
            @forelse($menus as $menu)
              <tr class="bg-white border-b text-gray-700">
                <td class="px-4 py-3">{{ $menu->id }}</td>
                <td class="px-4 py-3">{{ $menu->name }}</td>
                <td class="px-4 py-3">{{ $menu->description }}</td>
                <td class="px-4 py-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ $menu->category }}</td>
                <td class="px-4 py-3">
                  <img src="{{ asset('/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-16 h-16 object-cover rounded">
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-3 text-center text-gray-500">Tidak ada produk ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-center">
        {{ $menus->links() }}
      </div>
    </div>
  </div>

  <!-- Modal -->
<!-- Modal -->
<div
  id="modal"
  class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out"
>
  <div
    class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 mt-10 mb-10 transform scale-90 transition-transform duration-300 ease-in-out"
    id="modal-content"
  >
    <div class="flex justify-between items-center pb-4 border-b border-gray-300 mb-4">
      <h2 class="text-xl font-bold">Tambah Produk</h2>
      <button onclick="toggleModal()" class="text-gray-500 hover:text-gray-700">
        ✕
      </button>
    </div>
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
        <input type="text" name="name" id="name" class="w-full mt-1 p-2 border rounded" required>
      </div>
      <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" id="description" rows="4" class="w-full mt-1 p-2 border rounded" required></textarea>
      </div>
      <div class="mb-4">
        <label for="price" class="block text-sm font-medium text-gray-700">Harga</label>
        <input type="number" name="price" id="price" class="w-full mt-1 p-2 border rounded" required>
      </div>
      <div class="mb-4">
        <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
        <select name="category" id="category" class="w-full mt-1 p-2 border rounded" required>
          <option value="Lauk">Lauk</option>
          <option value="Minuman">Minuman</option>
          <option value="Tambahan">Tambahan</option>
        </select>
      </div>
      <div class="mb-4">
        <label for="image" class="block text-sm font-medium text-gray-700">Gambar Produk</label>
        <input type="file" name="image" id="image" class="w-full mt-1 p-2 border rounded" accept="image/*" required>
      </div>
      <button type="submit" class="bg-[#4fd1c5] text-white px-4 py-2 rounded hover:bg-[#3cb1a3]">
        Simpan Produk
      </button>
    </form>
  </div>
</div>


</div>

@include('Admin.partials.footer')
