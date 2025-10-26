<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rumah_id = (int) $_POST['rumah_id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $query = "INSERT INTO minat (rumah_id, nama, telepon, email, catatan, tanggal)
              VALUES ('$rumah_id', '$nama', '$telepon', '$email', '$catatan', NOW())";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Terima kasih, minat Anda telah dikirim. Tim kami akan segera menghubungi Anda.'); 
        window.location='detail-rumah.php?id=$rumah_id';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data minat.'); 
        window.history.back();</script>";
    }
}
?>