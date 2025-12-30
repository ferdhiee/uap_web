<?php
// App/Service/HerbalProduct.php

namespace App\Service;

// 2. Child Class 1: Inheritance menggunakan 'extends'
class HerbalProduct extends WellnessService {
    public $use;

    public function __construct(string $name, float $price, string $use) {
        parent::__construct($name, $price); // Memanggil constructor Parent Class
        $this->category = "Herbal Product";
        $this->use = $use;
    }

    // Override method getInfo()
    public function getInfo(): string {
        // Mengakses property protected $this->name (diwarisi)
        $baseInfo = parent::getInfo();
        $basePrice = $this->getPriceInfo(); // Mengakses method protected (diwarisi)
        return $baseInfo . "\n   - Use: " . $this->use . "\n   - " . $basePrice;
    }

    // 5. Magic Method 3: __toString() - Dipanggil saat objek diperlakukan sebagai string
    public function __toString() {
        // Mengakses property protected $this->name (diwarisi)
        return "Product [{$this->name}] for {$this->use}";
    }
}