
<?php

require_once __DIR__ . "/../../config/db.php";

function getCleaningSchedules()
{
    global $conn;

    $sql = "SELECT * FROM cleaning_schedules";
    $result = mysqli_query($conn, $sql);

    return $result;
}

function getTotalCleaningTasks()
{
    global $conn;

    $sql = "SELECT * FROM cleaning_schedules";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

function getLaundryServices()
{
    global $conn;

    $sql = "SELECT * FROM laundry_services";
    $result = mysqli_query($conn, $sql);

    return $result;
}

function getLaundryStatus()
{
    global $conn;

    $sql = "SELECT * FROM laundry_services WHERE service_status = 'Available'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        return "Available";
    } else {
        return "Unavailable";
    }
}

function getMealMenus()
{
    global $conn;

    $sql = "SELECT * FROM meal_menus";
    $result = mysqli_query($conn, $sql);

    return $result;
}
// Get all staff tasks
function getStaffTasks()
{
    global $conn;

    $sql = "SELECT * FROM staff_tasks";
    $result = mysqli_query($conn, $sql);

    return $result;
}

function getTotalStaffTasks()
{
    global $conn;

    $sql = "SELECT * FROM staff_tasks";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

?>


