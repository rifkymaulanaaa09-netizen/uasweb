<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (isset($_POST['simpan'])) {

    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $jenis       = mysqli_real_escape_string($conn, $_POST['jenis']);
    $tanggal     = $_POST['tanggal'];
    $waktu       = $_POST['waktu'];
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $narasumber  = mysqli_real_escape_string($conn, $_POST['narasumber']);
    $kuota       = $_POST['kuota'];
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $poster = "";

    if(isset($_FILES['poster']) && $_FILES['poster']['error']==0){

        $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);

        $poster = time().".".$ext;

        move_uploaded_file(
            $_FILES['poster']['tmp_name'],
            "img/".$poster
        );

    }

    mysqli_query($conn,"INSERT INTO event
    (judul,jenis,tanggal,waktu,lokasi,narasumber,kuota,deskripsi,poster)

    VALUES

    ('$judul',
    '$jenis',
    '$tanggal',
    '$waktu',
    '$lokasi',
    '$narasumber',
    '$kuota',
    '$deskripsi',
    '$poster')");

    echo "<script>
            alert('Data berhasil disimpan');
            window.location='event.php';
          </script>";

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Tambah Event</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Judul Event</label>

<input
type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jenis Event</label>

<select
name="jenis"
class="form-select">

<option value="Seminar">Seminar</option>
<option value="Workshop">Workshop</option>
<option value="Lomba">Lomba</option>
<option value="Pelatihan">Pelatihan</option>

</select>

</div>

<div class="row">

<div class="col">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="col">

<label>Waktu</label>

<input
type="time"
name="waktu"
class="form-control"
required>

</div>

</div>

<br>

<div class="mb-3">

<label>Lokasi</label>

<input
type="text"
name="lokasi"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Narasumber</label>

<input
type="text"
name="narasumber"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kuota</label>

<input
type="number"
name="kuota"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label>Poster</label>

<input
type="file"
name="poster"
class="form-control"
accept="image/*">

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

<a
href="event.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>