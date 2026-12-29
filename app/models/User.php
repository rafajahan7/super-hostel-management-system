
<?php
require_once __DIR__ . "/../../config/db.php";

function getAllUsers()
{
    global $conn;
    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);
    return $result;
}

function getTotalStaff()
{
    global $conn;

    $sql = "SELECT * FROM users WHERE role = 'Staff'";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

function getActiveUsers()
{
    global $conn;

    $sql = "SELECT * FROM users WHERE account_status = 'Active'";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

function getAllStaff()
{
    global $conn;

    $sql = "SELECT * FROM users WHERE role = 'Staff'";
    $result = mysqli_query($conn, $sql);

    return $result;
}


?>
