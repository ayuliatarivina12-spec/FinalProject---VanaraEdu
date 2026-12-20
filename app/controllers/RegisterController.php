
<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/Database.php';

class RegisterController
{
    private $userModel;

    public $pesan = '';
    public $jenisPesan = '';

    public function __construct()
    {
        $database = new Database();
        $db = $database->getConnection();

        $this->userModel = new User($db);
    }

    public function register($data)
    {
        $nama_lengkap = trim($data['nama_lengkap'] ?? '');
        $tanggal_lahir = trim($data['tanggal_lahir'] ?? '');
        $no_telepon = trim($data['no_telepon'] ?? '');
        $alamat = trim($data['alamat'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $konfirmasi_password = $data['konfirmasi_password'] ?? '';

        if (
            $nama_lengkap === '' ||
            $tanggal_lahir === '' ||
            $no_telepon === '' ||
            $alamat === '' ||
            $username === '' ||
            $email === '' ||
            $password === '' ||
            $konfirmasi_password === ''
        ) {
            $this->pesan = 'Semua kolom wajib diisi.';
            $this->jenisPesan = 'error';

            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->pesan = 'Format email tidak valid.';
            $this->jenisPesan = 'error';

            return false;
        }

        if ($password !== $konfirmasi_password) {
            $this->pesan = 'Konfirmasi password tidak cocok.';
            $this->jenisPesan = 'error';

            return false;
        }

        $tanggal = DateTime::createFromFormat('!Y-m-d', $tanggal_lahir);

        if (
            !$tanggal ||
            $tanggal->format('Y-m-d') !== $tanggal_lahir ||
            $tanggal_lahir > date('Y-m-d')
        ) {
            $this->pesan = 'Tanggal lahir tidak valid.';
            $this->jenisPesan = 'error';

            return false;
        }

        try {
            $hasil = $this->userModel->registerStudent([
                'nama_lengkap' => $nama_lengkap,
                'tanggal_lahir' => $tanggal_lahir,
                'no_telepon' => $no_telepon,
                'alamat' => $alamat,
                'username' => $username,
                'email' => $email,
                'password' => $password
            ]);

            $this->pesan = $hasil['message'];
            $this->jenisPesan = $hasil['success'] ? 'success' : 'error';

            return $hasil['success'];

        } catch (PDOException $e) {
            $this->pesan = 'Registrasi gagal. Silakan coba kembali.';
            $this->jenisPesan = 'error';

            return false;
        }
    }
}