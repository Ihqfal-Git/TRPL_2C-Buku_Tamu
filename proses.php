<?php

session_start();
include("koneksi.php");

if (isset($_POST['nama']) && isset($_POST['email']) && isset($_POST['komentar'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "INSERT INTO tamu (nama, email, komentar)
            VALUES ('$nama', '$email', '$komentar')";
    
    $query = $koneksi->query($sql);

    header("Location: index.php?p=create&msg=OK");
    exit;

} else {
    echo "Data tidak lengkap.";
}

if(isset($_GET['aksi']) == 'hapus') {
    $id = $_GET['id'];
    $query = $koneksi->query("DELETE FROM tamu WHERE id='$id'");
    header("Location: index.php?p=bukutamu");
}
?>