<?php
class Payment extends Model
{
    protected static string $table = 'payments';
    protected static array $fillable = ['rental_id', 'amount', 'method', 'type', 'user_id', 'notes'];

    public static function forRental(int $rentalId): array
    {
        return Database::fetchAll(
            'SELECT p.*, u.name AS user_name FROM payments p
             LEFT JOIN users u ON u.id = p.user_id
             WHERE p.rental_id = ? ORDER BY p.paid_at', [$rentalId]);
    }

    /** المبلغ المدفوع من قيمة الإيجار (بدون التأمين) */
    public static function paidForRental(int $rentalId): float
    {
        return (float) Database::value(
            "SELECT COALESCE(SUM(CASE WHEN type='payment' THEN amount ELSE 0 END),0)
             FROM payments WHERE rental_id = ?", [$rentalId]);
    }

    public static function search(array $f): array
    {
        $sql = 'SELECT p.*, r.contract_no, c.full_name, u.name AS user_name
                FROM payments p JOIN rentals r ON r.id = p.rental_id
                JOIN customers c ON c.id = r.customer_id
                LEFT JOIN users u ON u.id = p.user_id WHERE 1=1';
        $params = [];
        if (!empty($f['from'])) { $sql .= ' AND DATE(p.paid_at) >= ?'; $params[] = $f['from']; }
        if (!empty($f['to']))   { $sql .= ' AND DATE(p.paid_at) <= ?'; $params[] = $f['to']; }
        if (!empty($f['type'])) { $sql .= ' AND p.type = ?'; $params[] = $f['type']; }
        return Database::fetchAll($sql . ' ORDER BY p.paid_at DESC LIMIT 500', $params);
    }
}
