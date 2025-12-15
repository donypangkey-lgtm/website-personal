<?php include 'config.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kotamabito Raya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#"> Kotamabito Raya</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="products.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

</header>
<p></p>
<p></p>
<p></p>
<p></p>


<p>

</p>

<style>
.center2 {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.fadein {
    opacity: 0;
    font-size: 20px;
    animation: fadeIn 5s ease-in forwards;
    color: #5159e6ff;;
    font-style: oblique;
}

@keyframes fadeIn {
    to { opacity: 1; }
}
</style>
<div class="center2">
<p class="fadein">Produk Regulator dan Selang Berkualitas Terbaik</p>
</div>


<main class="container my-5">
  <h3>Produk Terbaru</h3>
  <div class="row">
    <?php
    $res = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY created_at DESC LIMIT 3");
    while($p = mysqli_fetch_assoc($res)):
    ?>
    <div class="col-md-4">
      <div class="card mb-3 shadow-sm">
        <img src="<?php echo 'upload/produk/'.($p['gambar']?:'no-image.png'); ?>" class="card-img-top" style="height: 200px;object-fit:cover;">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($p['nama_produk']); ?></h5>
          <p class="card-text">Rp <?php echo number_format($p['harga']); ?></p>
          <a href="detail.php?id=<?php echo $p['id']; ?>" class="btn btn-primary">Detail</a>
        
          <style>
@keyframes zoomIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.card-img-top {
    background: #ffffff;
    border-radius: 22px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    transition: 0.100s ease-in-out;

    animation: zoomIn 0.80s ease forwards;
}

.comcard:hover {
    transform: scale(1.05);
    box-shadow: 0 18px 40px rgba(0,0,0,0.25);
}



</style>
        
        
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</main>

<footer class="py-4 text-center bg-dark text-white">
  &copy; <?php echo date('Y'); ?> Kotamabito Raya
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
