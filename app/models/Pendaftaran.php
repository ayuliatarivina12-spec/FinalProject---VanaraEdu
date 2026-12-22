
<?php

class Pendaftaran
{
    private $conn;
    private $table = "pendaftaran";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Mengambil semua data pendaftaran
    public function getAll()
    {
        $query = "SELECT
                    p.*,
                    s.nama_lengkap AS nama_siswa,
                    k.nama_kursus,
                    k.harga
                  FROM {$this->table} p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN kursus k ON p.id_kursus = k.id_kursus
                  ORDER BY p.id_pendaftaran DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil pendaftaran berdasarkan ID
    public function getById($id_pendaftaran)
    {
        $query = "SELECT
                    p.*,
                    s.nama_lengkap AS nama_siswa,
                    k.nama_kursus,
                    k.harga
                  FROM {$this->table} p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN kursus k ON p.id_kursus = k.id_kursus
                  WHERE p.id_pendaftaran = :id_pendaftaran";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_pendaftaran' => $id_pendaftaran
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil pendaftaran milik siswa
    public function getBySiswa($id_siswa)
    {
        $query = "SELECT
                    p.*,
                    k.nama_kursus,
                    k.deskripsi,
                    k.harga
                  FROM {$this->table} p
                  JOIN kursus k ON p.id_kursus = k.id_kursus
                  WHERE p.id_siswa = :id_siswa
                  ORDER BY p.id_pendaftaran DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_siswa' => $id_siswa
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Membuat pendaftaran sekaligus transaksi pembayaran
    public function create($id_siswa, $id_kursus)
    {
        if ($id_siswa <= 0 || $id_kursus <= 0) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            // Memastikan kursus aktif dan mengambil harganya
            $queryKursus = "SELECT id_kursus, harga
                            FROM kursus
                            WHERE id_kursus = :id_kursus
                            AND status = 'Aktif'
                            FOR UPDATE";

            $stmtKursus = $this->conn->prepare($queryKursus);
            $stmtKursus->execute([
                ':id_kursus' => $id_kursus
            ]);

            $kursus = $stmtKursus->fetch(PDO::FETCH_ASSOC);

            if (!$kursus) {
                $this->conn->rollBack();
                return false;
            }

            // Memastikan siswa belum memiliki pendaftaran aktif/pending
            $queryCek = "SELECT id_pendaftaran
                         FROM {$this->table}
                         WHERE id_siswa = :id_siswa
                         AND id_kursus = :id_kursus
                         AND status_pendaftaran IN ('Pending', 'Aktif')
                         LIMIT 1
                         FOR UPDATE";

            $stmtCek = $this->conn->prepare($queryCek);
            $stmtCek->execute([
                ':id_siswa' => $id_siswa,
                ':id_kursus' => $id_kursus
            ]);

            if ($stmtCek->fetch()) {
                $this->conn->rollBack();
                return false;
            }

            // Menyimpan pendaftaran
            $queryDaftar = "INSERT INTO {$this->table}
                            (
                                id_siswa,
                                id_kursus,
                                tanggal_pendaftaran,
                                status_pendaftaran
                            )
                            VALUES
                            (
                                :id_siswa,
                                :id_kursus,
                                CURDATE(),
                                'Pending'
                            )";

            $stmtDaftar = $this->conn->prepare($queryDaftar);
            $stmtDaftar->execute([
                ':id_siswa' => $id_siswa,
                ':id_kursus' => $id_kursus
            ]);

            $id_pendaftaran = (int) $this->conn->lastInsertId();

            // Membuat transaksi pembayaran awal
            $queryPembayaran = "INSERT INTO pembayaran
                    (
                        id_pendaftaran,
                        jumlah_bayar,
                        metode_pembayaran,
                        status_pembayaran,
                        tanggal_bayar
                    )
                    VALUES
                    (
                        :id_pendaftaran,
                        :jumlah_bayar,
                        'Transfer Bank',
                        'Pending',
                        NULL
                    )";

            $stmtPembayaran = $this->conn->prepare($queryPembayaran);
            $stmtPembayaran->execute([
                ':id_pendaftaran' => $id_pendaftaran,
                ':jumlah_bayar' => $kursus['harga']
            ]);

            $this->conn->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log("Gagal membuat pendaftaran: " . $e->getMessage());

            return false;
        }
    }

    // Mengubah status pendaftaran
    public function updateStatus($id_pendaftaran, $status)
    {
        $daftarStatus = [
            'Pending',
            'Aktif',
            'Selesai',
            'Batal'
        ];

        if (!in_array($status, $daftarStatus, true)) {
            return false;
        }

        $query = "UPDATE {$this->table}
                  SET status_pendaftaran = :status
                  WHERE id_pendaftaran = :id_pendaftaran";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':status' => $status,
            ':id_pendaftaran' => $id_pendaftaran
        ]);
    }

