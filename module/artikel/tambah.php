<?php
$db = new Database();
$categories = $db->getCategories();
$pesan = "";
$values = $_POST;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $categoryId = (int)($_POST["category_id"] ?? 0);
    $status = $_POST["status"] ?? "Draft";
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "" || $categoryId < 1) {
        $pesan = "Judul, kategori, dan isi wajib diisi.";
    } else {
        try {
            $db->insertArticle($judul, $categoryId, $status, $isi);
            header("Location: /Lab10Web/artikel/index"); exit;
        } catch (Throwable $e) { error_log($e->getMessage()); $pesan = "Gagal menyimpan. Pastikan kategori tersedia."; }
    }
}
$form = new Form("", "Simpan Artikel", $values);
$opts = []; foreach ($categories as $cat) $opts[$cat["id"]] = $cat["nama"];
$form->addField("judul", "Judul Artikel", "text", [], true);
$form->addField("category_id", "Kategori", "select", $opts, true);
$form->addField("status", "Status", "radio", ["Draft" => "Draft", "Publikasi" => "Publikasi"], true, "Draft");
$form->addField("isi", "Isi Artikel", "textarea", [], true);
?>
<section class="panel"><h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php if (!$categories): ?><p>Buat kategori terlebih dahulu melalui menu Kategori.</p><?php else: $form->displayForm(); endif; ?>
</section>
