<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM event ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

table{
    background:white;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">

SMART EVENT CAMPUS

</span>

<div>

<a href="dashboard.php" class="btn btn-light btn-sm">

Dashboard

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">

<h3>Data Event</h3>

<a href="tambah.php" class="btn btn-success">

+ Tambah Event

</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Poster</th>
<th>Judul</th>
<th>Jenis</th>
<th>Tanggal</th>
<th>Lokasi</th>
<th>Kuota</th>
<th width="220">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td align="center">

<?php

if($row['poster']!=""){

?>

<img
src="img/<?= $row['poster']; ?>"
width="80"
height="80"
style="object-fit:cover;">

<?php

}else{

echo "-";

}

?>

</td>

<td><?= $row['judul']; ?></td>

<td><?= $row['jenis']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['lokasi']; ?></td>

<td><?= $row['kuota']; ?></td>

<td>

<a
href="detail.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

Detail

</a>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">

Hapus

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>