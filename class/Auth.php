<?php
/**
 * Pemeriksaan autentikasi dan otorisasi.
 * Session harus sudah dimulai oleh index.php.
 */
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION["user"]) && is_array($_SESSION["user"]);
    }

    public static function user(): ?array
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header("Location: /Lab10Web/auth/login");
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
