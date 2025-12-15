<?php
include '../config.php';
$id = isset($_GET['id'])? (int)$_GET['id'] : 0;
if($id){
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id={$id}"));
    if($r && $r['gambar'] && file_exists('../upload/produk/'.$r['gambar'])) unlink('../upload/produk/'.$r['gambar']);
    mysqli_query($koneksi, "DELETE FROM produk WHERE id={$id}");
}
header('Location: dashboard.php'); exit;
?>