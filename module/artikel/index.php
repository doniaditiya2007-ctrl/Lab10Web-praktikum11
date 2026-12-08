<?php
$db = new Database();
$rows = $db->getAll("articles");
?>
<section class="panel">
<h2>Daftar Artikel</h2>
<p><a class="btn" href="/Lab10Web/artikel/tambah">+ Tambah Artikel</a></p>
<?php if (!$rows): ?><p>Belum ada artikel. Silakan tambahkan data.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Judul</th><th>Kategori ID</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr>
<td><?= (int)$row["id"] ?></td><td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= (int)$row["category_id"] ?></td><td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
<td><a href="/Lab10Web/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
<a href="/Lab10Web/artikel/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Hapus artikel ini?')">Hapus</a></td>
</tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</section>
