
document.addEventListener('DOMContentLoaded', function () {
    const jenisMateri = document.getElementById('jenis_materi');

    const bagianTeks = document.getElementById('bagian-teks');
    const bagianFile = document.getElementById('bagian-file');
    const bagianLink = document.getElementById('bagian-link');

    const isiMateri = document.getElementById('isi_materi');
    const fileMateri = document.getElementById('file_materi');
    const linkMateri = document.getElementById('link_materi');

    if (!jenisMateri) return;

    function tampilkanJenisMateri() {
        bagianTeks.style.display = 'none';
        bagianFile.style.display = 'none';
        bagianLink.style.display = 'none';

        isiMateri.required = false;
        fileMateri.required = false;
        linkMateri.required = false;

        if (jenisMateri.value === 'Teks') {
            bagianTeks.style.display = 'block';
            isiMateri.required = true;
        }

        if (jenisMateri.value === 'File') {
            bagianFile.style.display = 'block';
            fileMateri.required = true;
        }

        if (jenisMateri.value === 'Link') {
            bagianLink.style.display = 'block';
            linkMateri.required = true;
        }
    }

    jenisMateri.addEventListener('change', tampilkanJenisMateri);
    tampilkanJenisMateri();
});