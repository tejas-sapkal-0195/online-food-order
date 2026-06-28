<?php
require_once __DIR__ . '/constants.php';

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

// Check connection
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Create database if not exists
$db_create_sql = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
mysqli_query($conn, $db_create_sql);

// Select database
mysqli_select_db($conn, DB_NAME);

?>
