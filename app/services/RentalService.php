<?php
/**
 * منطق دورة حياة الحجز:
 *   pending (أونلاين) → reserved (محجوزة) → active (تم التسليم) → returned (مُعادة)
 *   ويمكن الإلغاء من pending أو reserved.
 */
class RentalService
{
    /** @throws RuntimeException برسالة عربية عند وجود خطأ */
    public static function create(array $d, array $extraIds, string $source = 'office', ?int $userId = null): int
    {
        $start = $d['start_date'] ?? '';
        $end   = $d['end_date'] ?? '';
        if (!$start || !$end)            throw new RuntimeException('يرجى تحديد تاريخ الاستلام والإرجاع.');
        if ($end < $start)               throw new RuntimeException('تاريخ الإرجاع يجب أن يكون بعد تاريخ الاستلام.');
        if ($source === 'online' && $start < today()) throw new RuntimeException('لا يمكن الحجز بتاريخ سابق.');

        $customer = Customer::find((int) ($d['customer_id'] ?? 0));
        if (!$customer)                  throw new RuntimeException('الزبون غير موجود.');
        if ($customer['is_blacklisted']) throw new RuntimeException('هذا الزبون موجود في القائمة السوداء ولا يمكن التأجير له.');

        $car = Car::find((int) ($d['car_id'] ?? 0));
        if (!$car)                       throw new RuntimeException('السيارة غير موجودة.');
        if (!Car::isAvailable($car['id'], $start, $end)) {
            throw new RuntimeException('السيارة غير متاحة في هذه الفترة (محجوزة أو بالصيانة).');
        }

        $q = PricingService::quote($car, $start, $end, $extraIds, (float) ($d['discount'] ?? 0));
        $deposit = isset($d['deposit']) && $d['deposit'] !== '' ? (float) $d['deposit'] : (float) setting('default_deposit', 0);

        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $id = Rental::create([
                'customer_id'   => $customer['id'],
                'car_id'        => $car['id'],
                'user_id'       => $userId,
                'branch_id'     => $car['branch_id'],
                'start_date'    => $start,
                'end_date'      => $end,
                'base_amount'   => $q['base'],
                'extras_amount' => $q['extras'],
                'discount'      => $q['discount'],
                'total_amount'  => $q['total'],
                'deposit'       => $deposit,
                'status'        => $source === 'online' ? 'pending' : 'reserved',
                'source'        => $source,
                'notes'         => $d['notes'] ?? null,
            ]);
            Rental::update($id, ['contract_no' => 'RC-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT)]);
            foreach ($q['items'] as $item) {
                Database::query('INSERT INTO rental_extras (rental_id, extra_id, name, price, total) VALUES (?,?,?,?,?)',
                    [$id, $item['extra_id'], $item['name'], $item['price'], $item['total']]);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function confirm(array $r): void
    {
        self::assertStatus($r, ['pending']);
        Rental::update($r['id'], ['status' => 'reserved']);
    }

    /** تسليم السيارة للزبون */
    public static function handover(array $r, array $d, ?int $userId): void
    {
        self::assertStatus($r, ['reserved']);
        $car = Car::find($r['car_id']);
        if (in_array($car['status'], ['rented', ...Car::UNRENTABLE_STATUSES], true)) {
            throw new RuntimeException('لا يمكن التسليم: السيارة حالياً ' . Labels::get('car_status', $car['status'])[0] . '.');
        }
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $deposit = (float) $r['deposit'];
            Rental::update($r['id'], [
                'status'        => 'active',
                'start_mileage' => (int) ($d['start_mileage'] ?? $car['mileage']),
                'fuel_out'      => $d['fuel_out'] ?? 'full',
                'condition_out' => $d['condition_out'] ?? null,
                'deposit_status'=> $deposit > 0 ? 'held' : 'none',
                'user_id'       => $r['user_id'] ?: $userId,
            ]);
            if ($deposit > 0) {
                Payment::create(['rental_id' => $r['id'], 'amount' => $deposit, 'type' => 'deposit',
                    'method' => $d['deposit_method'] ?? 'cash', 'user_id' => $userId, 'notes' => 'استلام مبلغ التأمين']);
            }
            Car::update($car['id'], ['status' => 'rented']);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }

    /** استلام السيارة من الزبون وحساب الغرامات */
    public static function returnCar(array $r, array $d, ?int $userId): void
    {
        self::assertStatus($r, ['active']);
        $car = Car::find($r['car_id']);
        $returnDate = $d['actual_return_date'] ?: today();
        if ($returnDate < $r['start_date']) throw new RuntimeException('تاريخ الإرجاع غير صحيح.');
        $endMileage = (int) ($d['end_mileage'] ?? 0);
        if ($endMileage < (int) $r['start_mileage']) throw new RuntimeException('عداد الإرجاع أقل من عداد التسليم.');

        $late   = PricingService::lateFee($car, $r['end_date'], $returnDate);
        $damage = (float) ($d['damage_fee'] ?? 0);
        $total  = PricingService::total($r['base_amount'], $r['extras_amount'], $late, $damage, $r['discount']);

        $depositAction = $d['deposit_action'] ?? 'returned'; // returned | deducted
        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            Rental::update($r['id'], [
                'status'             => 'returned',
                'actual_return_date' => $returnDate,
                'end_mileage'        => $endMileage,
                'fuel_in'            => $d['fuel_in'] ?? null,
                'condition_in'       => $d['condition_in'] ?? null,
                'late_fee'           => $late,
                'damage_fee'         => $damage,
                'total_amount'       => $total,
                'deposit_status'     => $r['deposit_status'] === 'held' ? $depositAction : $r['deposit_status'],
            ]);
            if ($r['deposit_status'] === 'held') {
                if ($depositAction === 'returned') {
                    Payment::create(['rental_id' => $r['id'], 'amount' => $r['deposit'], 'type' => 'refund',
                        'method' => 'cash', 'user_id' => $userId, 'notes' => 'إعادة مبلغ التأمين']);
                } else {
                    // خصم التأمين: يُحتسب كدفعة من قيمة الإيجار
                    Payment::create(['rental_id' => $r['id'], 'amount' => $r['deposit'], 'type' => 'payment',
                        'method' => 'cash', 'user_id' => $userId, 'notes' => 'خصم من مبلغ التأمين']);
                }
            }
            Car::update($car['id'], ['status' => 'available', 'mileage' => max($endMileage, (int) $car['mileage'])]);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }

    public static function cancel(array $r): void
    {
        self::assertStatus($r, ['pending', 'reserved']);
        Rental::update($r['id'], ['status' => 'cancelled']);
    }

    private static function assertStatus(array $r, array $allowed): void
    {
        if (!in_array($r['status'], $allowed, true)) {
            throw new RuntimeException('لا يمكن تنفيذ العملية على حجز حالته: ' . Labels::get('rental_status', $r['status'])[0]);
        }
    }
}
