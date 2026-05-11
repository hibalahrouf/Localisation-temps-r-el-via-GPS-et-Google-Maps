<?php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);

    exit;
}

include_once __DIR__ . '/services/LocationService.php';
include_once __DIR__ . '/models/DeviceLocation.php';


$latitude = $_POST['latitude'] ?? null;
$longitude = $_POST['longitude'] ?? null;
$createdAt = $_POST['created_at'] ?? null;
$deviceCode = $_POST['device_code'] ?? null;


if (
    $latitude === null ||
    $longitude === null ||
    $createdAt === null ||
    $deviceCode === null
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Missing parameters"
    ]);

    exit;
}

try {

    $service = new LocationService();

    $location = new DeviceLocation(
        null,
        $latitude,
        $longitude,
        $createdAt,
        $deviceCode
    );

    $service->create($location);

    echo json_encode([
        "success" => true,
        "message" => "Location saved successfully"
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}