<?php
$f = fopen("catatan.txt", "r");
 
while (($baris = fgets($f)) !== false) {
    echo htmlspecialchars(trim($baris)), "<br>";
}
 
fclose($f);
