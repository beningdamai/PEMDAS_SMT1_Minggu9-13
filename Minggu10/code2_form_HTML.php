<?php
// 1. Fungsi helper err() yang dipanggil di dalam form HTML
function err($errors, $field) {
    if (isset($errors[$field])) {
        return '<br><small style="color:red;">' . htmlspecialchars($errors[$field]) . '</small>';
    }
    return '';
}

// 2. Inisialisasi variabel & daftar pilihan
$errors = [];
$sukses = false;

$daftarGender = ['Laki-laki', 'Perempuan'];
$daftarSesi   = ['Pagi', 'Siang', 'Malam'];

$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$umur   = trim($_POST['umur'] ?? '');
$web    = trim($_POST['web'] ?? '');
$gender = $_POST['gender'] ?? '';
$sesi   = $_POST['sesi'] ?? '';
$setuju = isset($_POST['setuju']);

// 3. Logika validasi saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nama === "") {
        $errors['nama'] = "Nama wajib diisi.";
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors['nama'] = "Nama harus 3-50 karakter.";
    }

    if ($email === "") {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    }

    $opsi = ["options" => ["min_range" => 17, "max_range" => 60]];
    if (filter_var($umur, FILTER_VALIDATE_INT, $opsi) === false) {
        $errors['umur'] = "Umur harus angka 17-60.";
    }

    if ($web !== "" && !filter_var($web, FILTER_VALIDATE_URL)) {
        $errors['web'] = "URL tidak valid (contoh: https://situs.com).";
    }

    if (!in_array($gender, $daftarGender, true)) {
        $errors['gender'] = "Pilih jenis kelamin.";
    }

    if (!in_array($sesi, $daftarSesi, true)) {
        $errors['sesi'] = "Pilih sesi yang tersedia.";
    }

    if (!$setuju) {
        $errors['setuju'] = "Anda harus menyetujui ketentuan.";
    }

    $sukses = empty($errors);
}
?>

<!-- 4. Tampilan Form HTML -->
<?php if ($sukses): ?>
  <p style="color:green">Berhasil, <?= htmlspecialchars($nama) ?>!</p>
<?php endif; ?>

<form method="post" action="" novalidate>
  Nama:<br>
  <input name="nama" value="<?= htmlspecialchars($nama) ?>">
  <?= err($errors, 'nama') ?><br><br>

  Email:<br>
  <input name="email" value="<?= htmlspecialchars($email) ?>">
  <?= err($errors, 'email') ?><br><br>

  Umur:<br>
  <input name="umur" value="<?= htmlspecialchars($umur) ?>">
  <?= err($errors, 'umur') ?><br><br>

  Situs Web (Opsional):<br>
  <input name="web" value="<?= htmlspecialchars($web) ?>">
  <?= err($errors, 'web') ?><br><br>

  Jenis Kelamin:<br>
  <?php foreach ($daftarGender as $g): ?>
    <label>
      <input type="radio" name="gender" value="<?= $g ?>" <?= $gender === $g ? "checked" : "" ?>> <?= $g ?>
    </label>
  <?php endforeach; ?>
  <?= err($errors, 'gender') ?><br><br>

  Sesi:<br>
  <select name="sesi">
    <option value="">-- Pilih --</option>
    <?php foreach ($daftarSesi as $s): ?>
      <option value="<?= $s ?>" <?= $sesi === $s ? "selected" : "" ?>><?= $s ?></option>
    <?php endforeach; ?>
  </select>
  <?= err($errors, 'sesi') ?><br><br>

  <label>
    <input type="checkbox" name="setuju" <?= $setuju ? "checked" : "" ?>> Saya menyetujui ketentuan
  </label>
  <?= err($errors, 'setuju') ?><br><br>

  <button type="submit">Kirim</button>
</form>