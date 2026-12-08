<?php
/**
 * Class Database untuk koneksi MySQLi, CRUD artikel/kategori,
 * serta pencarian dan pendaftaran pengguna.
 */
class Database
{
    protected mysqli $conn;

    public function __construct()
    {
        $config = require __DIR__ . "/../config.php";
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );
        $this->conn->set_charset("utf8mb4");
    }

    public function getAll(string $table): array
    {
        $allowed = ["articles", "categories"];
        if (!in_array($table, $allowed, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        $result = $this->conn->query("SELECT * FROM `$table` ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(string $table, int $id): ?array
    {
        $allowed = ["articles", "categories"];
        if (!in_array($table, $allowed, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArticle(string $title, int $categoryId, string $status, string $content): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO articles (judul, category_id, status, isi) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $title, $categoryId, $status, $content);
        return $stmt->execute();
    }

    public function updateArticle(int $id, string $title, int $categoryId, string $status, string $content): bool
    {
        $stmt = $this->conn->prepare("UPDATE articles SET judul=?, category_id=?, status=?, isi=? WHERE id=?");
        $stmt->bind_param("sissi", $title, $categoryId, $status, $content, $id);
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM articles WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function insertCategory(string $name): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO categories (nama) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }

    public function updateCategory(int $id, string $name): bool
    {
        $stmt = $this->conn->prepare("UPDATE categories SET nama=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public function deleteCategory(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getCategories(): array
    {
        return $this->getAll("categories");
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getUsers(): array
    {
        $result = $this->conn->query("SELECT id, nama, email, role, created_at FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateUserRole(int $id, string $role): bool
    {
        if (!in_array($role, ["user", "admin"], true)) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $id);
        return $stmt->execute();
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
