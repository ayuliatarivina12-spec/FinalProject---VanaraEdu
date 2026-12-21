
<?php

class Pembayaran
{
    private $conn;
    private $table = "pembayaran";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "SELECT
                    p.id_pembayaran,
                    p.id_pendaftaran,
                    p.order_id,
                    p.tanggal_bayar,
                    p.jumlah_bayar,
                    p.metode_pembayaran,
                    p.status_pembayaran,
                    p.payment_type,
                    s.nama_lengkap,
                    k.nama_kursus
                  FROM {$this->table} p
                  INNER JOIN pendaftaran pd
                    ON p.id_pendaftaran = pd.id_pendaftaran
                  INNER JOIN siswa s
                    ON pd.id_siswa = s.id_siswa
                  INNER JOIN kursus k
                    ON pd.id_kursus = k.id_kursus
                  ORDER BY p.id_pembayaran DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_pembayaran)
    {
        $query = "SELECT
                    p.*,
                    s.nama_lengkap,
                    k.nama_kursus
                  FROM {$this->table} p
                  INNER JOIN pendaftaran pd
                    ON p.id_pendaftaran = pd.id_pendaftaran
                  INNER JOIN siswa s
                    ON pd.id_siswa = s.id_siswa
                  INNER JOIN kursus k
                    ON pd.id_kursus = k.id_kursus
                  WHERE p.id_pembayaran = :id_pembayaran";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_pembayaran', $id_pembayaran, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function getBySiswa($id_siswa)
{
    $query = "
        SELECT
            p.id_pembayaran,
            p.id_pendaftaran,
            p.order_id,
            p.tanggal_bayar,
            p.jumlah_bayar,
            p.metode_pembayaran,
            p.status_pembayaran,
            p.payment_type,
            k.nama_kursus
        FROM {$this->table} p
        INNER JOIN pendaftaran pd
            ON p.id_pendaftaran = pd.id_pendaftaran
        INNER JOIN kursus k
            ON pd.id_kursus = k.id_kursus
        WHERE pd.id_siswa = :id_siswa
        ORDER BY p.id_pembayaran DESC
    ";

    $stmt = $this->conn->prepare($query);

    $stmt->execute([
        ':id_siswa' => $id_siswa
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function getStatistik()
    {
        $query = "SELECT
                    COUNT(*) AS total_transaksi,
                    SUM(CASE
                        WHEN status_pembayaran = 'Lunas' THEN 1
                        ELSE 0
                    END) AS total_lunas,
                    SUM(CASE
                        WHEN status_pembayaran = 'Pending' THEN 1
                        ELSE 0
                    END) AS total_pending,
                    SUM(CASE
                        WHEN status_pembayaran = 'Gagal' THEN 1
                        ELSE 0
                    END) AS total_gagal,
                    SUM(CASE
                        WHEN status_pembayaran = 'Lunas' THEN jumlah_bayar
                        ELSE 0
                    END) AS total_pendapatan
                  FROM {$this->table}";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}