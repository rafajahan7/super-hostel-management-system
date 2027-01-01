
<?php

require_once __DIR__ . "/../../config/db.php";

function assignComplaint($id, $staff)
{
    global $conn;

    $sql = "UPDATE complaints SET assigned_staff = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "si", $staff, $id);

    return mysqli_stmt_execute($stmt);
}

function getAllComplaints()
{
    global $conn;

    $sql = "SELECT * FROM complaints ORDER BY id DESC";
    return mysqli_query($conn, $sql);
}

function getTotalComplaints()
{
    global $conn;

    $result = mysqli_query($conn, "SELECT * FROM complaints");
    return mysqli_num_rows($result);
}

function getUnresolvedComplaints()
{
    global $conn;

    $result = mysqli_query(
        $conn,
        "SELECT * FROM complaints WHERE complaint_status != 'Resolved'"
    );

    return mysqli_num_rows($result);
}

function getResolvedComplaints()
{
    global $conn;

    $result = mysqli_query(
        $conn,
        "SELECT * FROM complaints WHERE complaint_status = 'Resolved'"
    );

    return mysqli_num_rows($result);
}

function getUnresolvedComplaintList()
{
    global $conn;

    $sql = "SELECT * FROM complaints
            WHERE complaint_status != 'Resolved'
            ORDER BY id DESC";

    return mysqli_query($conn, $sql);
}

function addComplaint($userName, $title, $description, $date, $status)
{
    global $conn;

    $sql = "INSERT INTO complaints
            (user_name, complaint_title, complaint_description,
             complaint_date, complaint_status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $userName,
        $title,
        $description,
        $date,
        $status
    );

    return mysqli_stmt_execute($stmt);
}

?>
