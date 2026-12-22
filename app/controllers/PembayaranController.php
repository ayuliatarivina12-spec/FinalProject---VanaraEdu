<?php

require_once __DIR__ . '/../models/Pembayaran.php';

class PembayaranController
{
    private $pembayaran;

    public function __construct($db)
    {
        $this->pembayaran = new Pembayaran($db);
    }

    public function getSemuaPembayaran()
    {
        return $this->pembayaran->getAll();
    }

    public function getPembayaranById($id)
    {
        return $this->pembayaran->getById((int) $id);
    }

    public function getStatistikPembayaran()
    {
        return $this->pembayaran->getStatistik();
    }

    public function getPembayaranSiswa($id_siswa)
    {
        if (empty($id_siswa)) {
            return [];
        }

        return $this->pembayaran->getBySiswa((int) $id_siswa);
    }

    // Upload bukti pembayaran siswa
    public function uploadBuktiPembayaran(
        $id_pembayaran,
        $id_siswa,
        $file
    ) {
        // Validasi ID
        $id_pembayaran = (int) $id_pembayaran;
        $id_siswa = (int) $id_siswa;

        if ($id_pembayaran <= 0 || $id_siswa <= 0) {
            return [
                'success' => false,
                'message' => 'Data pembayaran tidak valid.'
            ];
        }

        // Validasi file
        if (
            !isset($file['error']) ||
            is_array($file['error'])
        ) {
            return [
                'success' => false,
                'message' => 'File yang diunggah tidak valid.'
            ];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'message' => 'Upload gagal. Silakan pilih file kembali.'
            ];
        }

        // Maksimal 5 MB
        $maksimalUkuran = 5 * 1024 * 1024;

        if ($file['size'] > $maksimalUkuran) {
            return [
                'success' => false,
                'message' => 'Ukuran file maksimal 5 MB.'
            ];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'File upload tidak valid.'
            ];
        }

        // Validasi MIME menggunakan isi file
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $formatDiizinkan = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($formatDiizinkan[$mime])) {
            return [
                'success' => false,
                'message' => 'Format file harus JPG, PNG, atau WEBP.'
            ];
        }

        // Direktori penyimpanan
        $folder = dirname(__DIR__, 2)
            . '/uploads/bukti_pembayaran/';

        if (
            !is_dir($folder) &&
            !mkdir($folder, 0755, true)
        ) {
            return [
                'success' => false,
                'message' => 'Folder penyimpanan gagal dibuat.'
            ];
        }

        // Nama file acak
        try {
            $namaFile = bin2hex(random_bytes(16))
                . '.' . $formatDiizinkan[$mime];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal membuat nama file.'
            ];
        }

        $lokasiFile = $folder . $namaFile;

        // Pindahkan file ke folder upload
        if (!move_uploaded_file(
            $file['tmp_name'],
            $lokasiFile
        )) {
            return [
                'success' => false,
                'message' => 'Bukti pembayaran gagal disimpan.'
            ];
        }

        // Simpan informasi file ke database
        $hasil = $this->pembayaran->uploadBukti(
            $id_pembayaran,
            $id_siswa,
            'bukti_pembayaran/' . $namaFile
        );

        if (!$hasil) {
            // Hapus file jika database gagal diperbarui
            if (file_exists($lokasiFile)) {
                unlink($lokasiFile);
            }

            return [
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan atau tidak dapat diperbarui.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diunggah.'
        ];
    }

    // Proses persetujuan pembayaran oleh admin
    public function verifikasiPembayaran($id)
    {
        if ((int) $id <= 0) {
            return false;
        }

        return $this->pembayaran->verifikasiPembayaran((int) $id);
    }

    // Proses penolakan pembayaran oleh admin
    public function tolakPembayaran($id, $catatan)
    {
        $id = (int) $id;
        $catatan = trim($catatan);

        if ($id <= 0 || $catatan === '') {
            return false;
        }

        if (strlen($catatan) > 1000) {
            return false;
        }

        return $this->pembayaran->tolakPembayaran(
            $id,
            $catatan
        );
    }
}