<?php

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/PembayaranController.php';

$idPembayaran = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idPembayaran || $idPembayaran <= 0) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    $controller = new PembayaranController($conn);
    $pembayaran = $controller->getPembayaranById($idPembayaran);

    if (!$pembayaran || empty($pembayaran['bukti_pembayaran'])) {
        http_response_code(404);
        exit('Bukti pembayaran tidak ditemukan.');
    }

    $relativePath = str_replace(
        '\\',
        '/',
        $pembayaran['bukti_pembayaran']
    );

    if (!preg_match(
        '#^bukti_pembayaran/[a-f0-9]{32}\.(jpg|jpeg|png|webp)$#i',
        $relativePath
    )) {
        http_response_code(404);
        exit('Path bukti pembayaran tidak valid.');
    }

    $folderUpload = realpath(__DIR__ . '/../uploads');
    $lokasiFile = realpath(
        __DIR__ . '/../uploads/' . $relativePath
    );

    if (
        $folderUpload === false ||
        $lokasiFile === false ||
        strpos($lokasiFile, $folderUpload . DIRECTORY_SEPARATOR) !== 0 ||
        !is_file($lokasiFile) ||
        !is_readable($lokasiFile)
    ) {
        http_response_code(404);
        exit('File bukti pembayaran tidak ditemukan.');
    }

    $infoGambar = @getimagesize($lokasiFile);
    $mime = $infoGambar['mime'] ?? '';

    $mimeDiizinkan = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!in_array($mime, $mimeDiizinkan, true)) {
        http_response_code(415);
        exit('Format bukti pembayaran tidak valid.');
    }

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . basename($lokasiFile) . '"');
    header('Content-Length: ' . filesize($lokasiFile));
    header('X-Content-Type-Options: nosniff');

    readfile($lokasiFile);
    exit;

} catch (Throwable $e) {
    error_log('Lihat bukti pembayaran: ' . $e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan saat membuka bukti pembayaran.');
}