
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
                                    'Virtual Account',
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
}