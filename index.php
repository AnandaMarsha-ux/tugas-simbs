<?php 
include "koneksi.php"; 
if (!isset($_SESSION['user'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar bg-dark navbar-dark">
    <div class="container">
        <span class="navbar-brand">SIMBS</span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Selamat datang, <?= $_SESSION['user']; ?></h3>

    <a href="kategori/index.php" class="btn btn-primary mt-3">Kelola Kategori</a>
    <a href="buku/index.php" class="btn btn-success mt-3">Kelola Buku</a>
</div>

</body>
</html>
