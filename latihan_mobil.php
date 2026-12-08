<?php
require_once __DIR__ . "/class/Mobil.php";
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!doctype html><html lang="id"><meta charset="utf-8"><title>Latihan Class Mobil</title>
<body>
<h2>Mobil pertama</h2><p><?= $mobilA->tampilkanInfo() ?></p>
<?php $mobilA->gantiWarna("Merah"); ?>
<h2>Mobil pertama setelah ganti warna</h2><p><?= $mobilA->tampilkanInfo() ?></p>
<h2>Mobil kedua (tidak berubah)</h2><p><?= $mobilB->tampilkanInfo() ?></p>
</body></html>
