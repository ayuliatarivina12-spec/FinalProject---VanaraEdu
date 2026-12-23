
<?php

require_once __DIR__ . "/../models/Materi.php";

class MateriController
{
    private $materi;

    public function __construct($db)
    {
        $this->materi = new Materi($db);
    }

    public function getSemuaMateri()
    {
        return $this->materi->getAll();
    }

    public function getDetailMateri($id_materi)
    {
        return $this->materi->getById((int) $id_materi);
    }

    public function getMateriKursus($id_kursus)
    {
        return $this->materi->getByKursus((int) $id_kursus);
    }

    public function getMateriSiswa($id_siswa)
    {
        return $this->materi->getBySiswa((int) $id_siswa);
    }

    public function getKursusTutor($id_user)
    {
        return $this->materi->getKursusTutor((int) $id_user);
    }

    public function getMateriTutor($id_user)
    {
        return $this->materi->getMateriTutor((int) $id_user);
    }

    public function tambahMateri($data)
    {
        if (
            empty($data['id_kursus']) ||
            empty($data['judul_materi']) ||
            empty($data['jenis_materi'])
        ) {
            return false;
        }

        if (
            strlen($data['judul_materi']) > 100 ||
            !in_array($data['jenis_materi'], ['Teks', 'File', 'Link'], true)
        ) {
            return false;
        }

        if (
            $data['jenis_materi'] === 'Teks' &&
            trim($data['isi_materi'] ?? '') === ''
        ) {
            return false;
        }

        if (
            $data['jenis_materi'] === 'Link' &&
            empty($data['link_materi'])
        ) {
            return false;
        }

        if (
            $data['jenis_materi'] === 'File' &&
            empty($data['file_materi'])
        ) {
            return false;
        }

        return $this->materi->create($data);
    }

    /**
     * Menambahkan materi oleh tutor.
     */
    public function tambahMateriTutor($id_user, $data, $file = null)
    {
        $fileTersimpan = null;

        try {
            $id_user = (int) $id_user;
            $id_kursus = (int) ($data['id_kursus'] ?? 0);

            if ($id_user <= 0 || $id_kursus <= 0) {
                throw new Exception('Data tutor atau kursus tidak valid.');
            }

            $judul = trim($data['judul_materi'] ?? '');

            if ($judul === '' || strlen($judul) > 100) {
                throw new Exception(
                    'Judul materi wajib diisi dan maksimal 100 karakter.'
                );
            }

            if (!$this->kursusMilikTutor($id_user, $id_kursus)) {
                throw new Exception(
                    'Kursus tidak ditemukan atau bukan kursus yang Anda ajar.'
                );
            }

            $jenis = $data['jenis_materi'] ?? '';

            if (!in_array($jenis, ['Teks', 'File', 'Link'], true)) {
                throw new Exception('Jenis materi tidak valid.');
            }

            $data['id_kursus'] = $id_kursus;
            $data['judul_materi'] = $judul;
            $data['nama_file'] = null;
            $data['file_materi'] = null;
            $data['link_materi'] = null;
            $data['isi_materi'] = null;

            if ($jenis === 'Teks') {
                $isi = trim($data['isi_materi_input'] ?? '');

                if ($isi === '') {
                    throw new Exception('Isi materi wajib diisi.');
                }

                $data['isi_materi'] = $isi;
            }

            if ($jenis === 'Link') {
                $link = trim($data['link_materi_input'] ?? '');

                if (
                    !filter_var($link, FILTER_VALIDATE_URL) ||
                    !in_array(
                        strtolower(parse_url($link, PHP_URL_SCHEME) ?? ''),
                        ['http', 'https'],
                        true
                    )
                ) {
                    throw new Exception(
                        'Masukkan link HTTP atau HTTPS yang valid.'
                    );
                }

                $data['link_materi'] = $link;
            }

            if ($jenis === 'File') {
                $hasilUpload = $this->uploadFileMateri($file);

                $data['nama_file'] = $hasilUpload['nama_file'];
                $data['file_materi'] = $hasilUpload['file_materi'];

                $fileTersimpan = $hasilUpload['file_materi'];
            }

            $berhasil = $this->materi->create($data);

            if (!$berhasil) {
                throw new Exception('Materi gagal disimpan ke database.');
            }

            return [
                'success' => true,
                'message' => 'Materi berhasil ditambahkan!'
            ];

        } catch (Throwable $e) {
            if ($fileTersimpan !== null) {
                $this->hapusFileFisik($fileTersimpan);
            }

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Memastikan kursus memang diajar oleh tutor.
     */
    private function kursusMilikTutor($id_user, $id_kursus)
    {
        $daftarKursus = $this->materi->getKursusTutor((int) $id_user);

        foreach ($daftarKursus as $kursus) {
            if ((int) $kursus['id_kursus'] === (int) $id_kursus) {
                return true;
            }
        }

        return false;
    }

    /**
     * Upload file materi.
     */
    private function uploadFileMateri($file)
    {
        if (!is_array($file) || !isset($file['error'])) {
            throw new Exception('Silakan pilih file materi terlebih dahulu.');
        }

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new Exception('Silakan pilih file materi terlebih dahulu.');
        }

        if ($file['error'] === UPLOAD_ERR_INI_SIZE ||
            $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new Exception('Ukuran file maksimal 10 MB.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('File gagal diunggah. Silakan coba kembali.');
        }

        if (
            empty($file['tmp_name']) ||
            !is_uploaded_file($file['tmp_name'])
        ) {
            throw new Exception('File yang diunggah tidak valid.');
        }

        if (($file['size'] ?? 0) <= 0 || $file['size'] > 10 * 1024 * 1024) {
            throw new Exception('Ukuran file maksimal 10 MB.');
        }

        $namaAsli = basename($file['name'] ?? '');
        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        $daftarEkstensi = [
            'pdf' => 'pdf',
            'ppt' => 'powerpoint',
            'pptx' => 'powerpoint',
            'doc' => 'word',
            'docx' => 'word'
        ];

        if (!isset($daftarEkstensi[$ekstensi])) {
            throw new Exception(
                'Format file harus PDF, PPT, PPTX, DOC, atau DOCX.'
            );
        }

        if (!class_exists('finfo')) {
            throw new Exception('Validasi tipe file tidak tersedia di server.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $mimeDiizinkan = [
            'pdf' => ['application/pdf'],
            'ppt' => [
                'application/vnd.ms-powerpoint',
                'application/octet-stream'
            ],
            'pptx' => [
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip'
            ],
            'doc' => [
                'application/msword',
                'application/octet-stream'
            ],
            'docx' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip'
            ]
        ];

        if (!in_array($mime, $mimeDiizinkan[$ekstensi], true)) {
            throw new Exception(
                'Isi file tidak sesuai dengan format yang dipilih.'
            );
        }

        $jenisFolder = $daftarEkstensi[$ekstensi];

        $folder = dirname(__DIR__, 2)
            . '/uploads/materi/'
            . $jenisFolder
            . '/';

        if (!is_dir($folder)) {
            if (!mkdir($folder, 0755, true) && !is_dir($folder)) {
                throw new Exception(
                    'Folder penyimpanan file gagal dibuat.'
                );
            }
        }

        $namaFileBaru = bin2hex(random_bytes(16)) . '.' . $ekstensi;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $folder . $namaFileBaru
        )) {
            throw new Exception('File gagal diunggah.');
        }

        return [
            'nama_file' => $namaAsli,
            'file_materi' => 'uploads/materi/'
                . $jenisFolder
                . '/'
                . $namaFileBaru
        ];
    }

