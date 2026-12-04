<?php
fread(resource $handle, int $panjang)
 
$file = "catatan.txt";
$f = fopen($file, "r");
$isi = fread($f, filesize($file));
fclose($f);
 
echo htmlspecialchars($isi);

if (filesize($file) > 0) {
    $isi = fread($f, filesize($file));
}
