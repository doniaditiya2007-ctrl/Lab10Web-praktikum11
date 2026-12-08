<?php
require_once __DIR__ . "/class/Form.php";
$form = new Form("form_proses.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("password", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], true);
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Cikarang");
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Form Dinamis</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container"><h1>Contoh Class Form Dinamis</h1><?php $form->displayForm(); ?></div></body></html>
