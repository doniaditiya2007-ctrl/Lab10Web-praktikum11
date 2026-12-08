<?php $rows = (new Database())->getAll("categories"); ?>
<section class="panel"><h2>Daftar Kategori</h2><p><a class="btn" href="/Lab10Web/kategori/tambah">+ Tambah Kategori</a></p>
<?php if (!$rows): ?><p>Belum ada kategori.</p><?php else: ?><div class="table-wrap"><table><tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= (int)$r["id"] ?></td><td><?= htmlspecialchars($r["nama"], ENT_QUOTES, "UTF-8") ?></td>
<td><a href="/Lab10Web/kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a> | <a href="/Lab10Web/kategori/hapus?id=<?= (int)$r["id"] ?>" onclick="return confirm('Hapus kategori?')">Hapus</a></td></tr><?php endforeach; ?>
</table></div><?php endif; ?></section>
