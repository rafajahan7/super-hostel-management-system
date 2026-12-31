<?php
require_once __DIR__ . "/../../config/db.php";

function createUserComplaint($userId, $userName, $title, $description)
{
    global $conn;
    $stmt = $conn->prepare("INSERT INTO complaints (user_id, user_name, complaint_title, complaint_description, complaint_date, complaint_status) VALUES (?, ?, ?, ?, CURDATE(), 'Pending')");
    $stmt->bind_param("isss", $userId, $userName, $title, $description);
    return $stmt->execute();
}

function getUserComplaints($userId)
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    return $complaints;
}