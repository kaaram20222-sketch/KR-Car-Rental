<?php
class Car extends Model
{
    protected static string $table = 'cars';
    protected static array $fillable = [
        'branch_id', 'brand', 'model', 'year', 'plate_number', 'color', 'seats', 'fuel_type',
        'transmission', 'daily_price', 'weekly_price', 'monthly_price', 'mileage', 'status',
        'image', 'insurance_expiry', 'license_expiry', 'notes',
    ];

    /** حالات الحجز التي "تشغل" السيارة في فترة زمنية */
    public const BLOCKING_RENTAL_STATUSES = ['pending', 'reserved', 'active'];

    /** حالات السيارة التي تمنع تأجيرها */
    public const UNRENTABLE_STATUSES = ['maintenance', 'out_of_service'];

    public static function search(array $f): array
    {
        $sql = 'SELECT c.*, b.name AS branch_name,
                (SELECT MIN(r.start_date) FROM rentals r WHERE r.car_id = c.id
                   AND r.status IN (\'pending\',\'reserved\') AND r.end_date >= CURDATE()) AS next_booking
                FROM cars c LEFT JOIN branches b ON b.id = c.branch_id WHERE 1=1';
        $params = [];
        if (!empty($f['q'])) {
            $sql .= ' AND (c.brand LIKE ? OR c.model LIKE ? OR c.plate_number LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        if (!empty($f['status']))    { $sql .= ' AND c.status = ?';    $params[] = $f['status']; }
        if (!empty($f['branch_id'])) { $sql .= ' AND c.branch_id = ?'; $params[] = $f['branch_id']; }
        return Database::fetchAll($sql . ' ORDER BY c.id DESC', $params);
    }

    /** هل السيارة متاحة في الفترة المحددة؟ (يتجاهل حجزاً معيّناً عند التعديل) */
    public static function isAvailable(int $carId, string $start, string $end, int $exceptRentalId = 0): bool
    {
        $car = self::find($carId);
        if (!$car || in_array($car['status'], self::UNRENTABLE_STATUSES, true)) return false;

        $in = "'" . implode("','", self::BLOCKING_RENTAL_STATUSES) . "'";
        $overlap = Database::value(
            "SELECT COUNT(*) FROM rentals WHERE car_id = ? AND id <> ? AND status IN ($in)
             AND start_date <= ? AND end_date >= ?", [$carId, $exceptRentalId, $end, $start]);
        return (int) $overlap === 0;
    }

    /** كل السيارات المتاحة في فترة (للحجز من المكتب أو أونلاين) */
    public static function availableBetween(string $start, string $end, ?int $branchId = null): array
    {
        $in  = "'" . implode("','", self::BLOCKING_RENTAL_STATUSES) . "'";
        $bad = "'" . implode("','", self::UNRENTABLE_STATUSES) . "'";
        $sql = "SELECT c.*, b.name AS branch_name FROM cars c LEFT JOIN branches b ON b.id = c.branch_id
                WHERE c.status NOT IN ($bad)
                AND NOT EXISTS (SELECT 1 FROM rentals r WHERE r.car_id = c.id AND r.status IN ($in)
                                AND r.start_date <= ? AND r.end_date >= ?)";
        $params = [$end, $start];
        if ($branchId) { $sql .= ' AND c.branch_id = ?'; $params[] = $branchId; }
        return Database::fetchAll($sql . ' ORDER BY c.daily_price', $params);
    }

    public static function hasRentals(int $id): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM rentals WHERE car_id = ?', [$id]);
    }

    public static function plateTaken(string $plate, int $exceptId = 0): bool
    {
        return (bool) Database::value('SELECT COUNT(*) FROM cars WHERE plate_number = ? AND id <> ?', [$plate, $exceptId]);
    }

    /** سيارات ينتهي تأمينها أو ترخيصها قريباً */
    public static function expiringDocuments(int $days): array
    {
        return Database::fetchAll(
            'SELECT * FROM cars WHERE
               (insurance_expiry IS NOT NULL AND insurance_expiry <= DATE_ADD(CURDATE(), INTERVAL ? DAY))
            OR (license_expiry   IS NOT NULL AND license_expiry   <= DATE_ADD(CURDATE(), INTERVAL ? DAY))
             ORDER BY LEAST(COALESCE(insurance_expiry, \'9999-12-31\'), COALESCE(license_expiry, \'9999-12-31\'))',
            [$days, $days]);
    }

    public static function countByStatus(): array
    {
        $rows = Database::fetchAll('SELECT status, COUNT(*) n FROM cars GROUP BY status');
        return array_column($rows, 'n', 'status');
    }

    public static function label(array $car): string
    {
        return "{$car['brand']} {$car['model']} {$car['year']} — {$car['plate_number']}";
    }
}
