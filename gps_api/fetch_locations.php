<?php

header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . '/services/LocationService.php';

try {

    $service = new LocationService();

    $data = $service->getAll();

    echo json_encode([
        "success" => true,
        "locations" => $data
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}