<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/auth.php";
requireRole("", isset($_GET["ajax"]));

require_once __DIR__ . "/../models/UserComplaint.php";
$userId = $_SESSION["user_id"];
$userName = $_SESSION["name"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET["ajax"])) {
    $title = trim($_POST["complaint_title"] ?? "");
    $description = trim($_POST["complaint_description"] ?? "");
    header("Content-Type: application/json");

    if ($title === "" || $description === "") {
        echo json_encode(["success" => false, "message" => "Please fill in all fields."]);
    } elseif (createUserComplaint($userId, $userName, $title, $description)) {
        echo json_encode([
            "success" => true,
            "message" => "Your complaint has been submitted successfully.",
            "data" => getUserComplaints($userId)
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Could not submit complaint."]);
    }
    exit;
}

$userComplaints = getUserComplaints($userId);