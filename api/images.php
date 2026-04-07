<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$category = isset($_GET['category']) ? $_GET['category'] : '';

if (empty($category)) {
    echo json_encode(['error' => 'Category is required']);
    exit;
}

$directory = "../images/" . $category; 
$images = [];

if (is_dir($directory)) {
    $files = scandir($directory);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
            // Use a relative path from the index.html location
            $images[] = "images/" . $category . "/" . $file; 
        }
    }
}

echo json_encode($images);
