
<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa hak akses Admin
if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

// Memanggil konfigurasi database
require_once __DIR__ . '/../config/Database.php';

// Memanggil Controller
require_once __DIR__ . '/../app/controllers/DashboardController.php';

// Membuat koneksi database
$database = new Database();
$conn = $database->getConnection();

// Membuat objek Controller
$dashboardController = new DashboardController($conn);

// Mengambil statistik dashboard
$statistik = $dashboardController->index();

// Mengirim username ke View
$username = $_SESSION['username'] ?? 'Admin';

// Memanggil View
require_once __DIR__ . '/../app/views/admin/dashboard.php';