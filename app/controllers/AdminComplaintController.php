
<?php

require_once __DIR__ . "/../models/AdminComplaint.php";
require_once __DIR__ . "/../models/User.php";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_complaint"])) {

    header("Content-Type: application/json");

    $userName = trim($_POST["user_name"] ?? "");
    $title = trim($_POST["complaint_title"] ?? "");
    $description = trim($_POST["complaint_description"] ?? "");

    if ($userName == "" || $title == "" || $description == "") {

        echo json_encode([
            "success" => false,
            "message" => "Please fill in all fields."
        ]);

        exit;
    }

    $date = date("Y-m-d");
    $status = "Pending";

    if (addComplaint($userName, $title, $description, $date, $status)) {

        $complaintId = mysqli_insert_id($conn);

        $_SESSION["complaint_message"] = "Complaint added successfully.";

        setcookie(
            "last_complaint_action",
            "added",
            time() + 86400,
            "/Super_Hostel/",
            "",
            false,
            true
        );

        echo json_encode([
            "success" => true,
            "message" => $_SESSION["complaint_message"],
            "id" => $complaintId
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add complaint."
        ]);
    }

    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["assign_complaint"])) {

    $complaintId = (int)($_POST["complaint_id"] ?? 0);
    $staffName = trim($_POST["assigned_staff"] ?? "");

    if ($complaintId > 0 && $staffName != "" &&
        assignComplaint($complaintId, $staffName)) {

        $_SESSION["assignment_message"] = "Complaint assigned successfully!";

        setcookie(
            "last_complaint_action",
            "assigned",
            time() + 86400,
            "/Super_Hostel/",
            "",
            false,
            true
        );

    } else {

        $_SESSION["assignment_message"] = "Failed to assign complaint.";
    }

    header("Location: index.php?page=complaints");
    exit;
}


$complaints = getAllComplaints();

$totalComplaints = getTotalComplaints();
$unresolvedComplaints = getUnresolvedComplaints();
$resolvedComplaints = getResolvedComplaints();

$unresolvedComplaintList = getUnresolvedComplaintList();

$staffMembers = getAllStaff();

?>
