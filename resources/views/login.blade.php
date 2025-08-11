<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="h-screen overflow-hidden flex items-center justify-center" style="background: #edf2f7;">
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login Page</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link rel="stylesheet" href="css/login.css">
        <script src="https://cdn.tailwindcss.com"></script>


    </head>
    <body style="font-family: 'Poppins', sans-serif;">  
        <div class="font-sans text-gray-900 antialiased">
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
                <!-- Badge jam -->
                <div class="relative w-full sm:max-w-md">
                    <div 
                        class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-[#4fd1c5] text-white text-lg font-bold px-4 py-2 rounded shadow flex items-center space-x-2">
                        <!-- Ikon jam -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span id="clock">00:00:00</span>
                    </div>
                </div>

                <div class="relative w-full sm:max-w-md mt-6 px-6 pt-2 pb-6  bg-white shadow-md overflow-hidden sm:rounded-lg">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="py-8 flex items-center justify-center space-x-4">
                            <img 
                                src="{{ asset('img/logoo.jpeg') }}" 
                                alt="Log In" 
                                class="w-20 h-20 rounded-full shadow transition transform duration-300 hover:shadow-lg hover:scale-110 hover:opacity-90"
                            />
                            <div class="flex flex-col">
                                <span class="text-2xl font-bold text-gray-700">Nasi Padang</span>
                                <span class="text-sm text-gray-500 italic">"Lezat, Mengenyangkan, dan Otentik!"</span>
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700" for="email" value="Email" />
                            <input type="email" 
                                name="email"
                                placeholder="Email"
                                class="w-full rounded-md py-2.5 px-4 border text-sm outline-[#7AE5DB]" />                        
                        </div>

                        <div class="mt-4">
                            <label class="block font-medium text-sm text-gray-700" for="password" value="Password" />
                            <div class="relative">
                                <input id="password" type="password" name="password" placeholder="Password" required autocomplete="current-password" class="w-full rounded-md py-2.5 px-4 border text-sm outline-[#7AE5DB]">

                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                                    <button type="button" id="togglePassword" class="text-gray-500 focus:outline-none focus:text-gray-600 hover:text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                                            <path d="M12 4.998c-1.836 0-3.356.389-4.617.971L3.707 2.293 2.293 3.707l3.315 3.316c-2.613 1.952-3.543 4.618-3.557 4.66l-.105.316.105.316C2.073 12.382 4.367 19 12 19c1.835 0 3.354-.389 4.615-.971l3.678 3.678 1.414-1.414-3.317-3.317c2.614-1.952 3.545-4.618 3.559-4.66l.105-.316-.105-.316c-.022-.068-2.316-6.686-9.949-6.686zM4.074 12c.103-.236.274-.586.521-.989l5.867 5.867C6.249 16.23 4.523 13.035 4.074 12zm9.247 4.907-7.48-7.481a8.138 8.138 0 0 1 1.188-.982l8.055 8.054a8.835 8.835 0 0 1-1.763.409zm3.648-1.352-1.541-1.541c.354-.596.572-1.28.572-2.015 0-.474-.099-.924-.255-1.349A.983.983 0 0 1 15 11a1 1 0 0 1-1-1c0-.439.288-.802.682-.936A3.97 3.97 0 0 0 12 7.999c-.735 0-1.419.218-2.015.572l-1.07-1.07A9.292 9.292 0 0 1 12 6.998c5.351 0 7.425 3.847 7.926 5a8.573 8.573 0 0 1-2.957 3.557z"></path>
                                        </svg>                        
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="block mt-4">
                            <label for="remember_me" class="flex items-center">
                                <input type="checkbox" id="remember_me" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ms-2 text-sm text-gray-600">Remember Me</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a class="hover:underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="#">
                                Forgot your password?
                            </a>

                            <button class="ms-4 inline-flex items-center px-4 py-2 bg-[#4fd1c5] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-800 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Sign In
                            </button>
                        </div>
                    </form>                
                </div>
            </div>
        </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');

        togglePasswordButton.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    </script> 
    
    <script>
        function updateClock() {
            const clockElement = document.getElementById('clock');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        }

        // Perbarui jam setiap detik
        setInterval(updateClock, 1000);

        // Inisialisasi jam saat halaman dimuat
        window.addEventListener('load', () => {
            const clockElement = document.getElementById('clock');
            clockElement.classList.remove('opacity-0', 'translate-y-10');
            clockElement.classList.add('opacity-100', 'translate-y-0');
            updateClock();
        });
    </script>

    </body>
</html>
</body>
</html>
