<?php
class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['name', 'username', 'password_hash', 'role_id', 'branch_id', 'is_active'];

    public static function allWithRole(): array
    {
        return Database::fetchAll(
            'SELECT u.*, r.label AS role_label, b.name AS branch_name
             FROM users u JOIN roles r ON r.id = u.role_id
             LEFT JOIN branches b ON b.id = u.branch_id ORDER BY u.id');
    }

    public static function roles(): array
    {
        return Database::fetchAll('SELECT * FROM roles ORDER BY id');
    }

    public static function usernameTaken(string $username, int $exceptId = 0): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM users WHERE username = ? AND id <> ?', [$username, $exceptId]);
    }
}
