
<?php

require_once __DIR__ . '/../models/Orangtua.php';

class OrangtuaController
{
    private $orangtua;

    public function __construct($db)
    {
        $this->orangtua = new Orangtua($db);
    }

    public function getProfil($id_user): ?array
{
    if (empty($id_user)) {
        return null;
    }

    $profil = $this->orangtua->getByUserId((int) $id_user);

    if (!$profil) {
        return null;
    }

    return $profil;
}

public function getDaftarAnak($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->orangtua->getAnakByOrangtua(
        (int) $profil['id_orangtua']
    );
}

public function getNilaiSemuaAnak($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->orangtua->getNilaiAnak(
        (int) $profil['id_orangtua']
    );
}

public function getPembayaranSemuaAnak($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->orangtua->getPembayaranAnak(
        (int) $profil['id_orangtua']
    );
}

public function getPerkembanganSemuaAnak($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->orangtua->getPerkembanganAnak(
        (int) $profil['id_orangtua']
    );
}

public function getAbsensiSemuaAnak($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->orangtua->getAbsensiAnak(
        (int) $profil['id_orangtua']
    );
}
}