<?php
// App/Service/WellnessProgram.php

namespace App\Service;

// 2. Child Class 2: Inheritance menggunakan 'extends'
class WellnessProgram extends WellnessService {
    public $durationDays;

    public function __construct(string $name, float $price, int $durationDays) {
        parent::__construct($name, $price); // Memanggil constructor Parent Class
        $this->category = "Wellness Program";
        $this->durationDays = $durationDays;
    }

    // Override method getInfo()
    public function getInfo(): string {
        $baseInfo = parent::getInfo();
        $basePrice = $this->getPriceInfo(); // Mengakses method protected (diwarisi)
        return $baseInfo . "\n   - Duration: " . $this->durationDays . " days\n   - " . $basePrice;
    }
}