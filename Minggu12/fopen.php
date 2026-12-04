<?php
fopen(string $jalur, string $mode)
 
$f = fopen(__DIR__ . "/catatan.txt", "r");
if ($f === false) {
    exit("File tidak dapat dibuka.");
}
 
// ... proses file ...
 
fclose($f);
?>