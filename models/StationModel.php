<?php
// models/StationModel.php
class StationModel {
    private $dataFile;

    public function __construct() {
        $this->dataFile = __DIR__ . '/../assets/data/stations.json';
    }

    public function getAll() {
        if (!file_exists($this->dataFile)) return [];
        $json = file_get_contents($this->dataFile);
        return json_decode($json, true);
    }

    public function findByChip($chipid) {
        $all = $this->getAll();
        foreach ($all as $s) {
            if (($s['chipid'] ?? '') == $chipid) return $s;
        }
        return null;
    }
}
