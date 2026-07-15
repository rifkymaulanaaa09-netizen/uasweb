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

if(isset($_POST['update'])){

    $judul      = mysqli_real_escape_string($conn,$_POST['judul']);
    $jenis      = mysqli_real_escape_string($conn,$_POST['jenis']);
    $tanggal    = $_POST['tanggal'];
    $waktu      = $_POST['waktu'];
    $lokasi     = mysqli_real_escape_string($conn,$_POST['lokasi']);
    $narasumber = mysqli_real_escape_string($conn,$_POST['narasumber']);
    $kuota      = $_POST['kuota'];
    $deskripsi  = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $poster = $data['poster'];

    if(isset($_FILES['poster']) && $_FILES['poster']['error']==0){

        if($poster != "" && file_exists("img/".$poster)){
            unlink("img/".$poster);
        }

        $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);

        $poster = time().".".$ext;

        move_uploaded_file(
            $_FILES['poster']['tmp_name'],
            "img/".$poster
        );
    }

    mysqli_query($conn,"UPDATE event SET

        judul='$judul',
        jenis='$jenis',
        tanggal='$tanggal',
        waktu='$waktu',
        lokasi='$lokasi',
        narasumber='$narasumber',
        kuota='$kuota',
        deskripsi='$deskripsi',
        poster='$poster'

        WHERE id='$id'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='event.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Edit Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Edit Event</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Judul Event</label>

<input
type="text"
name="judul"
class="form-control"
value="<?= htmlspecialchars($data['judul']) ?>"
required>

</div>

<div class="mb-3">

<label>Jenis Event</label>

<select name="jenis" class="form-select">

<option value="Seminar" <?=($data['jenis']=="Seminar")?"selected":"";?>>Seminar</option>

<option value="Workshop" <?=($data['jenis']=="Workshop")?"selected":"";?>>Workshop</option>

<option value="Lomba" <?=($data['jenis']=="Lomba")?"selected":"";?>>Lomba</option>

<option value="Pelatihan" <?=($data['jenis']=="Pelatihan")?"selected":"";?>>Pelatihan</option>

</select>

</div>

<div class="row">

<div class="col">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $data['tanggal'] ?>"
required>

</div>

<div class="col">

<label>Waktu</label>

<input
type="time"
name="waktu"
class="form-control"
value="<?= $data['waktu'] ?>"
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
value="<?= htmlspecialchars($data['lokasi']) ?>"
required>

</div>

<div class="mb-3">

<label>Narasumber</label>

<input
type="text"
name="narasumber"
class="form-control"
value="<?= htmlspecialchars($data['narasumber']) ?>"
required>

</div>

<div class="mb-3">

<label>Kuota</label>

<input
type="number"
name="kuota"
class="form-control"
value="<?= $data['kuota'] ?>"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"
required><?= htmlspecialchars($data['deskripsi']) ?></textarea>

</div>

<?php if($data['poster']!=""){ ?>

<div class="mb-3">

<img
src="img/<?= $data['poster']; ?>"
width="250"
class="img-thumbnail">

</div>

<?php } ?>

<div class="mb-3">

<label>Ganti Poster</label>

<input
type="file"
name="poster"
class="form-control"
accept="image/*">

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Update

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