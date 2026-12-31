<?php
require_once __DIR__ . "/auth.php";
requireRole('Staff', $page == 'staff_update');
require_once __DIR__ . "/../models/Staff.php";

$name = $_SESSION['name'];
$remaining = 60 - (time() - $_SESSION['login_time']); 
$taskStatuses = array("Pending", "In Progress", "Ready for Collection", "Completed");

if ($page == 'staff_update') {
    header("Content-Type: application/json");

    $action = $_POST['action'] ?? "";
    $id = (int) ($_POST['id'] ?? 0);
    $value = trim($_POST['value'] ?? "");
    $ok = false;

    if ($action == "task" && in_array($value, $taskStatuses)) {
        $ok = updateTaskStatus($id, $name, $value);
    } else if ($action == "note") {
        $ok = updateComplaint($id, $name, $value, "In Progress");
    } else if ($action == "resolve") {
        $ok = updateComplaint($id, $name, $value, "Resolved");
    }

    echo json_encode(array("success" => $ok, "message" => $ok ? "Saved." : "Could not save."));
    exit;
}


function badge($status)
{
    if ($status == "Pending") return "pending";
    if ($status == "Completed" || $status == "Resolved") return "completed";
    return "progress";
}

$pending = 0;
$progress = 0;
$completed = 0;
$resolved = 0;

if ($page == 'staff_complaints') {
    $complaints = array();
    $result = getMyComplaints($name);
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
        if ($row['complaint_status'] == "Pending") $pending++;
        if ($row['complaint_status'] == "Resolved") $resolved++;
    }
    require_once __DIR__ . "/../views/staff/complaints.php";
} else {
    $tasks = array();
    $result = getMyTasks($name);
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
        if ($row['task_status'] == "Pending") $pending++;
        if ($row['task_status'] == "In Progress") $progress++;
        if ($row['task_status'] == "Completed") $completed++;
    }
    if ($page == 'staff_status') {
        require_once __DIR__ . "/../views/staff/status.php";
    } else {
        require_once __DIR__ . "/../views/staff/tasks.php";
    }
}