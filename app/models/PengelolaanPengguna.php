
<?php

class PengelolaanPengguna
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getDaftarOrangtua()
    {
        $sql = "SELECT id_orangtua, nama_lengkap
                FROM orangtua
                ORDER BY nama_lengkap";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDaftarPengguna()
    {
        $sql = "
            SELECT
                u.id_user,
                u.username,
                u.email,
                u.status,
                CASE
                    WHEN a.id_user IS NOT NULL THEN 'Admin'
                    WHEN s.id_user IS NOT NULL THEN 'Siswa'
                    WHEN t.id_user IS NOT NULL THEN 'Tutor'
                    WHEN o.id_user IS NOT NULL THEN 'Orang Tua'
                    ELSE 'Belum ada profil'
                END AS role,
                COALESCE(
                    a.nama_lengkap,
                    s.nama_lengkap,
                    t.nama_lengkap,
                    o.nama_lengkap,
                    u.username
                ) AS nama_lengkap
            FROM user u
            LEFT JOIN admin a ON u.id_user = a.id_user
            LEFT JOIN siswa s ON u.id_user = s.id_user
            LEFT JOIN tutor t ON u.id_user = t.id_user
            LEFT JOIN orangtua o ON u.id_user = o.id_user
            ORDER BY u.id_user DESC
        ";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPenggunaById($idUser)
    {
        $sql = "
            SELECT
                u.id_user,
                u.username,
                u.email,
                u.status,
                CASE
                    WHEN a.id_user IS NOT NULL THEN 'admin'
                    WHEN s.id_user IS NOT NULL THEN 'siswa'
                    WHEN t.id_user IS NOT NULL THEN 'tutor'
                    WHEN o.id_user IS NOT NULL THEN 'orangtua'
                    ELSE ''
                END AS role,
                COALESCE(
                    a.nama_lengkap,
                    s.nama_lengkap,
                    t.nama_lengkap,
                    o.nama_lengkap,
                    ''
                ) AS nama_lengkap,
                s.id_orangtua,
                s.tanggal_lahir,
                s.no_telepon AS telepon_siswa,
                s.alamat,
                t.no_telepon AS telepon_tutor,
                t.keahlian
            FROM user u
            LEFT JOIN admin a ON u.id_user = a.id_user
            LEFT JOIN siswa s ON u.id_user = s.id_user
            LEFT JOIN tutor t ON u.id_user = t.id_user
            LEFT JOIN orangtua o ON u.id_user = o.id_user
            WHERE u.id_user = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([(int) $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambahPengguna($data)
    {
        try {
            $this->conn->beginTransaction();

            $passwordHash = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );

            $sqlUser = "INSERT INTO user
                        (username, email, password, status)
                        VALUES (?, ?, ?, 'Aktif')";

            $stmt = $this->conn->prepare($sqlUser);
            $stmt->execute([
                $data['username'],
                $data['email'],
                $passwordHash
            ]);

            $idUser = (int) $this->conn->lastInsertId();

            if ($data['role'] === 'admin') {
                $sql = "INSERT INTO admin (id_user, nama_lengkap)
                        VALUES (?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$idUser, $data['nama_lengkap']]);

            } elseif ($data['role'] === 'orangtua') {
                $sql = "INSERT INTO orangtua (id_user, nama_lengkap)
                        VALUES (?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$idUser, $data['nama_lengkap']]);

            } elseif ($data['role'] === 'tutor') {
                $sql = "INSERT INTO tutor
                        (id_user, nama_lengkap, no_telepon, keahlian)
                        VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $idUser,
                    $data['nama_lengkap'],
                    $data['no_telepon'],
                    $data['keahlian']
                ]);

            } elseif ($data['role'] === 'siswa') {
                $cekOrtu = $this->conn->prepare(
                    "SELECT id_orangtua FROM orangtua WHERE id_orangtua = ?"
                );
                $cekOrtu->execute([(int) $data['id_orangtua']]);

                if (!$cekOrtu->fetch()) {
                    throw new Exception("Data orang tua tidak ditemukan.");
                }

                $sql = "INSERT INTO siswa
                        (id_user, id_orangtua, nama_lengkap,
                         tanggal_lahir, no_telepon, alamat)
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $idUser,
                    (int) $data['id_orangtua'],
                    $data['nama_lengkap'],
                    $data['tanggal_lahir'],
                    $data['no_telepon'],
                    $data['alamat']
                ]);
            } else {
                throw new Exception("Jenis pengguna tidak valid.");
            }

            $this->conn->commit();
            return true;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function editPengguna($idUser, $data)
    {
        try {
            $this->conn->beginTransaction();

            $sqlUser = "UPDATE user
                        SET username = ?, email = ?
                        WHERE id_user = ?";

            $stmt = $this->conn->prepare($sqlUser);
            $stmt->execute([
                $data['username'],
                $data['email'],
                (int) $idUser
            ]);

            if (!empty($data['password'])) {
                $hash = password_hash($data['password'], PASSWORD_DEFAULT);

                $stmt = $this->conn->prepare(
                    "UPDATE user SET password = ? WHERE id_user = ?"
                );
                $stmt->execute([$hash, (int) $idUser]);
            }

            switch ($data['role']) {
                case 'admin':
                    $sql = "UPDATE admin SET nama_lengkap = ? WHERE id_user = ?";
                    $params = [$data['nama_lengkap'], $idUser];
                    break;

                case 'orangtua':
                    $sql = "UPDATE orangtua SET nama_lengkap = ? WHERE id_user = ?";
                    $params = [$data['nama_lengkap'], $idUser];
                    break;

                case 'tutor':
                    $sql = "UPDATE tutor
                            SET nama_lengkap = ?, no_telepon = ?, keahlian = ?
                            WHERE id_user = ?";
                    $params = [
                        $data['nama_lengkap'],
                        $data['no_telepon'],
                        $data['keahlian'],
                        $idUser
                    ];
                    break;

                case 'siswa':
                    $cekOrtu = $this->conn->prepare(
                        "SELECT id_orangtua FROM orangtua WHERE id_orangtua = ?"
                    );
                    $cekOrtu->execute([(int) $data['id_orangtua']]);

                    if (!$cekOrtu->fetch()) {
                        throw new Exception("Data orang tua tidak ditemukan.");
                    }

                    $sql = "UPDATE siswa
                            SET nama_lengkap = ?, id_orangtua = ?,
                                tanggal_lahir = ?, no_telepon = ?, alamat = ?
                            WHERE id_user = ?";
                    $params = [
                        $data['nama_lengkap'],
                        (int) $data['id_orangtua'],
                        $data['tanggal_lahir'],
                        $data['no_telepon'],
                        $data['alamat'],
                        $idUser
                    ];
                    break;

                default:
                    throw new Exception("Jenis pengguna tidak valid.");
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() === 0) {
                // Pastikan profil memang ada walaupun nilainya tidak berubah.
                $cek = $this->getPenggunaById($idUser);
                if (!$cek || $cek['role'] !== $data['role']) {
                    throw new Exception("Profil pengguna tidak ditemukan.");
                }
            }

            $this->conn->commit();
            return true;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function ubahStatus($idUser, $status)
    {
        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            throw new Exception("Status pengguna tidak valid.");
        }

        $stmt = $this->conn->prepare(
            "UPDATE user SET status = ? WHERE id_user = ?"
        );

        return $stmt->execute([$status, (int) $idUser]);
    }
}