<?php
class Setting
{
    public static function all(): array
    {
        $rows = Database::fetchAll('SELECT setting_key, setting_value FROM settings');
        return array_column($rows, 'setting_value', 'setting_key');
    }

    /** حفظ (إضافة أو تحديث) إعداد — أي مفتاح جديد يُضاف تلقائياً */
    public static function set(string $key, ?string $value): void
    {
        Database::query(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
    }
}
