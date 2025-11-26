<?php
if (isset($_GET['msg']) && $_GET['msg'] == 'OK') { 
    echo "
    <div id='notif' class='alert alert-success text-center shadow-sm rounded-3 mx-3 mt-3'>
        Data berhasil ditambahkan
    </div>";
}
?>

<div class="container my-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Isi Buku Tamu</h2>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-body">

            <form method="POST" action="proses.php">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Komentar</label>
                    <textarea name="komentar" rows="4" class="form-control" required></textarea>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-sm px-3 rounded-pill">Kirim</button>
                    <a href="index.php?p=bukutamu" class="btn btn-success btn-sm px-3 rounded-pill">Lihat List</a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
setTimeout(function() {
    var notif = document.getElementById('notif');
    if (notif) notif.style.display = 'none';
}, 4000);
</script>