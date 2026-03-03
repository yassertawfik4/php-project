<?php

require "navbar.php";
echo "<h1 class='test-success text-center mt-5'>connection With Database</h1>";

$dbType = "mysql";
$dbName = "iti_os_46_2026";
$host = "localhost"; // localhost:3307
$userName = "yassertawfik";
$password = "";

try {
    $connection = new PDO("$dbType:host=$host;dbname=$dbName", $userName, $password);
    session_start();
} catch (PDOException $e) {

    echo $e->getMessage();

}