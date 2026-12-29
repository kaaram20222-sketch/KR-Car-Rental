<?php
/**
 * كل النصوص العربية للحالات والخيارات في مكان واحد.
 * لإضافة حالة جديدة (مثلاً حالة سيارة جديدة) أضيفيها هنا فقط.
 * التنسيق: 'القيمة' => ['النص العربي', 'اللون']
 */
class Labels
{
    public const MAP = [
        'car_status' => [
            'available'      => ['متاحة', 'green'],
            'rented'         => ['مؤجرة', 'blue'],
            'maintenance'    => ['بالصيانة', 'orange'],
            'out_of_service' => ['خارج الخدمة', 'gray'],
        ],
        'rental_status' => [
            'pending'   => ['طلب أونلاين', 'purple'],
            'reserved'  => ['محجوزة', 'orange'],
            'active'    => ['قيد الإيجار', 'blue'],
            'returned'  => ['مُعادة', 'green'],
            'cancelled' => ['ملغاة', 'gray'],
        ],
        'deposit_status' => [
            'none'     => ['لا يوجد', 'gray'],
            'held'     => ['محتجز', 'orange'],
            'returned' => ['مُعاد للزبون', 'green'],
            'deducted' => ['مخصوم', 'red'],
        ],
        'payment_method' => [
            'cash'     => ['نقداً', 'green'],
            'transfer' => ['تحويل', 'blue'],
            'card'     => ['بطاقة', 'purple'],
        ],
        'payment_type' => [
            'payment' => ['دفعة إيجار', 'green'],
            'deposit' => ['تأمين', 'orange'],
            'refund'  => ['استرجاع', 'red'],
        ],
        'maintenance_status' => [
            'scheduled'   => ['مجدولة', 'orange'],
            'in_progress' => ['قيد التنفيذ', 'blue'],
            'done'        => ['منتهية', 'green'],
        ],
        'price_type' => [
            'per_day' => ['لكل يوم', 'blue'],
            'fixed'   => ['مبلغ ثابت', 'purple'],
        ],
        'source' => [
            'office' => ['المكتب', 'gray'],
            'online' => ['أونلاين', 'purple'],
        ],
        'fuel_level' => [
            'full'    => ['ممتلئ', 'green'],
            '3/4'     => ['3/4', 'green'],
            '1/2'     => ['نصف', 'orange'],
            '1/4'     => ['1/4', 'orange'],
            'empty'   => ['فارغ', 'red'],
        ],
    ];

    public static function get(string $group, ?string $value): array
    {
        return self::MAP[$group][$value] ?? [(string) $value, 'gray'];
    }

    /** خيارات القائمة المنسدلة: ['value' => 'النص'] */
    public static function options(string $group): array
    {
        return array_map(fn($v) => $v[0], self::MAP[$group] ?? []);
    }

    public static function keys(string $group): array
    {
        return array_keys(self::MAP[$group] ?? []);
    }
}
