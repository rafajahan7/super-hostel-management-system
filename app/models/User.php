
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
function addUser($fullName, $email, $password, $phone, $gender, $dob, $address, $role)
{
    global $conn;

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
            (full_name, email, password, phone, gender, dob, address, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssss",
        $fullName,
        $email,
        $hashedPassword,
        $phone,
        $gender,
        $dob,
        $address,
        $role
    );

    try {
    return mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    return false;
}
}


?>
