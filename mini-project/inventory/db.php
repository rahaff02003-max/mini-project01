<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "inventory1";

$conn = new mysqli($host, $user, $pass);

$conn->query("CREATE DATABASE IF NOT EXISTS $db");
$conn->select_db($db);

$conn->query("CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) UNIQUE,
password VARCHAR(100),
role ENUM('admin','user') DEFAULT 'user'
)");

$conn->query("CREATE TABLE IF NOT EXISTS products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
category VARCHAR(100),
quantity INT,
unit VARCHAR(20),
price DECIMAL(10,2),
expiry DATE
)");
?>
