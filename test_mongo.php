<?php

require 'vendor/autoload.php'; // if using Composer

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    echo "MongoDB connected successfully!";
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>