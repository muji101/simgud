<?php
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "UPDATE barang SET kode_barang='$kode', nama_barang='$nama', kategori='$kategori', stok='$stok', harga_satuan='$harga' WHERE id_barang='$id'");
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header">Edit Barang</div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3"><label>Kode Barang</label><input type="text" name="kode" class="form-control" value="<?php echo $d['kode_barang']; ?>" required></div>
                    <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama" class="form-control" value="<?php echo $d['nama_barang']; ?>" required></div>
                    <div class="mb-3"><label>Kategori</label><input type="text" name="kategori" class="form-control" value="<?php echo $d['kategori']; ?>" required></div>
                    <div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?php echo $d['stok']; ?>" required></div>
                    <div class="mb-3"><label>Harga Satuan</label><input type="number" name="harga" class="form-control" value="<?php echo $d['harga_satuan']; ?>" required></div>
                    <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>