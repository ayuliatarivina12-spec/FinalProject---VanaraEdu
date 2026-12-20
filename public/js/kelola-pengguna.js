
document.addEventListener("DOMContentLoaded", function () {
    const role = document.getElementById("role");
    const dataTutor = document.getElementById("dataTutor");
    const dataSiswa = document.getElementById("dataSiswa");

    const teleponTutor = document.getElementById("telepon_tutor");
    const keahlian = document.getElementById("keahlian");

    const idOrangtua = document.getElementById("id_orangtua");
    const tanggalLahir = document.getElementById("tanggal_lahir");
    const teleponSiswa = document.getElementById("telepon_siswa");
    const alamat = document.getElementById("alamat");

    function aturForm() {
        const pilihTutor = role.value === "tutor";
        const pilihSiswa = role.value === "siswa";

        dataTutor.style.display = pilihTutor ? "block" : "none";
        dataSiswa.style.display = pilihSiswa ? "block" : "none";

        teleponTutor.disabled = !pilihTutor;
        keahlian.disabled = !pilihTutor;

        idOrangtua.disabled = !pilihSiswa;
        tanggalLahir.disabled = !pilihSiswa;
        teleponSiswa.disabled = !pilihSiswa;
        alamat.disabled = !pilihSiswa;

        idOrangtua.required = pilihSiswa;
        tanggalLahir.required = pilihSiswa;
        teleponSiswa.required = pilihSiswa;
        alamat.required = pilihSiswa;

        teleponTutor.required = pilihTutor;
        keahlian.required = pilihTutor;
    }

    role.addEventListener("change", aturForm);

    aturForm();
});