    /**
     * Menghapus file fisik berdasarkan path relatif yang tersimpan.
     */
    private function hapusFileFisik($path)
    {
        if (empty($path)) {
            return;
        }

        $path = str_replace('\\', '/', $path);

        if (
            strpos($path, 'uploads/materi/') !== 0 ||
            strpos($path, '..') !== false
        ) {
            return;
        }

        $lokasi = dirname(__DIR__, 2) . '/' . $path;

        if (is_file($lokasi)) {
            unlink($lokasi);
        }
    }

    /**
     * Mengubah materi milik tutor.
     */
    public function ubahMateriTutor($id_user, $id_materi, $data, $file = null)
    {
        $fileBaru = null;

        try {
            $id_user = (int) $id_user;
            $id_materi = (int) $id_materi;
            $id_kursus = (int) ($data['id_kursus'] ?? 0);

            if ($id_user <= 0 || $id_materi <= 0 || $id_kursus <= 0) {
                throw new Exception('Data materi tidak valid.');
            }

            $materiLama = $this->materi->materiMilikTutor(
                $id_materi,
                $id_user
            );

            if (!$materiLama) {
                throw new Exception(
                    'Materi tidak ditemukan atau bukan milik Anda.'
                );
            }

            $judul = trim($data['judul_materi'] ?? '');

            if ($judul === '' || strlen($judul) > 100) {
                throw new Exception(
                    'Judul materi wajib diisi dan maksimal 100 karakter.'
                );
            }

            if (!$this->kursusMilikTutor($id_user, $id_kursus)) {
                throw new Exception(
                    'Kursus tidak ditemukan atau bukan kursus yang Anda ajar.'
                );
            }

            $jenis = $data['jenis_materi'] ?? '';

            if (!in_array($jenis, ['Teks', 'File', 'Link'], true)) {
                throw new Exception('Jenis materi tidak valid.');
            }

            $data['id_kursus'] = $id_kursus;
            $data['judul_materi'] = $judul;
            $data['isi_materi'] = null;
            $data['nama_file'] = null;
            $data['file_materi'] = null;
            $data['link_materi'] = null;

            if ($jenis === 'Teks') {
                $isi = trim($data['isi_materi_input'] ?? '');

                if ($isi === '') {
                    throw new Exception('Isi materi wajib diisi.');
                }

                $data['isi_materi'] = $isi;
            }

            if ($jenis === 'Link') {
                $link = trim($data['link_materi_input'] ?? '');

                if (
                    !filter_var($link, FILTER_VALIDATE_URL) ||
                    !in_array(
                        strtolower(parse_url($link, PHP_URL_SCHEME) ?? ''),
                        ['http', 'https'],
                        true
                    )
                ) {
                    throw new Exception(
                        'Masukkan link HTTP atau HTTPS yang valid.'
                    );
                }

                $data['link_materi'] = $link;
            }

            if ($jenis === 'File') {
                $adaFileBaru = (
                    is_array($file) &&
                    isset($file['error']) &&
                    $file['error'] !== UPLOAD_ERR_NO_FILE
                );

                if ($adaFileBaru) {
                    $hasilUpload = $this->uploadFileMateri($file);

                    $data['nama_file'] = $hasilUpload['nama_file'];
                    $data['file_materi'] = $hasilUpload['file_materi'];

                    $fileBaru = $hasilUpload['file_materi'];
                } else {
                    if (empty($materiLama['file_materi'])) {
                        throw new Exception(
                            'Silakan pilih file materi terlebih dahulu.'
                        );
                    }

                    $data['nama_file'] = $materiLama['nama_file'];
                    $data['file_materi'] = $materiLama['file_materi'];
                }
            }

            $berhasil = $this->materi->update($id_materi, $data);

            if (!$berhasil) {
                throw new Exception('Perubahan materi gagal disimpan.');
            }

            $fileLama = $materiLama['file_materi'] ?? null;

            if (
                !empty($fileLama) &&
                $fileLama !== $data['file_materi']
            ) {
                $this->hapusFileFisik($fileLama);
            }

            return [
                'success' => true,
                'message' => 'Materi berhasil diperbarui!'
            ];

        } catch (Throwable $e) {
            if ($fileBaru !== null) {
                $this->hapusFileFisik($fileBaru);
            }

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function ubahStatusMateri($id_materi, $status)
    {
        if (empty($id_materi)) {
            return false;
        }

        return $this->materi->updateStatus(
            (int) $id_materi,
            $status
        );
    }

    public function ubahStatusMateriTutor($id_user, $id_materi, $status)
    {
        try {
            $id_user = (int) $id_user;
            $id_materi = (int) $id_materi;

            if ($id_user <= 0 || $id_materi <= 0) {
                throw new Exception('Data materi tidak valid.');
            }

            if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
                throw new Exception('Status materi tidak valid.');
            }

            // Memastikan materi berada pada kursus yang diajar tutor.
            $materi = $this->materi->materiMilikTutor(
                $id_materi,
                $id_user
            );

            if (!$materi) {
                throw new Exception(
                    'Materi tidak ditemukan atau bukan materi kursus Anda.'
                );
            }

            $berhasil = $this->materi->updateStatus(
                $id_materi,
                $status
            );

            if (!$berhasil) {
                throw new Exception('Status materi gagal diperbarui.');
            }

            return [
                'success' => true,
                'message' => 'Status materi berhasil diubah menjadi ' . $status . '!'
            ];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function hapusMateri($id_materi)
    {
        if (empty($id_materi)) {
            return false;
        }

        return $this->materi->delete((int) $id_materi);
    }

    /**
     * Menghapus materi milik tutor.
     */
    public function hapusMateriTutor($id_user, $id_materi)
    {
        try {
            $id_user = (int) $id_user;
            $id_materi = (int) $id_materi;

            if ($id_user <= 0 || $id_materi <= 0) {
                throw new Exception('Data materi tidak valid.');
            }

            $materiLama = $this->materi->materiMilikTutor(
                $id_materi,
                $id_user
            );

            if (!$materiLama) {
                throw new Exception(
                    'Materi tidak ditemukan atau bukan milik Anda.'
                );
            }

            $berhasil = $this->materi->delete($id_materi);

            if (!$berhasil) {
                throw new Exception('Materi gagal dihapus.');
            }

            if (!empty($materiLama['file_materi'])) {
                $this->hapusFileFisik($materiLama['file_materi']);
            }

            return [
                'success' => true,
                'message' => 'Materi berhasil dihapus!'
            ];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}