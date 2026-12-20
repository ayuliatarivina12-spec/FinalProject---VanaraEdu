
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

        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDaftarPengguna()
    {
        $sql = "
            SELECT u.id_user, u.username, u.email, u.status,
                   'Admin' AS role, a.nama_lengkap
            FROM user u
            JOIN admin a ON u.id_user = a.id_user

            UNION ALL

            SELECT u.id_user, u.username, u.email, u.status,
                   'Siswa' AS role, s.nama_lengkap
            FROM user u
            JOIN siswa s ON u.id_user = s.id_user

            UNION ALL

            SELECT u.id_user, u.username, u.email, u.status,
                   'Tutor' AS role, t.nama_lengkap
            FROM user u
            JOIN tutor t ON u.id_user = t.id_user

            UNION ALL

            SELECT u.id_user, u.username, u.email, u.status,
                   'Orang Tua' AS role, o.nama_lengkap
            FROM user u
            JOIN orangtua o ON u.id_user = o.id_user

            ORDER BY id_user DESC
        ";

        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                $sql = "INSERT INTO admin
                        (id_user, nama_lengkap)
                        VALUES (?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $idUser,
                    $data['nama_lengkap']
                ]);

            } elseif ($data['role'] === 'orangtua') {
                $sql = "INSERT INTO orangtua
                        (id_user, nama_lengkap)
                        VALUES (?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    $idUser,
                    $data['nama_lengkap']
                ]);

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
                    "SELECT id_orangtua
                     FROM orangtua
                     WHERE id_orangtua = ?"
                );

                $cekOrtu->execute([
                    $data['id_orangtua']
                ]);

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
                    $data['id_orangtua'],
                    $data['nama_lengkap'],
                    $data['tanggal_lahir'],
                    $data['no_telepon'],
                    $data['alamat']
                ]);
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
}