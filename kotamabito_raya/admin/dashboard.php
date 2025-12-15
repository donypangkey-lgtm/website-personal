<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Admin - Kotamabito Raya</span>
    <div><a href="logout.php" class="btn btn-danger btn-sm">Logout</a></div>
  </div>
</nav>
<div class="container my-4">
  <h3>Daftar Produk</h3>
  <a href="add_product.php" class="btn btn-success mb-3">+ Tambah Produk</a>
  <table class="table table-bordered">
    <thead><tr><th>No</th><th>Gambar</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php
    $no=1;
    $res = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY created_at DESC");
    while($r = mysqli_fetch_assoc($res)):
    ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><img src="<?php echo '../upload/produk/'.($r['gambar']?:'no-image.png'); ?>" width="120"></td>
      <td><?php echo htmlspecialchars($r['nama_produk']); ?></td>
      <td>Rp <?php echo number_format($r['harga']); ?></td>
      <td>
        <a href="edit_product.php?id=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete_product.php?id=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
