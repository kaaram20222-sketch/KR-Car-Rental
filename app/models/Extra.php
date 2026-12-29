<?php
class Extra extends Model
{
    protected static string $table = 'extras';
    protected static array $fillable = ['name', 'price', 'price_type', 'is_active'];

    public static function active(): array
    {
        return Database::fetchAll('SELECT * FROM extras WHERE is_active = 1 ORDER BY name');
    }

    public static function isUsed(int $id): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM rental_extras WHERE extra_id = ?', [$id]);
    }
}
