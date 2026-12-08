<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: form_input.php"); exit; }
$hobi = $_POST["hobi"] ?? [];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Hasil Form</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="container">
<h1>Hasil Pengiriman Form</h1>
<p>Nama: <?= e($_POST["nama"] ?? "") ?></p>
<p>Email: <?= e($_POST["email"] ?? "") ?></p>
<p>Tanggal lahir: <?= e($_POST["tanggal_lahir"] ?? "") ?></p>
<p>Jenis kelamin: <?= e($_POST["jenis_kelamin"] ?? "") ?></p>
<p>Agama: <?= e($_POST["agama"] ?? "") ?></p>
<p>Hobi: <?= e(implode(", ", is_array($hobi) ? $hobi : [])) ?></p>
<p>Alamat: <?= nl2br(e($_POST["alamat"] ?? "")) ?></p>
<a class="btn" href="form_input.php">Kembali</a></div></body></html>
