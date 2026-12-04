<?php
require_once "koneksi.php";
 
$sql    = "SELECT id, nim, nama, jurusan FROM mahasiswa ORDER BY nama";
$hasil  = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<?php if ($jumlah === 0): ?>
  <p>Belum ada data.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($m['nim']) ?></td>
        <td><?= htmlspecialchars($m['nama']) ?></td>
        <td><?= htmlspecialchars($m['jurusan']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php endif; ?>
