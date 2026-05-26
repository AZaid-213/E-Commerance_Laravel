<?php
/**
 * Demo Image Creator Script
 * This script creates placeholder images for testing the e-commerce application
 * Run this script to generate demo images p1.jpeg through p18.jpeg
 */

// Create the img directory if it doesn't exist
$imgDir = 'public/img/';
if (!is_dir($imgDir)) {
    mkdir($imgDir, 0755, true);
}

// Product names for demo images
$products = [
    'p1.jpeg' => 'Classic Cotton T-Shirt',
    'p2.jpeg' => 'Denim Jacket',
    'p3.jpeg' => 'Summer Dress',
    'p4.jpeg' => 'Casual Sneakers',
    'p5.jpeg' => 'Formal Shirt',
    'p6.jpeg' => 'Leather Handbag',
    'p7.jpeg' => 'Sports Hoodie',
    'p8.jpeg' => 'Skinny Jeans',
    'p9.jpeg' => 'Running Shoes',
    'p10.jpeg' => 'Wool Sweater',
    'p11.jpeg' => 'Baseball Cap',
    'p12.jpeg' => 'Polo Shirt',
    'p13.jpeg' => 'Ankle Boots',
    'p14.jpeg' => 'Silk Scarf',
    'p15.jpeg' => 'Cargo Pants',
    'p16.jpeg' => 'Leather Wallet',
    'p17.jpeg' => 'Windbreaker Jacket',
    'p18.jpeg' => 'Designer Sunglasses'
];

// Colors for variety
$colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F'];

foreach ($products as $filename => $productName) {
    $imagePath = $imgDir . $filename;
    
    // Skip if image already exists
    if (file_exists($imagePath)) {
        echo "Image $filename already exists, skipping...\n";
        continue;
    }
    
    // Create a 400x400 image
    $image = imagecreate(400, 400);
    
    // Random background color
    $bgColor = $colors[array_rand($colors)];
    list($r, $g, $b) = sscanf($bgColor, "#%02x%02x%02x");
    $backgroundColor = imagecolorallocate($image, $r, $g, $b);
    
    // Text color (white)
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    // Fill background
    imagefill($image, 0, 0, $backgroundColor);
    
    // Add product name text
    $fontSize = 5;
    $textWidth = imagefontwidth($fontSize) * strlen($productName);
    $textHeight = imagefontheight($fontSize);
    $x = (400 - $textWidth) / 2;
    $y = (400 - $textHeight) / 2;
    
    imagestring($image, $fontSize, $x, $y - 20, $productName, $textColor);
    
    // Add filename text
    $filenameWidth = imagefontwidth(3) * strlen($filename);
    $filenameX = (400 - $filenameWidth) / 2;
    imagestring($image, 3, $filenameX, $y + 20, $filename, $textColor);
    
    // Save as JPEG
    imagejpeg($image, $imagePath, 90);
    imagedestroy($image);
    
    echo "Created demo image: $filename\n";
}

echo "\nDemo images created successfully!\n";
echo "You can now test the application with these placeholder images.\n";
echo "Replace them with actual product images as needed.\n";
?>