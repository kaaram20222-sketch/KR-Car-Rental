<?php
class Customer extends Model
{
    protected static string $table = 'customers';
    protected static array $fillable = [
        'full_name', 'phone', 'national_id', 'license_number', 'license_image',
        'email', 'address', 'is_blacklisted', 'blacklist_reason',
    ];

    public static function search(array $f): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM rentals r WHERE r.customer_id = c.id) AS rentals_count
                FROM customers c WHERE 1=1';
        $params = [];
        if (!empty($f['q'])) {
            $sql .= ' AND (c.full_name LIKE ? OR c.phone LIKE ? OR c.national_id LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        if (isset($f['blacklisted']) && $f['blacklisted'] !== '') {
            $sql .= ' AND c.is_blacklisted = ?'; $params[] = (int) $f['blacklisted'];
        }
        return Database::fetchAll($sql . ' ORDER BY c.id DESC', $params);
    }

    public static function findByNationalId(string $nid): ?array
    {
        return Database::fetch('SELECT * FROM customers WHERE national_id = ?', [$nid]);
    }

    public static function nationalIdTaken(string $nid, int $exceptId = 0): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM customers WHERE national_id = ? AND id <> ?', [$nid, $exceptId]);
    }

    public static function hasRentals(int $id): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM rentals WHERE customer_id = ?', [$id]);
    }
}
