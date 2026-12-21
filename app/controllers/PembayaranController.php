
<?php

require_once __DIR__ . '/../models/Pembayaran.php';

class PembayaranController
{
    private $pembayaran;

    public function __construct($db)
    {
        $this->pembayaran = new Pembayaran($db);
    }

    public function getSemuaPembayaran()
    {
        return $this->pembayaran->getAll();
    }

    public function getPembayaranById($id)
    {
        return $this->pembayaran->getById((int) $id);
    }

    public function getStatistikPembayaran()
    {
        return $this->pembayaran->getStatistik();
    }

public function getPembayaranSiswa($id_siswa)
{
    if (empty($id_siswa)) {
        return [];
    }

    return $this->pembayaran->getBySiswa((int) $id_siswa);
}

}