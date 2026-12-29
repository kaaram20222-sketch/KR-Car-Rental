<?php
class Rental extends Model
{
    protected static string $table = 'rentals';
    protected static array $fillable = [
        'contract_no', 'customer_id', 'car_id', 'user_id', 'branch_id', 'start_date', 'end_date',
        'actual_return_date', 'start_mileage', 'end_mileage', 'fuel_out', 'fuel_in', 'condition_out',
        'condition_in', 'base_amount', 'extras_amount', 'late_fee', 'damage_fee', 'discount',
        'total_amount', 'deposit', 'deposit_status', 'status', 'source', 'notes',
    ];

    private const SELECT = 'SELECT r.*, c.full_name, c.phone, c.national_id, c.license_number, c.is_blacklisted,
            car.brand, car.model, car.year, car.plate_number, car.color, car.daily_price, car.image,
            u.name AS user_name, b.name AS branch_name,
            (SELECT COALESCE(SUM(amount),0) FROM payments p WHERE p.rental_id = r.id AND p.type = \'payment\') AS paid
            FROM rentals r
            JOIN customers c ON c.id = r.customer_id
            JOIN cars car ON car.id = r.car_id
            LEFT JOIN users u ON u.id = r.user_id
            LEFT JOIN branches b ON b.id = r.branch_id';

    public static function search(array $f): array
    {
        $sql = self::SELECT . ' WHERE 1=1';
        $params = [];
        if (!empty($f['q'])) {
            $sql .= ' AND (r.contract_no LIKE ? OR c.full_name LIKE ? OR car.plate_number LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        if (!empty($f['status']))      { $sql .= ' AND r.status = ?';      $params[] = $f['status']; }
        if (!empty($f['customer_id'])) { $sql .= ' AND r.customer_id = ?'; $params[] = $f['customer_id']; }
        if (!empty($f['car_id']))      { $sql .= ' AND r.car_id = ?';      $params[] = $f['car_id']; }
        if (!empty($f['overdue']))     { $sql .= " AND r.status = 'active' AND r.end_date < CURDATE()"; }
        return Database::fetchAll($sql . ' ORDER BY r.id DESC LIMIT 500', $params);
    }

    public static function findFull(int $id): ?array
    {
        return Database::fetch(self::SELECT . ' WHERE r.id = ?', [$id]);
    }

    public static function extras(int $rentalId): array
    {
        return Database::fetchAll('SELECT * FROM rental_extras WHERE rental_id = ?', [$rentalId]);
    }

    public static function balance(array $rental): float
    {
        return round((float) $rental['total_amount'] - (float) $rental['paid'], 2);
    }

    public static function countByStatus(): array
    {
        $rows = Database::fetchAll('SELECT status, COUNT(*) n FROM rentals GROUP BY status');
        return array_column($rows, 'n', 'status');
    }
}
