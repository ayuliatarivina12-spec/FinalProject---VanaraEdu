
<?php

class Dashboard
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Mengambil statistik dashboard admin
    public function getStatistik()
    {
        $sql = "
            SELECT
                (
                    SELECT COUNT(*)
                    FROM user
                    WHERE status = 'Aktif'
                ) AS total_pengguna,

                (
                    SELECT COUNT(*)
                    FROM siswa s
                    JOIN user u ON s.id_user = u.id_user
                    WHERE u.status = 'Aktif'
                ) AS total_siswa,

                (
                    SELECT COUNT(*)
                    FROM tutor t
                    JOIN user u ON t.id_user = u.id_user
                    WHERE u.status = 'Aktif'
                ) AS total_tutor,

                (
                    SELECT COUNT(*)
                    FROM kursus
                    WHERE status = 'Aktif'
                ) AS total_kursus,

                (
                    SELECT COUNT(*)
                    FROM jadwal
                    WHERE status = 'Terjadwal'
                ) AS total_jadwal,

                (
                    SELECT COUNT(*)
                    FROM pembayaran
                    WHERE status_pembayaran = 'Pending'
                ) AS pembayaran_pending
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}