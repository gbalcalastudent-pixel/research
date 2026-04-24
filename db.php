<?php
$conn = new mysqli("localhost", "root", "", "brunstar_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>