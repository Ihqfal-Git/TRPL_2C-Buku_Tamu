<?php
$koneksi = new mysqli("localhost", "root", "", "db_bukutamu1");

if (!$koneksi) 
{
    die("Gagal terhubung dengan database : " . mysqli_connect_error());
}
?>