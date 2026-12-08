<?php
$db = new Database(); $id = (int)($_GET["id"] ?? 0); $row = $db->getById("categories", $id);
if (!$row) { http_response_code(404); echo '<section class="panel"><h2>Kategori tidak ditemukan</h2></section>'; return; }
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $pesan = "Nama kategori wajib diisi.";
    else { $db->updateCategory($id, $nama); header("Location: /Lab10Web/kategori/index"); exit; }
}
$form = new Form("", "Perbarui Kategori", $_POST ?: $row); $form->addField("nama", "Nama Kategori", "text", [], true);
?>
<section class="panel"><h2>Ubah Kategori</h2><?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?><?php $form->displayForm(); ?></section>
