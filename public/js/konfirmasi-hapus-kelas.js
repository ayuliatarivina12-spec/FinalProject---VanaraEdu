document.addEventListener('DOMContentLoaded', function () {
    const formHapus = document.querySelectorAll(
        '[data-confirm-hapus-kelas]'
    );

    console.log('Form hapus ditemukan:', formHapus.length);

    formHapus.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const yakin = window.confirm(
                'Yakin ingin menghapus kelas ini?'
            );

            if (!yakin) {
                event.preventDefault();
            }
        });
    });
});