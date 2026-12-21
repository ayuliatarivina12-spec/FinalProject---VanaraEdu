
<?php

class Absensi
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getTutorByUserId($id_user)
    {
        $query = "SELECT id_tutor, nama_lengkap
                  FROM tutor
                  WHERE id_user = :id_user
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    public function getJadwalTutor($id_tutor)
    {
        $query = "SELECT
                    j.id_jadwal,
                    j.id_kursus,
                    j.tanggal,
                    j.jam_mulai,
                    j.jam_selesai,
                    j.status,
                    k.nama_kursus,
                    kl.nama_kelas
                  FROM jadwal j
                  INNER JOIN kursus k ON j.id_kursus = k.id_kursus
                  INNER JOIN kelas kl ON j.id_kelas = kl.id_kelas
                  WHERE j.id_tutor = :id_tutor
                  AND j.status != 'Dibatalkan'
                  ORDER BY j.tanggal DESC, j.jam_mulai DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_tutor', $id_tutor, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJadwalByIdTutor($id_jadwal, $id_tutor)
    {
        $query = "SELECT
                    j.id_jadwal,
                    j.id_kursus,
                    j.tanggal,
                    j.jam_mulai,
                    j.jam_selesai,
                    j.status,
                    k.nama_kursus,
                    kl.nama_kelas
                  FROM jadwal j
                  INNER JOIN kursus k ON j.id_kursus = k.id_kursus
                  INNER JOIN kelas kl ON j.id_kelas = kl.id_kelas
                  WHERE j.id_jadwal = :id_jadwal
                  AND j.id_tutor = :id_tutor
                  AND j.status != 'Dibatalkan'
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        $stmt->bindValue(':id_tutor', $id_tutor, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    public function getSiswaByJadwal($id_jadwal, $id_kursus)
    {
        $query = "SELECT
                    s.id_siswa,
                    s.nama_lengkap,
                    a.status_kehadiran,
                    a.keterangan
                  FROM pendaftaran p
                  INNER JOIN siswa s ON p.id_siswa = s.id_siswa
                  LEFT JOIN absensi a
                    ON a.id_siswa = s.id_siswa
                    AND a.id_jadwal = :id_jadwal
                  WHERE p.id_kursus = :id_kursus
                  AND p.status_pendaftaran = 'Aktif'
                  ORDER BY s.nama_lengkap ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        $stmt->bindValue(':id_kursus', $id_kursus, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function simpanAbsensi($id_jadwal, $daftarSiswa, $statusData, $keteranganData)
    {
        $statusDiizinkan = ['Hadir', 'Izin', 'Sakit', 'Alfa'];

        $conn = $this->conn;
        $conn->beginTransaction();

        try {
            $stmtCek = $conn->prepare(
                "SELECT id_absensi
                 FROM absensi
                 WHERE id_siswa = :id_siswa
                 AND id_jadwal = :id_jadwal
                 LIMIT 1"
            );

            $stmtUpdate = $conn->prepare(
                "UPDATE absensi
                 SET status_kehadiran = :status,
                     keterangan = :keterangan,
                     waktu_absen = NOW()
                 WHERE id_absensi = :id_absensi"
            );

            $stmtInsert = $conn->prepare(
                "INSERT INTO absensi
                    (id_siswa, id_jadwal, status_kehadiran, keterangan, waktu_absen)
                 VALUES
                    (:id_siswa, :id_jadwal, :status, :keterangan, NOW())"
            );

            foreach ($daftarSiswa as $siswa) {
                $id_siswa = (int) $siswa['id_siswa'];

                if (!isset($statusData[$id_siswa])) {
                    continue;
                }

                $status = $statusData[$id_siswa];

                if (!in_array($status, $statusDiizinkan, true)) {
                    throw new Exception("Status kehadiran tidak valid.");
                }

                $keterangan = trim($keteranganData[$id_siswa] ?? '');

                $stmtCek->execute([
                    ':id_siswa' => $id_siswa,
                    ':id_jadwal' => $id_jadwal
                ]);

                $absensiLama = $stmtCek->fetch(PDO::FETCH_ASSOC);

                if ($absensiLama) {
                    $stmtUpdate->execute([
                        ':status' => $status,
                        ':keterangan' => $keterangan,
                        ':id_absensi' => $absensiLama['id_absensi']
                    ]);
                } else {
                    $stmtInsert->execute([
                        ':id_siswa' => $id_siswa,
                        ':id_jadwal' => $id_jadwal,
                        ':status' => $status,
                        ':keterangan' => $keterangan
                    ]);
                }
            }

            $conn->commit();

            return true;
        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            throw $e;
        }
    }
}