
<?php

require_once __DIR__ . "/../models/User.php";


$users = getAllUsers();

$totalUsers = mysqli_num_rows($users);
$totalStaff = getTotalStaff();
$totalActiveUsers = getActiveUsers();
$staff = getAllStaff();
$users = getAllUsers();

?>
