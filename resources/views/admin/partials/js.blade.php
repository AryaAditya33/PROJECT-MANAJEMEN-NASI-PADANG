<!-- Sertakan SweetAlert2 di dalam <head> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- JavaScript -->
<script>
    function toggleFields() {
        const orderType = document.getElementById("order_type").value;
        const additionalField = document.getElementById("additional-field");
        const nextQueueNumber = {{ $nextQueueNumber }}; // Gunakan nomor antrian berikutnya dari server.

        // Kosongkan isi sebelumnya
        additionalField.innerHTML = "";

        if (orderType === "dine_in") {
            // Tambahkan input untuk nomor meja dengan tombol cek
            additionalField.innerHTML = `
                <label for="table_number" class="block text-sm font-semibold text-gray-700">Nomor Meja</label>
                <div class="flex items-center mt-2">
                    <input type="text" id="table_number" name="table_number" class="block w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan Nomor Meja" required />
                    <button type="button" onclick="checkTableNumber()" class="ml-2 px-3 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all">Cek</button>
                </div>
            `;
        } else if (orderType === "takeaway") {
            // Tampilkan nomor antrian secara otomatis
            additionalField.innerHTML = `
                <label for="queue_number" class="block text-sm font-semibold text-gray-700">Nomor Antrian</label>
                <input type="text" id="queue_number" name="queue_number" value="${nextQueueNumber}" class="mt-2 block w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" readonly />
            `;
        }
    }

    function checkTableNumber() {
        const tableNumber = document.getElementById('table_number').value;

        // Validasi jika input meja kosong
        if (!tableNumber) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Anda harus mengisi nomor meja!',
                confirmButtonText: 'Tutup'
            });
            return;
        }

        // Melakukan permintaan ke server untuk mengecek status meja
        fetch(`/api/check-table/${tableNumber}`)
            .then(response => response.json())
            .then(data => {
                if (data.is_occupied === 1) {
                    // Jika meja terisi, tampilkan SweetAlert dengan satu rekomendasi meja kosong
                    fetch('/api/available-tables')
                        .then(response => response.json())
                        .then(availableTables => {
                            if (availableTables.length > 0) {
                                const availableTable = availableTables[0]; // Ambil satu meja kosong pertama
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Meja Terisi',
                                    text: `Meja ${tableNumber} sedang terisi. Rekomendasi meja kosong: Meja ${availableTable.table_number}`,
                                    showCancelButton: true,
                                    confirmButtonText: 'Oke',
                                    cancelButtonText: 'Ubah',
                                }).then((result) => {
                                    if (result.isDismissed) {
                                        // Jika tombol "Ubah" ditekan
                                        document.getElementById('table_number').value = availableTable.table_number; // Isi otomatis dengan meja yang tersedia
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Meja Terisi',
                                    text: 'Tidak ada meja kosong saat ini.',
                                    confirmButtonText: 'Oke'
                                });
                            }
                        });
                } else {
                    // Jika meja kosong
                    Swal.fire({
                        icon: 'success',
                        title: 'Meja Tersedia',
                        text: `Meja ${tableNumber} tersedia!`,
                        confirmButtonText: 'Oke'
                    });
                }
            })
            .catch(error => {
                console.error('Error checking table:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: 'Tidak dapat memeriksa status meja saat ini.',
                    confirmButtonText: 'Tutup'
                });
            });
    }

    // Panggil fungsi ini ketika halaman pertama kali dimuat
    window.onload = toggleFields;
