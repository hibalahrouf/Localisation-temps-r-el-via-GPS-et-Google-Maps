<?php

class DeviceLocation {

    private $locationId;
    private $latValue;
    private $longValue;
    private $createdAt;
    private $deviceCode;

    public function __construct($locationId, $latValue, $longValue, $createdAt, $deviceCode) {

        $this->locationId = $locationId;
        $this->latValue = $latValue;
        $this->longValue = $longValue;
        $this->createdAt = $createdAt;
        $this->deviceCode = $deviceCode;
    }

    // GETTERS

    public function getLocationId() {
        return $this->locationId;
    }

    public function getLatitude() {
        return $this->latValue;
    }

    public function getLongitude() {
        return $this->longValue;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function getDeviceCode() {
        return $this->deviceCode;
    }

    // SETTERS

    public function setLatitude($latValue) {
        $this->latValue = $latValue;
    }

    public function setLongitude($longValue) {
        $this->longValue = $longValue;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = $createdAt;
    }

    public function setDeviceCode($deviceCode) {
        $this->deviceCode = $deviceCode;
    }
}