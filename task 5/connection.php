<?php
$host     = 'localhost';
$dbname   = 'task 5';
$username = 'root';
$password = '';

try {
    $conn = new PDO( "mysql:host=$host;dbname=$dbname;", $username,$password );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
