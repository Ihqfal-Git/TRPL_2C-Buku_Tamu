<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM tamu WHERE id=$id");
}

header("Location: index.php?p=bukutamu&msg=del");
exit;
?>