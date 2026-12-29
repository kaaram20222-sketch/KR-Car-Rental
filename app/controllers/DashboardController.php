<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $alertDays = (int) setting('alert_days', 30);
        $this->view('dashboard/index', [
            'title'        => 'لوحة التحكم',
            'carStats'     => Car::countByStatus(),
            'carsTotal'    => Car::count(),
            'customers'    => Customer::count(),
            'rentalStats'  => Rental::countByStatus(),
            'todayRevenue' => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='payment' AND DATE(paid_at)=CURDATE()"),
            'monthRevenue' => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='payment' AND DATE_FORMAT(paid_at,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')"),
            'overdue'      => Rental::search(['overdue' => 1]),
            'pending'      => Rental::search(['status' => 'pending']),
            'returningToday' => Database::fetchAll("SELECT r.id, r.contract_no, c.full_name, car.brand, car.model, car.plate_number
                                FROM rentals r JOIN customers c ON c.id=r.customer_id JOIN cars car ON car.id=r.car_id
                                WHERE r.status='active' AND r.end_date = CURDATE()"),
            'pickupToday'  => Database::fetchAll("SELECT r.id, r.contract_no, c.full_name, car.brand, car.model, car.plate_number
                                FROM rentals r JOIN customers c ON c.id=r.customer_id JOIN cars car ON car.id=r.car_id
                                WHERE r.status='reserved' AND r.start_date <= CURDATE()"),
            'expiring'     => Car::expiringDocuments($alertDays),
            'maintDue'     => Maintenance::dueSoon($alertDays),
            'alertDays'    => $alertDays,
        ]);
    }
}
