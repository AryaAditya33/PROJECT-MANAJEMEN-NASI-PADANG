<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <header class="bg-[#3bb3a9] text-white py-6 rounded-lg shadow-md mb-8">
            <div class="flex items-center justify-between px-6">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('img/logo_menu.webp') }}" alt="Logo Nasi Padang" class="w-16 h-16 rounded-full shadow">
                    <div>
                        <h1 class="text-4xl font-bold">Menu Digital Nasi Padang</h1>
                        <p class="text-sm text-gray-100 mt-1 italic">"Lezat, Mengenyangkan, dan Otentik!"</p>
                    </div>
                </div>
                <!-- Alamat -->
                <div class="text-right">
                    <p class="text-lg font-semibold">Alamat:</p>
                    <p class="text-sm">Jl. Merdeka No. 123, Jakarta</p>
                    <p class="text-sm">Telp: (0751) 123-456</p>
                </div>
            </div>
        </header>

        <!-- Daftar Menu -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($menus as $menu)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-1 flex flex-col items-center p-4">
                    <!-- Gambar Menu -->
                    <div class="relative w-full h-40 overflow-hidden rounded-md mb-4">
                        <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                    </div>

                    <!-- Nama dan Deskripsi -->
                    <h2 class="text-lg font-semibold text-gray-800">{{ $menu->name }}</h2>
                    <p class="text-gray-600 text-sm text-center mt-2">{{ $menu->description }}</p>

                    <!-- Harga -->
                    <p class="text-xl font-bold text-[#4fd1c5] mt-4">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
</body>
</html>
