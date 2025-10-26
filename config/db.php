<?php
$host = "localhost";
$user = "root"; // username XAMPP default
$pass = "";     // password kosong default XAMPP
$db   = "nateraproperti";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Optional: Set charset UTF-8
$conn->set_charset("utf8");
?>
