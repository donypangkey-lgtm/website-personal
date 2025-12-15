<?php include 'config.php'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Produk - Kotamabito Raya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Kotamabito Raya</a>
  </div>
</nav>

<div class="container my-5">
  <h3>Daftar Produk</h3>
  <div class="row">
    <?php
    $res = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
    while($p = mysqli_fetch_assoc($res)):
    ?>
    <div class="col-md-3">
      <div class="card mb-3 shadow-sm">
        <img src="<?php echo 'upload/produk/'.($p['gambar']?:'no-image.png'); ?>" class="card-img-top" style="height:180px;object-fit:cover;">
        <div class="card-body">
          <h6><?php echo htmlspecialchars($p['nama_produk']); ?></h6>
          <p class="small mb-1">Rp <?php echo number_format($p['harga']); ?></p>
          <a href="detail.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<footer class="py-4 text-center bg-dark text-white">
  &copy; <?php echo date('Y'); ?> Kotamabito Raya
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
