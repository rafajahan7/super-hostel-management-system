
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

<?php

require_once __DIR__ . "/../../config/db.php";

function getCleaningSchedules()
{
    global $conn;
    $sql = "SELECT * FROM cleaning_schedules";
    return mysqli_query($conn, $sql);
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
    return mysqli_query($conn, $sql);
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
    return mysqli_query($conn, $sql);
}

function getStaffTasks()
{
    global $conn;
    $sql = "SELECT * FROM staff_tasks";
    return mysqli_query($conn, $sql);
}

function getTotalStaffTasks()
{
    global $conn;
    $sql = "SELECT * FROM staff_tasks";
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result);
}

function addCleaningSchedule($area, $day, $staff)
{
    global $conn;

    $sql = "INSERT INTO cleaning_schedules
            (area, cleaning_day, assigned_staff)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $area, $day, $staff);

    return mysqli_stmt_execute($stmt);
}

function addLaundryService($name, $day, $status)
{
    global $conn;

    $sql = "INSERT INTO laundry_services
            (service_name, available_day, service_status)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $day, $status);

    return mysqli_stmt_execute($stmt);
}

function addMealMenu($day, $breakfast, $lunch, $dinner)
{
    global $conn;

    $sql = "INSERT INTO meal_menus
            (day, breakfast, lunch, dinner)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $day, $breakfast, $lunch, $dinner);

    return mysqli_stmt_execute($stmt);
}

function addStaffTask($name, $staff, $day, $status)
{
    global $conn;

    $sql = "INSERT INTO staff_tasks
            (task_name, assigned_staff, due_day, task_status)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $staff, $day, $status);

    return mysqli_stmt_execute($stmt);
}

?>

?>


