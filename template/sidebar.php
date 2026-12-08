<aside class="sidebar">
    <h3>Menu</h3>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <?php if (Auth::check()): ?>
        <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
        <a href="/Lab10Web/kategori/index">Daftar Kategori</a>
        <a href="/Lab10Web/kategori/tambah">Tambah Kategori</a>
        <hr>
        <a href="/Lab10Web/dashboard/index">Dashboard</a>
        <a href="/Lab10Web/profile/index">Profil Saya</a>
        <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
            <a href="/Lab10Web/admin/kelola">Kelola Pengguna</a>
        <?php endif; ?>
        <a href="/Lab10Web/auth/logout">Logout</a>
    <?php else: ?>
        <hr>
        <a href="/Lab10Web/auth/login">Login</a>
        <a href="/Lab10Web/auth/register">Registrasi</a>
    <?php endif; ?>
    <hr>
    <a href="/Lab10Web/latihan_mobil.php">Latihan Class Mobil</a>
    <a href="/Lab10Web/latihan_mahasiswa.php">Latihan Mahasiswa</a>
    <a href="/Lab10Web/form_input.php">Demo Form Dinamis</a>
</aside>
