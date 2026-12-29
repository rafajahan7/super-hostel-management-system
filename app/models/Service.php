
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

?>


