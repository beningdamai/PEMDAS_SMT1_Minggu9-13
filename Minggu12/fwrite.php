<?php
fwrite(resource $handle, string $teks)
 
$f = fopen("catatan.txt", "w");
$n = fwrite($f, "Halo PHP" . PHP_EOL);
fclose($f);
 
echo $n;   // jumlah byte yang tertulis
