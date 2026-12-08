<?php $user = Auth::user(); ?>
<section class="panel">
    <h2>Profil Pengguna</h2>
    <p>Informasi berikut diambil dari session pengguna yang sedang login.</p>
    <div class="info-grid">
        <div class="info-item"><span>Nama</span><strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong></div>
        <div class="info-item"><span>Email</span><strong><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></strong></div>
        <div class="info-item"><span>Role</span><strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></div>
        <div class="info-item"><span>ID Pengguna</span><strong><?= (int)$user["id"] ?></strong></div>
    </div>
</section>
