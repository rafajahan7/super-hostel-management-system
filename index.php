<?php
session_start();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if ($page == 'home') {
    require_once "app/views/home/index.php";
}
else if ($page == 'login') {
    require_once "app/views/auth/login.php";
}
else if ($page == 'register') {
    require_once "app/views/auth/register.php";
}
else if ($page == 'logout') {
    require_once "app/views/auth/logout.php";
}
else if ($page == 'admin') {
    require_once "app/controllers/auth.php";
    requireRole('Admin');
    require_once "app/controllers/UserController.php";
    require_once "app/views/admin/dashboard.php";
}
else if ($page == 'booking') {
    require_once "app/controllers/BookingController.php";
    require_once "app/views/user/booking.php";
}
else if ($page == 'meals') {
    require_once "app/controllers/MealController.php";
    require_once "app/views/user/meals.php";
}
else if ($page == 'user-complaints') {
    require_once "app/controllers/UserComplaintController.php";
    require_once "app/views/user/usercomplaint.php";
}
else if ($page == 'service') {
    require_once "app/controllers/auth.php";
    requireRole('Admin');
    require_once "app/controllers/ServiceController.php";
    require_once "app/views/admin/service.php";
}
else if ($page == 'complaints') {
    require_once "app/controllers/auth.php";
    requireRole('Admin');
    require_once "app/controllers/AdminComplaintController.php";
    require_once "app/views/admin/complaints.php";
}
else if ($page == 'profile') {
    require_once "app/controllers/auth.php";
    requireRole('');
    require_once "app/views/profile/profile.php";
}
else if (in_array($page, array('accountant', 'accountant-fees', 'accountant-services', 'accountant-report'))) {
    require_once "app/controllers/auth.php";
    requireRole('Accountant', isset($_POST['ajax']));
    require_once "app/controllers/AccountantController.php";
    $views = array('accountant' => 'dashboard', 'accountant-fees' => 'fees', 'accountant-services' => 'services', 'accountant-report' => 'report');
    require_once "app/views/accountant/" . $views[$page] . ".php";
}
else if ($page == 'staff' || $page == 'staff_status' || $page == 'staff_complaints' || $page == 'staff_update') {
    require_once "app/controllers/StaffController.php";
}
else {
    echo "Page not found!";
}
?>