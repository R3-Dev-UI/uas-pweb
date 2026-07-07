<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM barang WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi,"UPDATE barang SET
        nama_barang='$nama_barang',
        kategori='$kategori',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='barang.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary">
<h3>Edit Barang</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control" value="<?= $d['nama_barang']; ?>" required>
</div>

<div class="form-group">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control" value="<?= $d['kategori']; ?>" required>
</div>

<div class="form-group">
<label>Harga</label>
<input type="number" name="harga" class="form-control" value="<?= $d['harga']; ?>" required>
</div>

<div class="form-group">
<label>Stok</label>
<input type="number" name="stok" class="form-control" value="<?= $d['stok']; ?>" required>
</div>

<button type="submit" name="update" class="btn btn-success">
Update
</button>

<a href="barang.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>