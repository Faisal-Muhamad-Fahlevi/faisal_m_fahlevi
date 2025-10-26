<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $query = "INSERT INTO pesan (nama, email, pesan, tanggal) 
              VALUES ('$nama', '$email', '$pesan', NOW())";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pesan berhasil dikirim! Terima kasih sudah menghubungi kami.'); 
        window.location='kontak.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat mengirim pesan.'); 
        window.history.back();</script>";
    }
}
?>
