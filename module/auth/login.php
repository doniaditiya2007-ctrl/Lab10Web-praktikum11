<?php
$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int)$user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /Lab10Web/dashboard/index");
            exit;
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login. Periksa konfigurasi database.";
    }
}
?>
<section class="panel auth-panel">
    <h2>Login</h2>
    <p class="muted">Masuk menggunakan email dan password yang telah didaftarkan.</p>
    <?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post" class="form-stack">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="/Lab10Web/auth/register">Registrasi</a></p>
</section>
