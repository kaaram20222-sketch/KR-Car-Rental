<?php
/**
 * الموديل الأساسي: يوفّر عمليات CRUD لأي جدول.
 * لإضافة جدول جديد: أنشئي كلاس يرث Model وحدّدي $table و $fillable فقط.
 */
abstract class Model
{
    protected static string $table;
    protected static array $fillable = [];

    public static function all(string $orderBy = 'id DESC'): array
    {
        return Database::fetchAll('SELECT * FROM ' . static::$table . ' ORDER BY ' . $orderBy);
    }

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM ' . static::$table . ' WHERE id = ?', [$id]);
    }

    public static function where(string $column, $value): array
    {
        self::assertColumn($column);
        return Database::fetchAll('SELECT * FROM ' . static::$table . " WHERE $column = ?", [$value]);
    }

    public static function create(array $data): int
    {
        $data = self::onlyFillable($data);
        $cols = array_keys($data);
        $sql = 'INSERT INTO ' . static::$table . ' (' . implode(',', $cols) . ') VALUES (' .
               implode(',', array_fill(0, count($cols), '?')) . ')';
        Database::query($sql, array_values($data));
        return (int) Database::connect()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $data = self::onlyFillable($data);
        if (!$data) return;
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        Database::query('UPDATE ' . static::$table . " SET $set WHERE id = ?", $params);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM ' . static::$table . ' WHERE id = ?', [$id]);
    }

    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM ' . static::$table);
    }

    /** يحتفظ فقط بالحقول المسموح بها، ويحوّل النصوص الفارغة إلى NULL */
    protected static function onlyFillable(array $data): array
    {
        $out = [];
        foreach (static::$fillable as $f) {
            if (array_key_exists($f, $data)) {
                $v = is_string($data[$f]) ? trim($data[$f]) : $data[$f];
                $out[$f] = ($v === '') ? null : $v;
            }
        }
        return $out;
    }

    private static function assertColumn(string $c): void
    {
        if (!preg_match('/^[a-z_]+$/', $c)) throw new InvalidArgumentException('Invalid column');
    }
}
