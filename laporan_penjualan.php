<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>

<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-primary">
    <h3>Laporan Penjualan</h3>
</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Total Harga</th>
<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query = mysqli_query($koneksi,"SELECT * FROM penjualan");
while($data=mysqli_fetch_array($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_barang']; ?></td>

<td><?= $data['jumlah']; ?></td>

<td>Rp <?= number_format($data['total_harga'],0,',','.'); ?></td>

<td><?= date('d-m-Y',strtotime($data['tanggal'])); ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>