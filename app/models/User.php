<?php

class User
{
    private $conn;
    private $table = "user";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Login menggunakan username atau email
    public function login($identifier, $password)
    {
        $query = "SELECT
                    u.id_user,
                    u.username,
                    u.email,
                    u.password,
                    u.status,
                    CASE
                        WHEN a.id_admin IS NOT NULL THEN 'admin'
                        WHEN s.id_siswa IS NOT NULL THEN 'siswa'
                        WHEN t.id_tutor IS NOT NULL THEN 'tutor'
                        WHEN o.id_orangtua IS NOT NULL THEN 'orangtua'
                        ELSE NULL
                    END AS role
                  FROM user u
                  LEFT JOIN admin a
                    ON u.id_user = a.id_user
                  LEFT JOIN siswa s
                    ON u.id_user = s.id_user
                  LEFT JOIN tutor t
                    ON u.id_user = t.id_user
                  LEFT JOIN orangtua o
                    ON u.id_user = o.id_user
                  WHERE (
                    u.username = :username
                    OR u.email = :email
                  )
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':username' => $identifier,
            ':email' => $identifier
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if ($user['status'] !== 'Aktif') {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        if ($user['role'] === null) {
            return false;
        }

        unset($user['password']);

        return $user;
    }

    // Mengambil data user berdasarkan ID
    public function getById($id_user)
    {
        $query = "SELECT id_user, username, email, status
                  FROM user
                  WHERE id_user = :id_user";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':id_user' => $id_user
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Membuat akun baru
    public function create($username, $email, $password)
    {
        $query = "INSERT INTO user
                  (username, email, password, status)
                  VALUES
                  (:username, :email, :password, 'Aktif')";

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword
        ]);

        return $this->conn->lastInsertId();
    }


public function registerStudent($data)
{
    $checkQuery = "SELECT id_user
                   FROM user
                   WHERE username = :username
                   OR email = :email
                   LIMIT 1";

    $checkStmt = $this->conn->prepare($checkQuery);

    $checkStmt->execute([
        ':username' => $data['username'],
        ':email' => $data['email']
    ]);

    if ($checkStmt->fetch()) {
        return [
            'success' => false,
            'message' => 'Username atau email sudah digunakan.'
        ];
    }

    try {
        $this->conn->beginTransaction();

        $passwordHash = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $userQuery = "INSERT INTO user
                      (username, email, password, status)
                      VALUES
                      (:username, :email, :password, 'Aktif')";

        $userStmt = $this->conn->prepare($userQuery);

        $userStmt->execute([
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => $passwordHash
        ]);

        $id_user = $this->conn->lastInsertId();

        $siswaQuery = "INSERT INTO siswa
                       (id_user, id_orangtua, nama_lengkap,
                        tanggal_lahir, no_telepon, alamat)
                       VALUES
                       (:id_user, NULL, :nama_lengkap,
                        :tanggal_lahir, :no_telepon, :alamat)";

        $siswaStmt = $this->conn->prepare($siswaQuery);

        $siswaStmt->execute([
            ':id_user' => $id_user,
            ':nama_lengkap' => $data['nama_lengkap'],
            ':tanggal_lahir' => $data['tanggal_lahir'],
            ':no_telepon' => $data['no_telepon'],
            ':alamat' => $data['alamat']
        ]);

        $this->conn->commit();

        return [
            'success' => true,
            'message' => 'Registrasi berhasil.'
        ];

    } catch (PDOException $e) {
        if ($this->conn->inTransaction()) {
            $this->conn->rollBack();
        }

        throw $e;
    }
}

    // Mengubah status akun
    public function updateStatus($id_user, $status)
    {
        if (!in_array($status, ['Aktif', 'Nonaktif'])) {
            return false;
        }

        $query = "UPDATE user
                  SET status = :status
                  WHERE id_user = :id_user";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':status' => $status,
            ':id_user' => $id_user
        ]);
    }
}