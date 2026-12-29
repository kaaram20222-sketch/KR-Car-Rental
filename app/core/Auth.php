<?php
/**
 * تسجيل الدخول والصلاحيات.
 * الصلاحيات مخزّنة في جدول role_permissions، فإضافة دور جديد لا تحتاج تعديل الكود.
 */
class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $user = Database::fetch(
            'SELECT u.*, r.name AS role_name, r.label AS role_label
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.username = ? AND u.is_active = 1', [$username]);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        $perms = Database::fetchAll('SELECT permission FROM role_permissions WHERE role_id = ?', [$user['role_id']]);
        unset($user['password_hash']);
        $user['permissions'] = array_column($perms, 'permission');
        $_SESSION['user'] = $user;
        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function can(string $permission): bool
    {
        return in_array($permission, self::user()['permissions'] ?? [], true);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
