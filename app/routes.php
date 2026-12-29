<?php
/**
 * جدول المسارات: 'المسار' => [الكنترولر, الدالة]
 * لإضافة صفحة جديدة: أضيفي سطراً هنا + الدالة في الكنترولر + ملف الواجهة.
 */
return [
    // تسجيل الدخول
    'auth/login'   => ['AuthController', 'login'],
    'auth/logout'  => ['AuthController', 'logout'],

    // لوحة التحكم
    'dashboard/index' => ['DashboardController', 'index'],

    // السيارات
    'cars/index'   => ['CarController', 'index'],
    'cars/create'  => ['CarController', 'create'],
    'cars/edit'    => ['CarController', 'edit'],
    'cars/show'    => ['CarController', 'show'],
    'cars/delete'  => ['CarController', 'delete'],

    // الزبائن
    'customers/index'     => ['CustomerController', 'index'],
    'customers/create'    => ['CustomerController', 'create'],
    'customers/edit'      => ['CustomerController', 'edit'],
    'customers/show'      => ['CustomerController', 'show'],
    'customers/delete'    => ['CustomerController', 'delete'],
    'customers/blacklist' => ['CustomerController', 'blacklist'],

    // الحجوزات والعقود
    'rentals/index'    => ['RentalController', 'index'],
    'rentals/create'   => ['RentalController', 'create'],
    'rentals/show'     => ['RentalController', 'show'],
    'rentals/confirm'  => ['RentalController', 'confirm'],
    'rentals/handover' => ['RentalController', 'handover'],
    'rentals/return'   => ['RentalController', 'returnCar'],
    'rentals/cancel'   => ['RentalController', 'cancel'],
    'rentals/print'    => ['RentalController', 'printContract'],
    'rentals/invoice'  => ['RentalController', 'invoice'],
    'rentals/quote'    => ['RentalController', 'quote'],   // حساب السعر (AJAX)

    // الدفعات
    'payments/index'  => ['PaymentController', 'index'],
    'payments/store'  => ['PaymentController', 'store'],
    'payments/delete' => ['PaymentController', 'delete'],

    // الصيانة
    'maintenance/index'  => ['MaintenanceController', 'index'],
    'maintenance/create' => ['MaintenanceController', 'create'],
    'maintenance/edit'   => ['MaintenanceController', 'edit'],
    'maintenance/delete' => ['MaintenanceController', 'delete'],

    // التقارير
    'reports/index' => ['ReportController', 'index'],

    // الإعدادات (اللوغو، اسم الشركة، ...)
    'settings/index'      => ['SettingController', 'index'],
    'settings/removeLogo' => ['SettingController', 'removeLogo'],

    // الخدمات الإضافية
    'extras/index'  => ['ExtraController', 'index'],
    'extras/save'   => ['ExtraController', 'save'],
    'extras/delete' => ['ExtraController', 'delete'],

    // الفروع
    'branches/index'  => ['BranchController', 'index'],
    'branches/save'   => ['BranchController', 'save'],
    'branches/delete' => ['BranchController', 'delete'],

    // المستخدمون
    'users/index'  => ['UserController', 'index'],
    'users/create' => ['UserController', 'create'],
    'users/edit'   => ['UserController', 'edit'],
    'users/toggle' => ['UserController', 'toggle'],

    // بوابة الزبون (بدون تسجيل دخول)
    'booking/index'   => ['BookingController', 'index'],
    'booking/book'    => ['BookingController', 'book'],
    'booking/success' => ['BookingController', 'success'],
];
