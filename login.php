<!DOCTYPE html>
<html>
<head>
	<title>Login - SIMGUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-login { width: 350px; }
    </style>
</head>
<body>
	<div class="card card-login shadow">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">Login Admin</h4>
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert alert-danger'>Login gagal! Username/Password salah.</div>";
                }else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert alert-success'>Anda berhasil logout.</div>";
                }else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert alert-warning'>Silahkan login dulu.</div>";
                }
            }
            ?>
            <form method="post" action="cek_login.php">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="admin" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="admin123" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login Masuk</button>
            </form>
        </div>
	</div>
</body>
</html>