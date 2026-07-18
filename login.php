<?php
session_start();
include "koneksi.php";

if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

$error="";

if(isset($_POST['login'])){

    $username=mysqli_real_escape_string($conn,$_POST['username']);
    $password=$_POST['password'];

    $query=mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

    if(mysqli_num_rows($query)==1){

        $data=mysqli_fetch_assoc($query);

       if($password == $data['password']){

    $_SESSION['login']=true;
    $_SESSION['id']=$data['id'];
    $_SESSION['username']=$data['username'];

    header("Location: dashboard.php");
    exit;

}
else{

    $error="Password salah!";

}
    }else{

        $error="Username tidak ditemukan!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:linear-gradient(135deg,#0f172a,#2563eb,#38bdf8);

overflow:hidden;

}

body::before{

content:"";

position:absolute;

width:350px;

height:350px;

background:rgba(255,255,255,.08);

border-radius:50%;

top:-100px;

left:-100px;

}

body::after{

content:"";

position:absolute;

width:300px;

height:300px;

background:rgba(255,255,255,.08);

border-radius:50%;

bottom:-100px;

right:-100px;

}

.login-card{

width:420px;

padding:40px;

border-radius:25px;

background:rgba(255,255,255,.15);

backdrop-filter:blur(20px);

box-shadow:0 20px 40px rgba(0,0,0,.25);

border:1px solid rgba(255,255,255,.2);

color:white;

position:relative;

z-index:1;

}

.logo{

width:90px;

height:90px;

background:white;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

margin:auto;

margin-bottom:20px;

box-shadow:0 10px 25px rgba(0,0,0,.2);

}

.logo i{

font-size:45px;

color:#2563eb;

}

h2{

font-weight:700;

text-align:center;

margin-bottom:5px;

}

.subtitle{

text-align:center;

opacity:.9;

margin-bottom:30px;

}

.form-control{

height:50px;

border-radius:12px;

border:none;

padding-left:45px;

}

.input-group{

position:relative;

margin-bottom:20px;

}

.input-group i{

position:absolute;

left:15px;

top:15px;

color:#2563eb;

z-index:10;

}

.password-btn{

position:absolute;

right:15px;

top:13px;

cursor:pointer;

color:#2563eb;

z-index:10;

}

.btn-login{

width:100%;

height:50px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-weight:bold;

transition:.3s;

}

.btn-login:hover{

background:#dbeafe;

transform:translateY(-3px);

}

.alert{

border-radius:12px;

}

.footer{

margin-top:20px;

text-align:center;

font-size:13px;

opacity:.8;

}

</style>

</head>

<body>

<div class="login-card">

<div class="logo">

<i class="bi bi-mortarboard-fill"></i>

</div>

<h2>Smart Event Campus</h2>

<p class="subtitle">



</p>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="input-group">

<i class="bi bi-person-fill"></i>

<input

type="text"

name="username"

class="form-control"

placeholder="Username"

required>

</div>

<div class="input-group">

<i class="bi bi-lock-fill"></i>

<input

type="password"

id="password"

name="password"

class="form-control"

placeholder="Password"

required>

<span class="password-btn" onclick="showPassword()">

<i class="bi bi-eye-fill" id="eye"></i>

</span>

</div>

<button

type="submit"

name="login"

class="btn btn-login">

<i class="bi bi-box-arrow-in-right"></i>

LOGIN

</button>

</form>


</div>

<script>

function showPassword(){

let x=document.getElementById("password");

let eye=document.getElementById("eye");

if(x.type==="password"){

x.type="text";

eye.className="bi bi-eye-slash-fill";

}else{

x.type="password";

eye.className="bi bi-eye-fill";

}

}

</script>

</body>
</html>