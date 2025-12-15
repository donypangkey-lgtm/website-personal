<?php
include '../config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar = '';
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fname = time().'-'.rand(1000,9999).'.'.$ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../upload/produk/'.$fname);
        $gambar = $fname;
    }
    mysqli_query($koneksi, "INSERT INTO produk (nama_produk, deskripsi, harga, gambar) VALUES ('{$nama}','{$deskripsi}',{$harga},'{$gambar}')");
    header('Location: dashboard.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container my-4">
  <h3>Tambah Produk</h3>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-2"><label>Nama</label><input name="nama" class="form-control" required></div>
    <div class="mb-2"><label>Harga</label><input name="harga" type="number" class="form-control" required></div>
    <div class="mb-2"><label>Deskripsi</label><textarea name="deskripsi" class="form-control"></textarea></div>
    <div class="mb-2"><label>Gambar</label><input name="gambar" type="file" class="form-control"></div>
    <button class="btn btn-success">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body></html>
