document.addEventListener('DOMContentLoaded', function() {
    // Elemen Modal Pemasok
    const modalPemasok = document.getElementById('modalPemasok');
    const openPemasok = document.getElementById('openModalPemasok');
    const closePemasok = document.getElementById('closeModalPemasok');
    const contentPemasok = document.getElementById('modalContentPemasok');

    // Elemen Modal Jenis Supply
    const modalJenisSupply = document.getElementById('modalJenisSupply');
    const openJenisSupply = document.getElementById('openModalJenisSupply');
    const closeJenisSupply = document.getElementById('closeModalJenisSupply');
    const contentJenisSupply = document.getElementById('modalContentJenisSupply');

    // Fungsi Buka Modal (dengan Transisi)
    const openModal = (modal, content) => {
        modal.classList.remove('hidden');
        // Mengatur transisi setelah display diubah
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    };

    // Fungsi Tutup Modal (dengan Transisi)
    const closeModal = (modal, content) => {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        // Menyembunyikan modal setelah transisi selesai
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // 300ms sesuai durasi transisi
    };

    // Event Listener Pemasok
    openPemasok.addEventListener('click', () => openModal(modalPemasok, contentPemasok));
    closePemasok.addEventListener('click', () => closeModal(modalPemasok, contentPemasok));

    // Event Listener Jenis Supply
    openJenisSupply.addEventListener('click', () => openModal(modalJenisSupply, contentJenisSupply));
    closeJenisSupply.addEventListener('click', () => closeModal(modalJenisSupply, contentJenisSupply));

    // Tutup modal ketika mengklik di luar area modal
    modalPemasok.addEventListener('click', (e) => {
        if (e.target === modalPemasok) {
            closeModal(modalPemasok, contentPemasok);
        }
    });
    modalJenisSupply.addEventListener('click', (e) => {
        if (e.target === modalJenisSupply) {
            closeModal(modalJenisSupply, contentJenisSupply);
        }
    });
});