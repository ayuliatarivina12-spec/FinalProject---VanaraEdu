
<?php

require_once __DIR__ . '/../models/Dashboard.php';

class DashboardController
{
    private $dashboardModel;

    public function __construct($db)
    {
        $this->dashboardModel = new Dashboard($db);
    }

    // Mengambil statistik dashboard
    public function index()
    {
        return $this->dashboardModel->getStatistik();
    }
}