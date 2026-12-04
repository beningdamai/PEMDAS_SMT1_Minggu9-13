<?php
$nama = $_POST['nama'];
$gender = $_POST['gender'] ?? "tidak dipilih";
$prodi = $_POST['prodi'] ?? "tidak dipilih";
$hobi = $_POST['hobi'] ?? [];
$setuju = isset($_POST['setuju']) ? 'Ya' : 'Tidak';

echo "Hobi: ";
if (count($hobi) > 0) {
    echo implode(", ", $hobi);
} else {
    echo "-";
}

foreach ($hobi as $h) {
    echo "<br>Hobi: " . $h;
}