<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $pesan = "Nama kategori wajib diisi.";
    else { try { (new Database())->insertCategory($nama); header("Location: /Lab10Web/kategori/index"); exit; } catch (Throwable $e) { error_log($e->getMessage()); $pesan = "Gagal menyimpan kategori."; } }
}
$form = new Form("", "Simpan Kategori", $_POST);
$form->addField("nama", "Nama Kategori", "text", [], true);
?>
<section class="panel"><h2>Tambah Kategori</h2><?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?><?php $form->displayForm(); ?></section>
