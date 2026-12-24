
document.addEventListener("DOMContentLoaded", function () {

    const formulirHapus = document.querySelectorAll(
        "[data-konfirmasi-hapus]"
    );

    formulirHapus.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const yakin = confirm(
                "Yakin ingin menghapus data siswa ini?"
            );

            if (!yakin) {
                event.preventDefault();
            }

        });

    });

});