<?php
require_once __DIR__ . "/../../config/db.php";

function getMyTasks($name)
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM staff_tasks WHERE assigned_staff = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    return $stmt->get_result();
}

function getMyComplaints($name)
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE assigned_staff = ? ORDER BY id DESC");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    return $stmt->get_result();
}

function updateTaskStatus($id, $name, $status)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM staff_tasks WHERE id = ? AND assigned_staff = ?");
    $stmt->bind_param("is", $id, $name);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        return false;
    }

    $stmt = $conn->prepare("UPDATE staff_tasks SET task_status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute();
}

function updateComplaint($id, $name, $note, $status)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM complaints WHERE id = ? AND assigned_staff = ? AND complaint_status != 'Resolved'");
    $stmt->bind_param("is", $id, $name);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        return false;
    }

    $stmt = $conn->prepare("UPDATE complaints SET progress_note = ?, complaint_status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $note, $status, $id);
    return $stmt->execute();
}