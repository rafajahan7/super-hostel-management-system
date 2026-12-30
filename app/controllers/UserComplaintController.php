<?php

require_once __DIR__ . "/../models/UserComplaint.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";
$messageType = "";

$currentUser = trim($_SESSION["user_name"] ?? "");

if (isset($_POST["user_name"])) {
    $currentUser = trim($_POST["user_name"]);
}

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_GET["ajax"]) &&
    $_GET["ajax"] === "1"
) {
    header("Content-Type: application/json; charset=utf-8");

    $userName = trim($_POST["user_name"] ?? "");
    $title = trim($_POST["complaint_title"] ?? "");
    $description = trim($_POST["complaint_description"] ?? "");

    if ($userName === "" || $title === "" || $description === "") {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please fill in all fields."
        ]);

        exit;
    }

    $saved = createUserComplaint(
        $userName,
        $title,
        $description
    );

    if (!$saved) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Could not submit complaint. Please try again."
        ]);

        exit;
    }

    $userComplaints = getUserComplaints($userName);

    echo json_encode([
        "success" => true,
        "message" => "Your complaint has been submitted successfully.",
        "data" => $userComplaints
    ]);

    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userName = trim($_POST["user_name"] ?? "");
    $title = trim($_POST["complaint_title"] ?? "");
    $description = trim($_POST["complaint_description"] ?? "");

    if ($userName === "" || $title === "" || $description === "") {
        $message = "Please fill in all fields.";
        $messageType = "error";
    } else {
        $saved = createUserComplaint(
            $userName,
            $title,
            $description
        );

        if ($saved) {
            $message = "Your complaint has been submitted successfully.";
            $messageType = "success";
        } else {
            $message = "Could not submit complaint. Please try again.";
            $messageType = "error";
        }
    }
}

$userComplaints = [];

if ($currentUser !== "") {
    $userComplaints = getUserComplaints($currentUser);
}

$defaultUser = $currentUser;
?>