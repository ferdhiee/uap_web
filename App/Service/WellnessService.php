<?php
// App/Service/WellnessService.php

namespace App\Service;

// 1. Parent Class: WellnessService
abstract class WellnessService {
    // Implementasi Access Modifier pada property class:
    protected $name;         // Protected: Hanya bisa diakses oleh class ini dan class turunannya (Child Class).
    private $price;          // Private: Hanya bisa diakses di dalam class ini saja.
    public $category = "General Wellness"; // Public: Bisa diakses dari mana saja.

    // 5. Magic Method 1: __construct()
    public function __construct(string $name, float $price) {
        $this->name = $name;
        $this->price = $price;
        echo "✅ Creating new " . $this->category . ": " . $this->name . ".\n";
    }

    // Public method untuk informasi umum
    public function getInfo(): string {
        return "Service: " . $this->name . ", Category: " . $this->category . ".";
    }

    // Protected method untuk mendapatkan harga (dapat diakses oleh Child Class)
    protected function getPriceInfo(): string {
        // Mengakses property private $this->price
        return "Price: Rp" . number_format($this->price, 0, ',', '.') . ".";
    }

    // 5. Magic Method 2: __get() - Untuk mendemonstrasikan dan mengontrol akses ke property private/protected
    public function __get($property) {
        if ($property === 'price') {
            return "⛔ Access Denied: Price is private. Cannot be accessed directly from outside the class.";
        }
        if (property_exists($this, $property)) {
            return $this->$property;
        }
        return "Property '{$property}' not found or inaccessible.";
    }
}