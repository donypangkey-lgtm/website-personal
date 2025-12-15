<?php
include 'koneksi_local.php';
$res = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY created_at DESC");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container my-3">
<table class="table table-bordered">
<tr><th>Nama</th><th>Deskripsi</th><th>Gambar</th></tr>
<?php while($r = mysqli_fetch_assoc($res)): ?>
<tr>
<td><?php echo htmlspecialchars($r['nama_produk']); ?></td>
<td><?php echo htmlspecialchars($r['deskripsi']); ?></td>
<td><img src="../upload/produk/<?php echo $r['gambar']; ?>" width="120"></td>
</tr>
<?php endwhile; ?>
</table>
</div>
