
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $user;

    public function __construct()
    {
        $database = new Database();
        $conn = $database->getConnection();

        $this->user = new User($conn);
    }

    public function login($identifier, $password)
    {
        $dataUser = $this->user->login(
            $identifier,
            $password
        );

        if (!$dataUser) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['id_user'] = $dataUser['id_user'];
        $_SESSION['username'] = $dataUser['username'];
        $_SESSION['email'] = $dataUser['email'];
        $_SESSION['role'] = $dataUser['role'];

        return true;
    }

    public function redirectByRole()
    {
        if (!isset($_SESSION['role'])) {
            header("Location: /vanaraedu/login.php");
            exit;
        }

        switch ($_SESSION['role']) {
            case 'admin':
                header("Location: /vanaraedu/admin/dashboard.php");
                break;

            case 'siswa':
                header("Location: /vanaraedu/siswa/dashboard.php");
                break;

            case 'tutor':
                header("Location: /vanaraedu/tutor/dashboard.php");
                break;

            case 'orangtua':
                header("Location: /vanaraedu/orangtua/dashboard.php");
                break;

            default:
                header("Location: /vanaraedu/login.php");
                break;
        }

        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}