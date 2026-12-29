<?php
class Maintenance extends Model
{
    protected static string $table = 'maintenance';
    protected static array $fillable = ['car_id', 'type', 'description', 'cost', 'maintenance_date', 'mileage', 'next_due_date', 'status'];

    public static function search(array $f): array
    {
        $sql = 'SELECT m.*, c.brand, c.model, c.plate_number FROM maintenance m
                JOIN cars c ON c.id = m.car_id WHERE 1=1';
        $params = [];
        if (!empty($f['car_id'])) { $sql .= ' AND m.car_id = ?'; $params[] = $f['car_id']; }
        if (!empty($f['status'])) { $sql .= ' AND m.status = ?'; $params[] = $f['status']; }
        return Database::fetchAll($sql . ' ORDER BY m.maintenance_date DESC', $params);
    }

    /** صيانات دورية يقترب موعدها */
    public static function dueSoon(int $days): array
    {
        return Database::fetchAll(
            'SELECT m.*, c.brand, c.model, c.plate_number FROM maintenance m
             JOIN cars c ON c.id = m.car_id
             WHERE m.next_due_date IS NOT NULL AND m.next_due_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
             AND m.id = (SELECT MAX(m2.id) FROM maintenance m2 WHERE m2.car_id = m.car_id)
             ORDER BY m.next_due_date', [$days]);
    }
}
