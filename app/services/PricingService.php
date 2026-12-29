<?php
/**
 * كل منطق حساب الأسعار في مكان واحد.
 * لتغيير طريقة التسعير (عروض، خصومات موسمية...) يُعدّل هذا الملف فقط.
 */
class PricingService
{
    /** عدد أيام الإيجار (يوم واحد كحد أدنى) */
    public static function days(string $start, string $end): int
    {
        return max(1, days_between($start, $end));
    }

    /**
     * سعر الإيجار الأساسي: يستخدم السعر الشهري ثم الأسبوعي ثم اليومي،
     * ويختار الأرخص للزبون مقارنةً بالسعر اليومي فقط.
     */
    public static function basePrice(array $car, int $days): float
    {
        $daily   = (float) $car['daily_price'];
        $weekly  = (float) ($car['weekly_price'] ?: $daily * 7);
        $monthly = (float) ($car['monthly_price'] ?: $weekly * 30 / 7);

        $months = intdiv($days, 30);
        $rest   = $days % 30;
        $weeks  = intdiv($rest, 7);
        $rest   = $rest % 7;

        $combo = $months * $monthly + $weeks * $weekly + $rest * $daily;
        return round(min($combo, $days * $daily), 2);
    }

    /** حساب الخدمات الإضافية: يعيد [العناصر, المجموع] */
    public static function extras(array $extraIds, int $days): array
    {
        $items = []; $total = 0;
        foreach (array_unique(array_map('intval', $extraIds)) as $id) {
            $x = Extra::find($id);
            if (!$x || !$x['is_active']) continue;
            $line = $x['price_type'] === 'per_day' ? $x['price'] * $days : $x['price'];
            $items[] = ['extra_id' => $x['id'], 'name' => $x['name'], 'price' => $x['price'], 'total' => $line];
            $total += $line;
        }
        return [$items, round($total, 2)];
    }

    /** غرامة التأخير = أيام التأخير × السعر اليومي × المعامل (من الإعدادات) */
    public static function lateFee(array $car, string $endDate, string $returnDate): float
    {
        $lateDays = days_between($endDate, $returnDate);
        if ($lateDays <= 0) return 0;
        return round($lateDays * (float) $car['daily_price'] * (float) setting('late_fee_multiplier', 1.5), 2);
    }

    public static function lateDays(string $endDate, string $returnDate): int
    {
        return max(0, days_between($endDate, $returnDate));
    }

    public static function total(float $base, float $extras, float $late, float $damage, float $discount): float
    {
        return round(max(0, $base + $extras + $late + $damage - $discount), 2);
    }

    /** عرض سعر كامل (يُستخدم في الواجهة والحجز) */
    public static function quote(array $car, string $start, string $end, array $extraIds = [], float $discount = 0): array
    {
        $days = self::days($start, $end);
        $base = self::basePrice($car, $days);
        [$items, $extrasTotal] = self::extras($extraIds, $days);
        return [
            'days'   => $days,
            'base'   => $base,
            'extras' => $extrasTotal,
            'items'  => $items,
            'discount' => $discount,
            'total'  => self::total($base, $extrasTotal, 0, 0, $discount),
        ];
    }
}
