
<?php

class Pembayaran
{
    private $conn;
    private $table = "pembayaran";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /* Mengambil seluruh pembayaran */
    public function getAll()
    {
        $query = "SELECT
                    p.id_pembayaran,
                    p.id_pendaftaran,
                    p.order_id,
                    p.tanggal_bayar,
                    p.jumlah_bayar,
                    p.metode_pembayaran,
                    p.bukti_pembayaran,
                    p.tanggal_upload,
                    p.catatan_admin,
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

    /* Mengambil pembayaran berdasarkan ID */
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

        $stmt->bindValue(
            ':id_pembayaran',
            $id_pembayaran,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* Mengambil pembayaran milik siswa */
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
                p.bukti_pembayaran,
                p.tanggal_upload,
                p.catatan_admin,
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

    /* Menyimpan bukti transfer milik siswa */
    public function uploadBukti($id_pembayaran, $id_siswa, $nama_file)
    {
        $query = "
            UPDATE {$this->table} p
            INNER JOIN pendaftaran pd
                ON p.id_pendaftaran = pd.id_pendaftaran
            SET
                p.bukti_pembayaran = :bukti_pembayaran,
                p.tanggal_upload = NOW(),
                p.status_pembayaran = 'Pending',
                p.catatan_admin = NULL
            WHERE
                p.id_pembayaran = :id_pembayaran
                AND pd.id_siswa = :id_siswa
                AND p.status_pembayaran IN ('Pending', 'Gagal')
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':bukti_pembayaran' => $nama_file,
            ':id_pembayaran' => $id_pembayaran,
            ':id_siswa' => $id_siswa
        ]);

        return $stmt->rowCount() > 0;
    }

    /* Menyetujui pembayaran siswa */
    public function verifikasiPembayaran($id_pembayaran)
    {
        try {
            $this->conn->beginTransaction();

            /* Periksa pembayaran dan kunci baris selama transaksi */
            $query = "
                SELECT
                    id_pendaftaran,
                    bukti_pembayaran,
                    status_pembayaran
                FROM {$this->table}
                WHERE id_pembayaran = :id
                FOR UPDATE
            ";

            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':id' => $id_pembayaran
            ]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                !$data ||
                empty($data['bukti_pembayaran']) ||
                $data['status_pembayaran'] !== 'Pending'
            ) {
                $this->conn->rollBack();
                return false;
            }

            /* Ubah status pembayaran menjadi Lunas */
            $query = "
                UPDATE {$this->table}
                SET
                    status_pembayaran = 'Lunas',
                    tanggal_bayar = NOW(),
                    catatan_admin = NULL
                WHERE id_pembayaran = :id
                AND status_pembayaran = 'Pending'
            ";

            $stmt = $this->conn->prepare($query);

            $stmt->execute([
                ':id' => $id_pembayaran
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->conn->rollBack();
                return false;
            }

            /* Aktifkan pendaftaran siswa */
            $query = "
                UPDATE pendaftaran
                SET status_pendaftaran = 'Aktif'
                WHERE id_pendaftaran = :id_pendaftaran
                AND status_pendaftaran = 'Pending'
            ";

            $stmt = $this->conn->prepare($query);

            $stmt->execute([
                ':id_pendaftaran' => $data['id_pendaftaran']
            ]);

            /* Pastikan pendaftaran berhasil diaktifkan */
            if ($stmt->rowCount() !== 1) {
                $this->conn->rollBack();
                return false;
            }

            /* Simpan seluruh perubahan */
            $this->conn->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log(
                "Gagal memverifikasi pembayaran: " . $e->getMessage()
            );

            return false;
        }
    }

    /* Menolak pembayaran siswa */
    public function tolakPembayaran($id_pembayaran, $catatan)
    {
        try {
            $query = "
                UPDATE {$this->table}
                SET
                    status_pembayaran = 'Gagal',
                    tanggal_bayar = NULL,
                    catatan_admin = :catatan
                WHERE id_pembayaran = :id
                AND status_pembayaran = 'Pending'
                AND bukti_pembayaran IS NOT NULL
                AND bukti_pembayaran != ''
            ";

            $stmt = $this->conn->prepare($query);

            $stmt->execute([
                ':catatan' => $catatan,
                ':id' => $id_pembayaran
            ]);

            return $stmt->rowCount() === 1;

        } catch (PDOException $e) {

            error_log(
                "Gagal menolak pembayaran: " . $e->getMessage()
            );

            return false;
        }
    }

    /* Mengambil statistik pembayaran */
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