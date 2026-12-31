
<?php

require_once __DIR__ . "/../models/Service.php";
require_once __DIR__ . "/../models/User.php";

$message = "";

if (isset($_POST['add_service'])) {

    $type = $_POST['service_type'];

    try {

        if ($type == "cleaning") {

            $area = trim($_POST['area']);
            $day = trim($_POST['cleaning_day']);
            $staff = trim($_POST['assigned_staff']);

            if ($area != "" && $day != "" && $staff != "") {
                addCleaningSchedule($area, $day, $staff);
                $message = "Cleaning schedule added successfully!";
            }

        } elseif ($type == "laundry") {

            $name = trim($_POST['service_name']);
            $day = trim($_POST['available_day']);
            $status = $_POST['service_status'];

            if ($name != "" && $day != "") {
                addLaundryService($name, $day, $status);
                $message = "Laundry service added successfully!";
            }

        } elseif ($type == "meal") {

            $day = trim($_POST['meal_day']);
            $breakfast = trim($_POST['breakfast']);
            $lunch = trim($_POST['lunch']);
            $dinner = trim($_POST['dinner']);

            if ($day != "" && $breakfast != "" && $lunch != "" && $dinner != "") {
                addMealMenu($day, $breakfast, $lunch, $dinner);
                $message = "Meal menu added successfully!";
            }

        } elseif ($type == "task") {

            $name = trim($_POST['task_name']);
            $staff = trim($_POST['task_staff']);
            $day = trim($_POST['due_day']);
            $status = $_POST['task_status'];

            if ($name != "" && $staff != "" && $day != "") {
                addStaffTask($name, $staff, $day, $status);
                $message = "Staff task added successfully!";
            }

        } else {
            $message = "Please select a valid service type.";
        }

        if ($message == "") {
            $message = "Please fill in all required fields.";
        }

    } catch (mysqli_sql_exception $e) {
        $message = "Unable to add information. Please check the entered details.";
    }
}

$cleaningSchedules = getCleaningSchedules();
$totalCleaningTasks = getTotalCleaningTasks();
$laundryServices = getLaundryServices();
$laundryStatus = getLaundryStatus();
$mealMenus = getMealMenus();
$staffTasks = getStaffTasks();
$totalStaffTasks = getTotalStaffTasks();

?>
