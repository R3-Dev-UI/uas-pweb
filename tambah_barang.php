<?php

include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi,"
        INSERT INTO barang
        (nama_barang,kategori,harga,stok)
        VALUES
        ('$nama_barang','$kategori','$harga','$stok')
    ");

    echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='barang.php';
          </script>";

}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Tambah Barang</title>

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

<div class="form-group">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" required>
</div>

<div class="form-group">
    <label>Kategori</label>
    <input type="text" name="kategori" class="form-control" required>
</div>

<div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" required>
</div>

<div class="form-group">
    <label>Stok</label>
    <input type="number" name="stok" class="form-control" required>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
    Simpan
</button>

<a href="barang.php" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>

</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

</body>
</html>