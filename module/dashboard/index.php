<?php $user = Auth::user(); ?>
<section class="panel">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
    <p>Anda berhasil login ke dalam aplikasi Lab10Web.</p>
    <div class="info-grid">
        <div class="info-item"><span>Nama</span><strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong></div>
        <div class="info-item"><span>Email</span><strong><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></strong></div>
        <div class="info-item"><span>Role</span><strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></div>
    </div>
    <p><a class="btn" href="/Lab10Web/profile/index">Lihat Profil</a></p>
</section>
