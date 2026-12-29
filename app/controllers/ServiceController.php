
<?php

require_once __DIR__ . "/../models/Service.php";

$cleaningSchedules = getCleaningSchedules();
$totalCleaningTasks = getTotalCleaningTasks();
$laundryServices = getLaundryServices();
$laundryStatus = getLaundryStatus();
$mealMenus = getMealMenus();
?>
