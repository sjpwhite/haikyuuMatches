<?php

require_once 'config.php';

try {
    $conn = new PDO("mysql:host=$hostname;dbname=$dbname;charset=utf8mb4", $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "yay";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}