<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">  
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('img/fav.png') }}" type="image/x-icon">  
  <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v5.12.1/css/pro.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.8.0/math.min.js"></script>


  <title>@yield('title', 'Aplikasi Naspad')</title>

  <style>
    [x-cloak] {
        display: none !important;
    }

    /* Modal Kalender */
#calendarModal {
  transition: opacity 0.5s ease-in-out;
  width: 500px; /* Perbesar lebar modal */
  max-width: 90%; /* Supaya modal tetap responsif di layar kecil */
}

/* Kalender */
.calendar {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  grid-gap: 5px;
  text-align: center;
  font-size: 14px; /* Sesuaikan ukuran font supaya lebih mudah dibaca */
}

.calendar-day {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.calendar-day:hover {
  background-color: #e0f7fa;
}

/* Header Kalender */
.calendar-header {
  grid-column: span 7;
  font-weight: bold;
  margin-bottom: 10px; /* Memberikan jarak antara header dan hari-hari */
}

/* Tanggal yang tidak valid */
.calendar-day.disabled {
  background-color: #f0f0f0;
  cursor: not-allowed;
}

.fade-in {
    opacity: 0;
    animation: fadeIn 1s forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}

.fade-bottom {
  position: relative;
  overflow-y: auto; /* Agar konten yang lebih panjang dapat digulir */
  max-height: 400px; /* Atur tinggi maksimum agar hanya 2 item yang terlihat, sesuaikan jika perlu */
}

.scrollable-orders {
    padding-bottom: 2rem; /* Memberikan ruang untuk fade-out */
    position: relative;
}

.scrollable-orders::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4rem; /* Mengatur tinggi area fade-out */
    background: linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(255, 255, 255, 1));
}

.toggle-btn {
    transition: background-color 0.3s ease;
    padding: 0.5rem 1rem; /* Mengurangi padding untuk tombol lebih kecil */
    font-size: 0.875rem; /* Ukuran font lebih kecil */
}

.toggle-btn.active {
    background-color: #2c3e50;
}

/* Mengatur jarak antar tombol lebih rapat */
.toggle-btn + .toggle-btn {
    margin-left: 0.3rem; /* Mengurangi jarak antar tombol */
}

/* Spinner animasi */
.spinner {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #3498db;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    animation: spin 1s linear infinite;
}

/* Animasi untuk spinner */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Menambahkan animasi spinner pada tombol */
.loading-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none; /* Menonaktifkan interaksi dengan tombol selama proses */
}

.loading-btn span {
    margin-left: 8px;
}

/* Overlay penuh di tengah halaman */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Warna latar belakang dengan transparansi */
    display: none; /* Sembunyikan overlay secara default */
    justify-content: center;
    align-items: center;
    z-index: 9999; /* Pastikan overlay berada di atas konten */
}

/* Spinner yang muncul di tengah overlay */
.spinner-overlay {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #3498db;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

/* Animasi untuk spinner */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.sidebar-item {
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.6s;
        }
        
        .sidebar-item:hover::before {
            left: 100%;
        }
        
        .icon-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .icon-wrapper::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.3s ease, height 0.3s ease;
        }
        
        .sidebar-item:hover .icon-wrapper::after {
            width: 100%;
            height: 100%;
        }
        
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(156, 163, 175, 0.3), transparent);
            margin: 1.5rem 0;
        }
        
        .sidebar-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .close-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        
        .close-btn:hover {
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            transform: translateY(-1px);
        }
        
        .sidebar-title {
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .active-item {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(20, 184, 166, 0.3);
        }
        
        .active-item .icon-wrapper {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        
  </style>
</head>
