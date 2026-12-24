
document.addEventListener("DOMContentLoaded", function () {

    const formulir = document.querySelectorAll("[data-konfirmasi]");

    formulir.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const aksi = form.dataset.konfirmasi;

            if (aksi === "terima") {

                const yakin = confirm(
                    "Yakin ingin menyetujui pembayaran ini?"
                );

                if (!yakin) {
                    event.preventDefault();
                }

            } else if (aksi === "tolak") {

                const catatan = form.querySelector(
                    "#catatan_admin"
                );

                if (!catatan || catatan.value.trim() === "") {
                    event.preventDefault();
                    alert("Alasan penolakan wajib diisi.");
                    return;
                }

                const yakin = confirm(
                    "Yakin ingin menolak pembayaran ini?"
                );

                if (!yakin) {
                    event.preventDefault();
                }

            }

        });

    });

});