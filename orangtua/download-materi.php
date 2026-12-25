<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'orangtua'
) {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/OrangtuaController.php';
require_once __DIR__ . '/../app/controllers/MateriController.php';

$idMateri = (int) ($_GET['id'] ?? 0);

if ($idMateri <= 0) {
    http_response_code(400);
    exit('ID materi tidak valid.');
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    $orangtuaController = new OrangtuaController($conn);
    $materiController = new MateriController($conn);

    $idUser = (int) $_SESSION['id_user'];

    $profil = $orangtuaController->getProfil($idUser);

    if (!$profil) {
        http_response_code(403);
        exit('Profil orangtua tidak ditemukan.');
    }

    $daftarAnak = $orangtuaController->getDaftarAnak($idUser);

    $materiDipilih = null;

    foreach ($daftarAnak as $anak) {

        $daftarMateri = $materiController->getMateriSiswa(
            (int) $anak['id_siswa']
        );

        foreach ($daftarMateri as $materi) {
            if (
                (int) $materi['id_materi'] === $idMateri &&
                ($materi['jenis_materi'] ?? '') === 'File'
            ) {
                $materiDipilih = $materi;
                break 2;
            }
        }
    }

    if (!$materiDipilih) {
        http_response_code(404);
        exit('Materi tidak ditemukan atau akses tidak diizinkan.');
    }

    $path = str_replace(
        '\\',
        '/',
        $materiDipilih['file_materi'] ?? ''
    );

    if (!preg_match(
        '#^uploads/materi/(pdf|powerpoint|word)/[a-f0-9]+\.(pdf|ppt|pptx|doc|docx)$#i',
        $path
    )) {
        http_response_code(404);
        exit('Path file materi tidak valid.');
    }

    $folderUpload = realpath(__DIR__ . '/../uploads');
    $lokasiFile = realpath(dirname(__DIR__) . '/' . $path);

    if (
        $folderUpload === false ||
        $lokasiFile === false ||
        strpos(
            $lokasiFile,
            $folderUpload . DIRECTORY_SEPARATOR
        ) !== 0 ||
        !is_file($lokasiFile) ||
        !is_readable($lokasiFile)
    ) {
        http_response_code(404);
        exit('File materi tidak ditemukan.');
    }

    $ekstensi = strtolower(
        pathinfo($lokasiFile, PATHINFO_EXTENSION)
    );

    $mimeTypes = [
        'pdf'  => 'application/pdf',
        'ppt'  => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    header('Content-Type: ' . $mimeTypes[$ekstensi]);
    header('Content-Disposition: attachment; filename="' . basename($lokasiFile) . '"');
    header('Content-Length: ' . filesize($lokasiFile));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');

    readfile($lokasiFile);
    exit;

} catch (Throwable $e) {
    error_log('Download materi orangtua: ' . $e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan saat mengunduh materi.');
}