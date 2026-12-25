
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'siswa'
) {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/MateriController.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$idMateri = (int) ($_GET['id'] ?? 0);

if ($idMateri <= 0) {
    http_response_code(400);
    exit('ID materi tidak valid.');
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    $materiController = new MateriController($conn);
    $siswaController = new SiswaController($conn);

    $idUser = (int) $_SESSION['id_user'];
    $siswa = $siswaController->getProfil($idUser);

    if (!$siswa) {
        http_response_code(403);
        exit('Profil siswa tidak ditemukan.');
    }

    $daftarMateri = $materiController->getMateriSiswa(
        (int) $siswa['id_siswa']
    );

    $materiDipilih = null;

    foreach ($daftarMateri as $materi) {
        if (
            (int) $materi['id_materi'] === $idMateri &&
            ($materi['jenis_materi'] ?? '') === 'File'
        ) {
            $materiDipilih = $materi;
            break;
        }
    }

    if (!$materiDipilih) {
        http_response_code(404);
        exit('Materi tidak ditemukan atau akses tidak diizinkan.');
    }

    $path = str_replace('\\', '/', $materiDipilih['file_materi'] ?? '');

    if (!preg_match(
        '#^uploads/materi/(pdf|powerpoint|word)/[a-f0-9]+\.(pdf|ppt|pptx|doc|docx)$#i',
        $path
    )) {
        http_response_code(404);
        exit('Path file tidak valid.');
    }

    $folderUpload = realpath(dirname(__DIR__) . '/uploads');
    $lokasiFile = realpath(dirname(__DIR__) . '/' . $path);

    if (
        $folderUpload === false ||
        $lokasiFile === false ||
        strpos($lokasiFile, $folderUpload . DIRECTORY_SEPARATOR) !== 0 ||
        !is_file($lokasiFile) ||
        !is_readable($lokasiFile)
    ) {
        http_response_code(404);
        exit('File materi tidak ditemukan.');
    }

    $namaFile = basename($lokasiFile);
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $mimeTypes = [
        'pdf'  => 'application/pdf',
        'ppt'  => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    header('Content-Type: ' . $mimeTypes[$ekstensi]);
    header('Content-Disposition: attachment; filename="' . $namaFile . '"');
    header('Content-Length: ' . filesize($lokasiFile));
    header('X-Content-Type-Options: nosniff');

    readfile($lokasiFile);
    exit;

} catch (Throwable $e) {
    error_log('Download materi: ' . $e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan saat mengunduh materi.');
}