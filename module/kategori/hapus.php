<?php
$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
    try { (new Database())->deleteCategory($id); } catch (Throwable $e) { error_log($e->getMessage()); }
}
header("Location: /Lab10Web/kategori/index"); exit;
