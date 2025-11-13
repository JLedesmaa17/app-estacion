<?php
// controllers/StationsController.php
require_once __DIR__ . '/../models/StationModel.php';
require_once __DIR__ . '/../libraries/ApiClient.php';

class StationsController {
    private $model;
    private $api;

    public function __construct() {
        $this->model = new StationModel();
        $this->api = new ApiClient(API_BASE);
    }

    public function panel() {
        // si quieres, puedes obtener datos server-side: $stations = $this->model->getAll();
        // pero para seguir la consigna (frontend fetch), solo mostramos la vista
        require __DIR__ . '/../views/panel.php';
    }

    public function detalle($chipid) {
        // pasar chipid a la vista
        $chipid = htmlspecialchars($chipid ?? '');
        require __DIR__ . '/../views/detalle.php';
    }
}
