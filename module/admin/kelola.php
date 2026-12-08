<?php
$db = new Database();
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["user_id"] ?? 0);
    $role = $_POST["role"] ?? "user";
    if ($id === (int)Auth::user()["id"] && $role !== "admin") {
        $pesan = "Role akun yang sedang digunakan tidak diubah agar akses admin tidak terputus.";
    } elseif ($db->updateUserRole($id, $role)) {
        $pesan = "Role pengguna berhasil diperbarui.";
    } else {
        $pesan = "Role pengguna gagal diperbarui.";
    }
}
$users = $db->getUsers();
?>
<section class="panel">
    <h2>Pengelolaan Pengguna</h2>
    <p>Halaman ini hanya dapat dibuka oleh akun dengan role admin.</p>
    <?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <div class="table-wrap"><table>
        <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Ubah Role</th></tr></thead>
        <tbody>
        <?php foreach ($users as $row): ?>
            <tr>
                <td><?= (int)$row["id"] ?></td>
                <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8") ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="user_id" value="<?= (int)$row["id"] ?>">
                        <select name="role">
                            <option value="user" <?= $row["role"] === "user" ? "selected" : "" ?>>user</option>
                            <option value="admin" <?= $row["role"] === "admin" ? "selected" : "" ?>>admin</option>
                        </select>
                        <button class="btn btn-small" type="submit">Simpan</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
