<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("Nomor tidak ditemukan");
}

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id = $id");
$d = mysqli_fetch_assoc($data);

if (!$d) { 
    die("Data tidak ditemukan"); 
}

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $komentar = mysqli_real_escape_string($koneksi, $_POST['komentar']);

    mysqli_query($koneksi, "
        UPDATE tamu SET
            nama='$nama',
            email='$email',
            komentar='$komentar'
        WHERE id=$id
    ");

    header("Location: index.php?p=bukutamu&msg=ok");
    exit;
}
?>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-header bg-warning text-dark text-center py-3 rounded-top-4">
                    <h4 class="mb-0 fw-bold">Edit Data Tamu</h4>
                </div>

                <div class="card-body p-4">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" name="nama" class="form-control rounded-3"
                                   value="<?php echo htmlspecialchars($d['nama']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control rounded-3"
                                   value="<?php echo htmlspecialchars($d['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Komentar</label>
                            <textarea name="komentar" class="form-control rounded-3" rows="4" required><?php 
                                echo htmlspecialchars($d['komentar']); 
                            ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="index.php?p=bukutamu" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-success px-4 rounded-pill">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>