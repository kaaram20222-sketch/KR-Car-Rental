<?php
class ReportController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('reports.view');
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? today();
        $range = [$from, $to];

        $revenue = (float) Database::value(
            "SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='payment' AND DATE(paid_at) BETWEEN ? AND ?", $range);
        $maintCost = (float) Database::value(
            'SELECT COALESCE(SUM(cost),0) FROM maintenance WHERE maintenance_date BETWEEN ? AND ?', $range);

        $this->view('reports/index', [
            'title'     => 'التقارير',
            'from'      => $from,
            'to'        => $to,
            'revenue'   => $revenue,
            'maintCost' => $maintCost,
            'rentalsCount' => (int) Database::value(
                "SELECT COUNT(*) FROM rentals WHERE status <> 'cancelled' AND start_date BETWEEN ? AND ?", $range),
            'daily' => Database::fetchAll(
                "SELECT DATE(paid_at) d, SUM(amount) total FROM payments
                 WHERE type='payment' AND DATE(paid_at) BETWEEN ? AND ? GROUP BY DATE(paid_at) ORDER BY d", $range),
            'monthly' => Database::fetchAll(
                "SELECT DATE_FORMAT(paid_at,'%Y-%m') m, SUM(amount) total FROM payments
                 WHERE type='payment' AND paid_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                 GROUP BY m ORDER BY m"),
            'topCars' => Database::fetchAll(
                "SELECT c.id, c.brand, c.model, c.plate_number, COUNT(r.id) times,
                        COALESCE(SUM(DATEDIFF(r.end_date, r.start_date)),0) days, COALESCE(SUM(r.total_amount),0) income
                 FROM cars c LEFT JOIN rentals r ON r.car_id = c.id AND r.status <> 'cancelled' AND r.start_date BETWEEN ? AND ?
                 GROUP BY c.id ORDER BY times DESC, income DESC LIMIT 10", $range),
            'activeRentals' => Rental::search(['status' => 'active']),
            'outstanding' => Database::fetchAll(
                "SELECT r.id, r.contract_no, r.total_amount, c.full_name, c.phone,
                        r.total_amount - COALESCE((SELECT SUM(amount) FROM payments p WHERE p.rental_id=r.id AND p.type='payment'),0) AS balance
                 FROM rentals r JOIN customers c ON c.id = r.customer_id
                 WHERE r.status IN ('active','returned')
                 HAVING balance > 0 ORDER BY balance DESC"),
        ]);
    }
}
