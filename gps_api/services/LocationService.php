<?php

include_once __DIR__ . '/../interfaces/CrudOperations.php';
include_once __DIR__ . '/../models/DeviceLocation.php';
include_once __DIR__ . '/../database/Database.php';

class LocationService implements CrudOperations {

    private $db;

    public function __construct() {

        $this->db = new Database();
    }

    // INSERT LOCATION

    public function create($location) {

        $sql = "INSERT INTO device_locations(latitude, longitude, created_at, device_code)
                VALUES (?, ?, ?, ?)";

        $statement = $this->db
                          ->getConnection()
                          ->prepare($sql);

        $statement->execute([
            $location->getLatitude(),
            $location->getLongitude(),
            $location->getCreatedAt(),
            $location->getDeviceCode()
        ]);

        return true;
    }

    // FETCH ALL LOCATIONS

    public function getAll() {

        $query = "SELECT * FROM device_locations";

        $statement = $this->db
                          ->getConnection()
                          ->prepare($query);

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // UNUSED METHODS

    public function update($object) {}

    public function delete($object) {}

    public function findById($id) {}
}