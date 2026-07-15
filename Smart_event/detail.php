<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn,"SELECT * FROM event WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Detail Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    border:none;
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

<a href="event.php" class="btn btn-light btn-sm">

Kembali

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3><?= htmlspecialchars($data['judul']); ?></h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">

<?php

if($data['poster']!="" && file_exists("img/".$data['poster'])){

?>

<img
src="img/<?= $data['poster']; ?>"
class="img-fluid rounded shadow">

<?php

}else{

?>

<img
src="https://via.placeholder.com/350x400?text=No+Image"
class="img-fluid rounded shadow">

<?php

}

?>

</div>

<div class="col-md-8">

<table class="table table-bordered">

<tr>

<th width="180">Judul</th>

<td><?= htmlspecialchars($data['judul']); ?></td>

</tr>

<tr>

<th>Jenis</th>

<td><?= htmlspecialchars($data['jenis']); ?></td>

</tr>

<tr>

<th>Tanggal</th>

<td><?= $data['tanggal']; ?></td>

</tr>

<tr>

<th>Waktu</th>

<td><?= $data['waktu']; ?></td>

</tr>

<tr>

<th>Lokasi</th>

<td><?= htmlspecialchars($data['lokasi']); ?></td>

</tr>

<tr>

<th>Narasumber</th>

<td><?= htmlspecialchars($data['narasumber']); ?></td>

</tr>

<tr>

<th>Kuota</th>

<td><?= $data['kuota']; ?> Peserta</td>

</tr>

<tr>

<th>Deskripsi</th>

<td><?= nl2br(htmlspecialchars($data['deskripsi'])); ?></td>

</tr>

</table>

<a
href="edit.php?id=<?= $data['id']; ?>"
class="btn btn-warning">

Edit

</a>

<a
href="hapus.php?id=<?= $data['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Yakin ingin menghapus event ini?')">

Hapus

</a>

<a
href="event.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>