</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
    const completeOrderForms = document.querySelectorAll('.complete-order-form');
    const loadingOverlay = document.getElementById('loading-overlay'); // Ambil overlay loading

    completeOrderForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Cegah form dari submit otomatis

            // Ambil elemen parent (order item) untuk memberi efek fade-out
            const orderItem = form.closest('.order-item');
            const submitButton = form.querySelector('button[type="submit"]');
            
            // Tambahkan kelas opacity-0 untuk memberi efek fade-out
            orderItem.classList.add('opacity-0');
            orderItem.style.transition = 'opacity 0.5s ease-out';

            // Tampilkan spinner pada tombol
            submitButton.innerHTML = '<div class="spinner"></div><span>Loading...</span>';
            submitButton.classList.add('loading-btn');

            // Tampilkan overlay loading
            loadingOverlay.style.display = 'flex'; // Tampilkan overlay

            // Setelah transisi selesai, sembunyikan elemen tersebut dan kirim form
            setTimeout(() => {
                orderItem.style.display = 'none';
                form.submit(); // Lanjutkan submit form setelah transisi selesai
            }, 500); // Waktu delay sesuai durasi transisi (0.5 detik)
        });
    });
});

</script>

<script>
    // Fitur drag modal kalkulator
    let modal = document.getElementById('modal-kalkulator');
    let modalContent = document.getElementById('calculator-content');
    let offsetX, offsetY, isDragging = false;

    modalContent.addEventListener('mousedown', (e) => {
        isDragging = true;
        offsetX = e.clientX - modalContent.offsetLeft;
        offsetY = e.clientY - modalContent.offsetTop;
        modal.style.cursor = 'move';
    });

    window.addEventListener('mousemove', (e) => {
        if (isDragging) {
            modalContent.style.left = `${e.clientX - offsetX}px`;
            modalContent.style.top = `${e.clientY - offsetY}px`;
        }
    });

    window.addEventListener('mouseup', () => {
        isDragging = false;
        modal.style.cursor = 'default';
    });

    function addToDisplay(value) {
        document.getElementById('display').value += value;
    }

    function clearDisplay() {
        document.getElementById('display').value = '';
    }

    function calculateTotal() {
        try {
            let result = eval(document.getElementById('display').value);
            document.getElementById('display').value = result;
        } catch (error) {
            document.getElementById('display').value = 'Error';
        }
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    let dineInBtn = document.getElementById('dine-in-btn');
    let takeawayBtn = document.getElementById('takeaway-btn');
    let orderList = document.getElementById('order-list');
    let allOrders = Array.from(orderList.getElementsByClassName('order-item'));

    // Menyimpan status filter
    let isDineInActive = false;
    let isTakeawayActive = false;

    // Event listener untuk tombol Dine In
    dineInBtn.addEventListener('click', function () {
        if (isDineInActive) {
            // Jika sudah aktif dan diklik lagi, reset semua
            dineInBtn.classList.remove('active');
            showAllOrders();
            isDineInActive = false;
        } else {
            // Menampilkan hanya Dine In
            dineInBtn.classList.add('active');
            takeawayBtn.classList.remove('active');
            showDineInOrders();
            isDineInActive = true;
            isTakeawayActive = false;
        }
    });

    // Event listener untuk tombol Takeaway
    takeawayBtn.addEventListener('click', function () {
        if (isTakeawayActive) {
            // Jika sudah aktif dan diklik lagi, reset semua
            takeawayBtn.classList.remove('active');
            showAllOrders();
            isTakeawayActive = false;
        } else {
            // Menampilkan hanya Takeaway
            takeawayBtn.classList.add('active');
            dineInBtn.classList.remove('active');
            showTakeawayOrders();
            isTakeawayActive = true;
            isDineInActive = false;
        }
    });

    // Menampilkan hanya pesanan Dine In
    function showDineInOrders() {
        allOrders.forEach(order => {
            if (order.classList.contains('dine_in')) {
                order.style.display = 'block';
            } else {
                order.style.display = 'none';
            }
        });
    }

    // Menampilkan hanya pesanan Takeaway
    function showTakeawayOrders() {
        allOrders.forEach(order => {
            if (order.classList.contains('takeaway')) {
                order.style.display = 'block';
            } else {
                order.style.display = 'none';
            }
        });
    }

    // Menampilkan semua pesanan
    function showAllOrders() {
        allOrders.forEach(order => {
            order.style.display = 'block';
        });
    }
});

</script>