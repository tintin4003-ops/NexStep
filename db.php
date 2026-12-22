<?php

$dsn  = "mysql:host=localhost;dbname=nexstep_db;charset=utf8mb4";
$user = "root";  
$pass = "";       

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed. Start MySQL in XAMPP and open setup.php once.");
}
