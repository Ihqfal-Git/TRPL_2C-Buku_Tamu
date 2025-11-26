<?php
include("koneksi.php");
// Notifikasi Update
if (isset($_GET['msg']) && $_GET['msg'] == 'ok') { 
    echo "
    <div id='notif' class='alert alert-success text-center shadow-sm rounded-3 mx-3 mt-3'>
        Data berhasil diperbarui
    </div>";
}

// Notifikasi Delete
if (isset($_GET['msg']) && $_GET['msg'] == 'del') { 
    echo "
    <div id='notif' class='alert alert-success text-center shadow-sm rounded-3 mx-3 mt-3'>
        Data berhasil dihapus
    </div>";
}
?>

<div class="container my-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Daftar Buku Tamu</h2>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Komentar</th>
                            <th>Date</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $no = 1;
                    $tampil = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id DESC");

                    while ($data = mysqli_fetch_assoc($tampil)) {
                        echo "
                        <tr>
                            <td>".$no++."</td>
                            <td>".$data['id']."</td>
                            <td>".htmlspecialchars($data['nama'])."</td>
                            <td>".htmlspecialchars($data['email'])."</td>
                            <td>".nl2br(htmlspecialchars($data['komentar']))."</td>
                            <td>".htmlspecialchars($data['date_created'])."</td>
                            <td class='text-center'>
                                <a href='index.php?p=edit&id=".$data['id']."' class='btn btn-warning btn-sm px-3 rounded-pill'>Edit</a>
                                <a href='index.php?p=hapus&id=".$data['id']."' class='btn btn-danger btn-sm px-3 rounded-pill'
                                   onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                            </td>
                        </tr>";
                    }
                    ?>

                    </tbody>
                </table>
            </div>

            <div class="text-center mt-3">
                <a href="index.php?p=create" class="btn btn-success btn-lg rounded-pill px-4">Tambahkan</a>
            </div>

        </div>
    </div>
</div>

<script>
setTimeout(function() {
    var notif = document.getElementById('notif');
    if (notif) notif.style.display = 'none';
}, 4000);
</script>