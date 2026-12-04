<?php
// Inisialisasi variabel awal & daftar pilihan yang diizinkan
$errors = [];
$sukses = false;

$daftarGender = ['L', 'P'];
$daftarSesi   = ['pagi', 'siang', 'malam'];

// Ambil input dari POST
$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$umur   = trim($_POST['umur'] ?? '');
$web    = trim($_POST['web'] ?? '');
$gender = $_POST['gender'] ?? '';
$sesi   = $_POST['sesi'] ?? '';
$setuju = isset($_POST['setuju']);

// Jalankan validasi hanya saat form dikirim (POST)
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Validasi PHP</title>
</head>
<body>

    <h3>Form Pendaftaran</h3>

    <?php if ($sukses): ?>
        <p style="color: green;"><strong>Pendaftaran berhasil! Semua data valid.</strong></p>
    <?php elseif (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        Nama: <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>
        Email: <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>
        Umur: <input type="text" name="umur" value="<?= htmlspecialchars($umur) ?>"><br><br>
        Situs Web (Opsional): <input type="text" name="web" value="<?= htmlspecialchars($web) ?>"><br><br>
        
        Jenis Kelamin:
        <input type="radio" name="gender" value="L" <?= $gender === 'L' ? 'checked' : '' ?>> Laki-laki
        <input type="radio" name="gender" value="P" <?= $gender === 'P' ? 'checked' : '' ?>> Perempuan
        <br><br>

        Sesi:
        <select name="sesi">
            <option value="">-- Pilih Sesi --</option>
            <option value="pagi" <?= $sesi === 'pagi' ? 'selected' : '' ?>>Pagi</option>
            <option value="siang" <?= $sesi === 'siang' ? 'selected' : '' ?>>Siang</option>
            <option value="malam" <?= $sesi === 'malam' ? 'selected' : '' ?>>Malam</option>
        </select>
        <br><br>

        <input type="checkbox" name="setuju" <?= $setuju ? 'checked' : '' ?>> Saya menyetujui ketentuan
        <br><br>

        <button type="submit">Kirim</button>
    </form>

</body>
</html>