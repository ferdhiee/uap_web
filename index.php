<?php
// index.php

// Simulasi Autoloading - Memastikan file class sudah dimuat
require_once 'App/Service/WellnessService.php';
require_once 'App/Service/HerbalProduct.php';
require_once 'App/Service/WellnessProgram.php';

// 2. Implementasi 'use' untuk mengimpor Child Class
use App\Service\HerbalProduct;
use App\Service\WellnessProgram;

echo "========================================================\n";
echo "           Bloom Wellness OOP Implementation\n";
echo "========================================================\n\n";

// 3. Implementasi Object Instantiation (Membuat objek)
echo "--- 📦 Produk Herbal (HerbalProduct) ---\n";
$product1 = new HerbalProduct("Detox Green Tea", 150000, "Body Detoxification");
echo "--------------------------------------------------------\n";
echo "Demonstrasi Inheritance & Method:\n";
echo $product1->getInfo();
echo "\n";

// Demonstrasi Access Modifier (price adalah private) & Magic Method __get()
echo "Demonstrasi Access Modifier & Magic Method __get():\n";
echo "Direct Access to \$price: " . $product1->price . "\n"; // Ini akan memanggil __get()
echo "Direct Access to public \$category: " . $product1->category . "\n";
echo "--------------------------------------------------------\n";

// Demonstrasi Magic Method __toString()
echo "Demonstrasi Magic Method __toString():\n";
echo "Object as string: " . $product1 . "\n"; // Ini akan memanggil __toString()
echo "========================================================\n\n";


echo "--- 🧘 Program Wellness (WellnessProgram) ---\n";
$program1 = new WellnessProgram("Mindful Living", 1500000, 30);
echo "--------------------------------------------------------\n";
echo "Demonstrasi Inheritance & Method:\n";
echo $program1->getInfo();
echo "\n";

echo "Direct Access to public \$durationDays: " . $program1->durationDays . " days\n";
echo "========================================================\n";