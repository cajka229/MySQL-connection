<?php
//database connection
$dsn = "mysql:host=localhost; dbname=php_practice";
$dbusername = "root";
$dbpassword = "";

try {
    $pdo=new PDO($dsn, $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "coonection failed: " .$e->getMessage();
}