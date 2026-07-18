<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Statistik
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM event"));
$seminar = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM event WHERE jenis='Seminar'"));
$workshop = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM event WHERE jenis='Workshop'"));
$lomba = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM event WHERE jenis='Lomba'"));
$pelatihan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM event WHERE jenis='Pelatihan'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard | Smart Event Campus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:#eef2f7;
}

/* Sidebar */

.sidebar{

    position:fixed;
    left:0;
    top:0;

    width:250px;
    height:100vh;

    background:linear-gradient(180deg,#0f172a,#1d4ed8);

    color:white;

    padding-top:25px;

    box-shadow:5px 0 20px rgba(0,0,0,.15);

}

.sidebar h3{

    text-align:center;
    font-weight:bold;
    margin-bottom:35px;

}

.sidebar a{

    display:block;

    color:white;

    text-decoration:none;

    padding:15px 30px;

    transition:.3s;

    border-left:4px solid transparent;

}

.sidebar a:hover{

    background:rgba(255,255,255,.1);

    border-left:4px solid white;

    padding-left:38px;

}

.main{

    margin-left:250px;

    padding:30px;

}

/* Header */

.header{

    background:white;

    border-radius:18px;

    padding:18px 25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

    margin-bottom:30px;

}

/* Card Statistik */

.stat{

    border:none;

    border-radius:18px;

    padding:18px 20px;

    color:white;

    display:flex;

    justify-content:space-between;

    align-items:center;

    height:130px;

    transition:.3s;

    box-shadow:0 12px 25px rgba(0,0,0,.12);

}

.stat:hover{

    transform:translateY(-5px);

}

.stat h2{

    margin:0;

    font-size:32px;

    font-weight:bold;

}

.stat p{

    margin:0;

    font-size:15px;

}

.icon{

    font-size:42px;

    opacity:.30;

}

/* Warna */

.blue{
background:linear-gradient(135deg,#2563eb,#60a5fa);
}

.green{
background:linear-gradient(135deg,#10b981,#34d399);
}

.orange{
background:linear-gradient(135deg,#f59e0b,#fbbf24);
}

.red{
background:linear-gradient(135deg,#ef4444,#f87171);
}

.purple{
background:linear-gradient(135deg,#7c3aed,#a855f7);
}

/* Menu */

.menu{

    margin-top:35px;

    background:white;

    border-radius:18px;

    padding:25px;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.menu .btn{

    border-radius:12px;

    padding:15px;

}

</style>

</head>

<body>

<div class="sidebar">

<h3>

<i class="bi bi-mortarboard-fill"></i>

<br>

Smart Event

</h3>

<a href="dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="event.php">

<i class="bi bi-calendar-event"></i>

Data Event

</a>

<a href="tambah.php">

<i class="bi bi-plus-circle"></i>

Tambah Event

</a>

<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

<div class="main">

<div class="header">

<div>

<h3>Dashboard</h3>

<p class="text-muted">

Selamat datang,

<b><?= htmlspecialchars($_SESSION['username']); ?></b>

</p>

</div>

<div>

<img

src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username']); ?>&background=2563eb&color=fff"

class="rounded-circle"

width="60">

</div>

</div>

<div class="row g-3">

<div class="col-lg-3 col-md-6">

<div class="stat blue">

<div>

<p>Total Event</p>

<h2><?= $total['total']; ?></h2>

</div>

<div class="icon">

<i class="bi bi-calendar-event-fill"></i>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat green">

<div>

<p>Seminar</p>

<h2><?= $seminar['total']; ?></h2>

</div>

<div class="icon">

<i class="bi bi-mic-fill"></i>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat orange">

<div>

<p>Workshop</p>

<h2><?= $workshop['total']; ?></h2>

</div>

<div class="icon">

<i class="bi bi-laptop-fill"></i>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat red">

<div>

<p>Lomba</p>

<h2><?= $lomba['total']; ?></h2>

</div>

<div class="icon">

<i class="bi bi-trophy-fill"></i>

</div>

</div>

</div>

</div>

<div class="row mt-3">

<div class="col-lg-3 col-md-6">

<div class="stat purple">

<div>

<p>Pelatihan</p>

<h2><?= $pelatihan['total']; ?></h2>

</div>

<div class="icon">

<i class="bi bi-people-fill"></i>

</div>

</div>

</div>

</div>

<div class="menu">

<h4 class="mb-4">

<i class="bi bi-lightning-charge-fill text-warning"></i>

Menu Utama

</h4>

<div class="row">

<div class="col-md-4">

<a href="event.php"

class="btn btn-primary w-100">

<i class="bi bi-table"></i>

Kelola Data Event

</a>

</div>

<div class="col-md-4">

<a href="tambah.php"

class="btn btn-success w-100">

<i class="bi bi-plus-circle"></i>

Tambah Event

</a>

</div>

<div class="col-md-4">

<a href="logout.php"

class="btn btn-danger w-100">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>

</div>

</div>

</body>
</html>