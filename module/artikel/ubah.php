<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$row = $db->getById("articles", $id);
if (!$row) { http_response_code(404); echo '<section class="panel"><h2>Artikel tidak ditemukan</h2></section>'; return; }
$categories = $db->getCategories();
$pesan = "";
$values = $_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : $row;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $categoryId = (int)($_POST["category_id"] ?? 0);
    $status = $_POST["status"] ?? "Draft";
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "" || $categoryId < 1) $pesan = "Semua field wajib diisi.";
    else { $db->updateArticle($id, $judul, $categoryId, $status, $isi); header("Location: /Lab10Web/artikel/index"); exit; }
}
$form = new Form("", "Perbarui Artikel", $values);
$opts = []; foreach ($categories as $cat) $opts[$cat["id"]] = $cat["nama"];
$form->addField("judul", "Judul Artikel", "text", [], true);
$form->addField("category_id", "Kategori", "select", $opts, true);
$form->addField("status", "Status", "radio", ["Draft" => "Draft", "Publikasi" => "Publikasi"], true, "Draft");
$form->addField("isi", "Isi Artikel", "textarea", [], true);
?>
<section class="panel"><h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php $form->displayForm(); ?></section>
