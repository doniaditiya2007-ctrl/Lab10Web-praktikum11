<?php
$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
    try { (new Database())->deleteArticle($id); } catch (Throwable $e) { error_log($e->getMessage()); }
}
header("Location: /Lab10Web/artikel/index"); exit;
