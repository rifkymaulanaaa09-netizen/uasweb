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

if($data){

    if($data['poster'] != ""){

        $file = "img/".$data['poster'];

        if(file_exists($file)){
            unlink($file);
        }

    }

    mysqli_query($conn,"DELETE FROM event WHERE id='$id'");

}

echo "<script>
alert('Data berhasil dihapus');
window.location='event.php';
</script>";
?>