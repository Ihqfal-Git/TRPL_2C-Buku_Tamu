<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Aplikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">Buku Tamu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?php echo (!isset($_GET['p']) || $_GET['p']=='home') ? 'active' : ''; ?>" 
             href="index.php?p=home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo (isset($_GET['p']) && $_GET['p']=='bukutamu') ? 'active' : ''; ?>" 
             href="index.php?p=bukutamu">Buku Tamu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo (isset($_GET['p']) && $_GET['p']=='pengguna') ? 'active' : ''; ?>" 
             href="index.php?p=pengguna">Pengguna</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
    <?php
    $page = (isset($_GET['p'])) ? $_GET['p'] : "home";
    if ($page == "home") include "home.php";
    if ($page == "bukutamu") include "list.php";
    if ($page == "create") include "gbook.php";
    if ($page == "edit") include "edit.php";
    if ($page == "pengguna") include "pengguna.php";
    if ($page == "hapus") include "hapus.php";
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>