$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Cari data...",
        width: '100%'
    });

    const idSupply = $('#id_supply');
    const inputGambar = $('#gambar')[0];
    const previewGambar = $('#previewGambar')[0];

    /**
     * Menampilkan gambar dari data supply yang dipilih
     */
    idSupply.on('change', function() {
        const selected = this.selectedOptions[0];

        if (selected && selected.dataset.gambar && !inputGambar.files.length) {
            previewGambar.src = selected.dataset.gambar;
            previewGambar.classList.remove('hidden');
        }
    });

    /**
     * Menampilkan preview gambar saat user upload manual
     */
    inputGambar.addEventListener('change', (e) => {
        const file = e.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(event) {
                previewGambar.src = event.target.result;
                previewGambar.classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        }
    });
});
