<?php
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php';

if(isset($_POST['submit'])){
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "INSERT INTO barang VALUES(NULL,'$kode','$nama','$kategori','$stok','$harga')");
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header">Form Tambah Barang</div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3"><label>Kode Barang</label><input type="text" name="kode" class="form-control" required></div>
                    <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-3"><label>Kategori</label><input type="text" name="kategori" class="form-control" required></div>
                    <div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
                    <div class="mb-3"><label>Harga Satuan</label><input type="number" name="harga" class="form-control" required></div>
                    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>