    // Mengambil kursus yang aktif
    public function getKursusAktif()
    {
        $query = "SELECT
                    id_kursus,
                    nama_kursus,
                    deskripsi,
                    harga
                  FROM kursus
                  WHERE status = 'Aktif'
                  ORDER BY nama_kursus ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil pendaftaran aktif yang pembayarannya sudah lunas
    public function getPendaftaranAktifUntukKelas()
    {
        $query = "SELECT
                    p.id_pendaftaran,
                    p.id_siswa,
                    p.id_kursus,
                    p.id_kelas,
                    s.nama_lengkap AS nama_siswa,
                    k.nama_kursus,
                    kl.nama_kelas
                  FROM pendaftaran p
                  JOIN siswa s ON p.id_siswa = s.id_siswa
                  JOIN kursus k ON p.id_kursus = k.id_kursus
                  LEFT JOIN kelas kl ON p.id_kelas = kl.id_kelas
                  WHERE p.status_pendaftaran = 'Aktif'
                  AND EXISTS (
                      SELECT 1
                      FROM pembayaran pb
                      WHERE pb.id_pendaftaran = p.id_pendaftaran
                      AND pb.status_pembayaran = 'Lunas'
                  )
                  ORDER BY p.id_pendaftaran DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil kelas aktif berdasarkan kursus
    public function getKelasByKursus($id_kursus)
    {
        $query = "SELECT
                    kl.id_kelas,
                    kl.nama_kelas,
                    kl.kapasitas,
                    kl.id_kursus,
                    (
                        SELECT COUNT(*)
                        FROM pendaftaran p
                        WHERE p.id_kelas = kl.id_kelas
                        AND p.status_pendaftaran = 'Aktif'
                        AND EXISTS (
                            SELECT 1
                            FROM pembayaran pb
                            WHERE pb.id_pendaftaran = p.id_pendaftaran
                            AND pb.status_pembayaran = 'Lunas'
                        )
                    ) AS jumlah_siswa
                FROM kelas kl
                WHERE kl.id_kursus = :id_kursus
                AND kl.status = 'Aktif'
                ORDER BY kl.nama_kelas ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':id_kursus' => (int) $id_kursus
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menempatkan siswa ke kelas
    public function tempatkanKeKelas($id_pendaftaran, $id_kelas)
    {
        if ($id_pendaftaran <= 0 || $id_kelas <= 0) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            // Mengunci data pendaftaran
            $queryDaftar = "SELECT
                                id_pendaftaran,
                                id_kursus,
                                id_kelas,
                                status_pendaftaran
                            FROM pendaftaran
                            WHERE id_pendaftaran = :id_pendaftaran
                            FOR UPDATE";

            $stmtDaftar = $this->conn->prepare($queryDaftar);
            $stmtDaftar->execute([
                ':id_pendaftaran' => $id_pendaftaran
            ]);

            $pendaftaran = $stmtDaftar->fetch(PDO::FETCH_ASSOC);

            if (
                !$pendaftaran ||
                $pendaftaran['status_pendaftaran'] !== 'Aktif'
            ) {
                $this->conn->rollBack();
                return false;
            }

            // Memastikan pembayaran sudah lunas
            $queryBayar = "SELECT COUNT(*)
                           FROM pembayaran
                           WHERE id_pendaftaran = :id_pendaftaran
                           AND status_pembayaran = 'Lunas'";

            $stmtBayar = $this->conn->prepare($queryBayar);
            $stmtBayar->execute([
                ':id_pendaftaran' => $id_pendaftaran
            ]);

            if ((int) $stmtBayar->fetchColumn() === 0) {
                $this->conn->rollBack();
                return false;
            }

            // Mengunci kelas dan memastikan kursusnya sesuai
            $queryKelas = "SELECT
                                id_kelas,
                                id_kursus,
                                kapasitas,
                                status
                           FROM kelas
                           WHERE id_kelas = :id_kelas
                           FOR UPDATE";

            $stmtKelas = $this->conn->prepare($queryKelas);
            $stmtKelas->execute([
                ':id_kelas' => $id_kelas
            ]);

            $kelas = $stmtKelas->fetch(PDO::FETCH_ASSOC);

            if (
                !$kelas ||
                $kelas['status'] !== 'Aktif' ||
                (int) $kelas['id_kursus'] !== (int) $pendaftaran['id_kursus']
            ) {
                $this->conn->rollBack();
                return false;
            }

            // Menghitung siswa aktif di kelas tujuan
            $queryJumlah = "SELECT COUNT(*)
                            FROM pendaftaran
                            WHERE id_kelas = :id_kelas
                            AND status_pendaftaran = 'Aktif'
                            AND id_pendaftaran <> :id_pendaftaran";

            $stmtJumlah = $this->conn->prepare($queryJumlah);
            $stmtJumlah->execute([
                ':id_kelas' => $id_kelas,
                ':id_pendaftaran' => $id_pendaftaran
            ]);

            $jumlahSiswa = (int) $stmtJumlah->fetchColumn();

            if ($jumlahSiswa >= (int) $kelas['kapasitas']) {
                $this->conn->rollBack();
                return false;
            }

            // Menyimpan penempatan kelas
            $queryUpdate = "UPDATE pendaftaran
                            SET id_kelas = :id_kelas
                            WHERE id_pendaftaran = :id_pendaftaran";

            $stmtUpdate = $this->conn->prepare($queryUpdate);
            $stmtUpdate->execute([
                ':id_kelas' => $id_kelas,
                ':id_pendaftaran' => $id_pendaftaran
            ]);

            $this->conn->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log("Gagal menempatkan siswa ke kelas: " . $e->getMessage());

            return false;
        }
    }
}