
<?php

require_once __DIR__ . "/../../config/db.php";

function createUserComplaint($userName, $title, $description)
{
    global $conn;

    $sql = "INSERT INTO complaints
            (user_name, complaint_title, complaint_description, complaint_date, complaint_status)
            VALUES (?, ?, ?, CURDATE(), 'Pending')";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $userName,
        $title,
        $description
    );

    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function getUserComplaints($userName)
{
    global $conn;

    $sql = "SELECT * FROM complaints
            WHERE user_name = ?
            ORDER BY complaint_date DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "s", $userName);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $complaints = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $complaints[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $complaints;
}
?>
