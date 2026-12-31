<?php

require_once __DIR__ . "/../../config/db.php";

function assignComplaint($id, $staff)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE complaints SET assigned_staff = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $staff, $id);
    return mysqli_stmt_execute($stmt);
}


function getAllComplaints()
{
    global $conn;

    $sql = "SELECT * FROM complaints ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    return $result;
}

function getTotalComplaints()
{
    global $conn;

    $sql = "SELECT * FROM complaints";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

function getUnresolvedComplaints()
{
    global $conn;

    $sql = "SELECT * FROM complaints WHERE complaint_status != 'Resolved'";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}

function getResolvedComplaints()
{
    global $conn;

    $sql = "SELECT * FROM complaints WHERE complaint_status = 'Resolved'";
    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}
function getUnresolvedComplaintList()
{
    global $conn;

    $sql = "SELECT * FROM complaints WHERE complaint_status != 'Resolved'";
    $result = mysqli_query($conn, $sql);

    return $result;
}

?>