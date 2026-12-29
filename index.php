
<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if ($page == 'home') {
    require_once "app/views/home/index.php";
}
else if ($page == 'admin') {
    require_once "app/controllers/UserController.php";
    require_once "app/views/admin/dashboard.php";
}
else if ($page == 'service') {
    require_once "app/controllers/ServiceController.php";
    require_once "app/views/admin/service.php";
}
else if ($page == 'complaints') {
    require_once "app/controllers/AdminComplaintController.php";
    require_once "app/views/admin/complaints.php";
}
else if ($page == 'profile') {
    require_once "app/views/profile/profile.php";
}
else {
    echo "Page not found!";
}

?>
