<?php include 'config.php';
$id = isset($_GET['id'])? (int)$_GET['id'] : 0;
$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id={$id}"));
if(!$p){ header('Location: products.php'); exit; }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($p['nama_produk']); ?> - Kotamabito Raya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <div class="row">
    <div class="col-md-5">
      <img src="<?php echo 'upload/produk/'.($p['gambar']?:'no-image.png'); ?>" class="img-fluid" alt="">
    </div>
    <div class="col-md-7">
      <h2><?php echo htmlspecialchars($p['nama_produk']); ?></h2>
      <h4>Rp <?php echo number_format($p['harga']); ?></h4>
      <p><?php echo nl2br(htmlspecialchars($p['deskripsi'])); ?></p>
      <a href="products.php" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>
<footer class="py-4 text-center bg-dark text-white">&copy; <?php echo date('Y'); ?> Kotamabito Raya</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
