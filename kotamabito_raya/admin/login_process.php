<?php
session_start();
include '../config.php';
$user = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass = mysqli_real_escape_string($koneksi, $_POST['password']);
$q = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='{$user}' AND password='{$pass}' LIMIT 1");
if(mysqli_num_rows($q)==1){
    $a = mysqli_fetch_assoc($q);
    $_SESSION['admin_logged']=true;
    $_SESSION['admin_name']=$a['username'];
    header('Location: dashboard.php'); exit;
} else {
    echo '<script>alert("Login gagal"); window.location="login.php";</script>';
}
?>