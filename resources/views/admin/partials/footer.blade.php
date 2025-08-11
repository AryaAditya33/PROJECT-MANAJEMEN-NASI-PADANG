<!-- script -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="{{ asset('js/scripts.js') }}"></script>
<!-- end script -->


<script>
    function toggleModal() {
    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modal-content');

    if (modal.classList.contains('hidden')) {
        // Tampilkan modal
        modal.classList.remove('hidden'); // Hapus hidden
        setTimeout(() => {
        modal.classList.add('opacity-100'); // Tambahkan opacity 100
        modalContent.classList.add('scale-100'); // Tambahkan scale 100
        }, 10); // Delay untuk animasi
    } else {
        // Sembunyikan modal
        modal.classList.remove('opacity-100'); // Hapus opacity 100
        modalContent.classList.remove('scale-100'); // Hapus scale 100
        setTimeout(() => {
        modal.classList.add('hidden'); // Tambahkan hidden
        }, 300); // Delay sesuai durasi animasi
    }
}
</script>
<script>
  // Script untuk menampilkan dan menutup modal dengan transisi smooth
  document.querySelector('[data-modal-target="modal-all-tables"]').addEventListener('click', function(event) {
    event.preventDefault();
    const modal = document.getElementById('modal-all-tables');
    const modalContent = modal.querySelector('.bg-white');
    modal.classList.remove('hidden');
    setTimeout(function() {
      modalContent.classList.remove('opacity-0', 'translate-y-10');
      modalContent.classList.add('opacity-100', 'translate-y-0');
    }, 10);
  });

  document.getElementById('close-modal').addEventListener('click', function() {
    const modal = document.getElementById('modal-all-tables');
    const modalContent = modal.querySelector('.bg-white');
    modalContent.classList.remove('opacity-100', 'translate-y-0');
    modalContent.classList.add('opacity-0', 'translate-y-10');
    setTimeout(function() {
      modal.classList.add('hidden');
    }, 300);
  });

  function changeStatus(tableId) {
    // AJAX request untuk mengubah status meja
    fetch(`/change-table-status/${tableId}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Pastikan CSRF token ada
      },
      body: JSON.stringify({
        table_id: tableId,
      }),
    })
    .then(response => response.json())
    .then(data => {
      // Ubah status di tampilan tanpa refresh
      const tableElement = document.querySelector(`#table-${tableId}`);
      const statusText = tableElement.querySelector('p span');
      if (data.is_occupied) {
        statusText.textContent = 'Terisi';
        statusText.classList.remove('text-green-500');
        statusText.classList.add('text-red-500');
      } else {
        statusText.textContent = 'Kosong';
        statusText.classList.remove('text-red-500');
        statusText.classList.add('text-green-500');
      }
    })
    .catch(error => console.error('Error:', error));
  }
</script>

<div id="loading-overlay" class="loading-overlay">
    <div class="spinner-overlay"></div>
</div>
</body>
</html>