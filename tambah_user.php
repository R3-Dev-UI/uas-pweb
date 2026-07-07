<?php
$koneksi = mysqli_connect("localhost","root","","db_admin");

if(isset($_POST['simpan'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $status   = $_POST['status'];

    mysqli_query($koneksi,"INSERT INTO user(username,password,status)
                           VALUES('$username','$password','$status')");

    echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='user.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Tambah User</title>

<link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>

<body class="hold-transition">

<div class="container mt-5">

<div class="card card-primary">

<div class="card-header">
<h3 class="card-title">Tambah User</h3>
</div>

<form method="POST">

<div class="card-body">

<div class="form-group">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="text" name="password" class="form-control" required>
</div>

<div class="form-group">
<label>Status</label>

<select name="status" class="form-control">
    <option value="1">Aktif</option>
    <option value="0">Non Aktif</option>
</select>

</div>

</div>

<div class="card-footer">

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fas fa-save"></i> Simpan
</button>

<a href="user.php" class="btn btn-secondary">
Kembali
</a>

</div>

</form>

</div>

</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

</body>
</html>