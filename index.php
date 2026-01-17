<?php 
session_start();
if($_SESSION['status'] != "login"){
	header("location:login.php?pesan=belum_login");
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
	<title>Dashboard - SIMGUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">SIMGUD</a>
        <span class="navbar-text text-white">
            Halo, <?php echo $_SESSION['nama_lengkap']; ?> | <a href="logout.php" class="btn btn-sm btn-danger ms-2">Logout</a>
        </span>
      </div>
    </nav>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Stok Barang</h5>
                <a href="tambah.php" class="btn btn-light btn-sm">+ Tambah Data</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $data = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY id_barang DESC");
                        while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $d['kode_barang']; ?></td>
                            <td><?php echo $d['nama_barang']; ?></td>
                            <td><?php echo $d['kategori']; ?></td>
                            <td><?php echo $d['stok']; ?></td>
                            <td>Rp <?php echo number_format($d['harga_satuan'],0,',','.'); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>