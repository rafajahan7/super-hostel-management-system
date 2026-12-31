<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/auth.php";
requireRole("", isset($_GET["ajax"]));

require_once __DIR__ . "/../models/Booking.php";
date_default_timezone_set("Asia/Dhaka");

$userId = $_SESSION["user_id"];
$userName = $_SESSION["name"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET["ajax"])) {
    $room = trim($_POST["room_number"] ?? "");
    $type = trim($_POST["service_type"] ?? "");
    $date = trim($_POST["service_date"] ?? "");
    $time = trim($_POST["service_time"] ?? "");
    $info = trim($_POST["additional_info"] ?? "");
    $success = false;

    if ($room === "" || $type === "" || $date === "" || $time === "") {
        $message = "Please fill in all required fields.";
    } elseif (!in_array($type, ["Cleaning", "Laundry", "Maintenance"], true)) {
        $message = "Please select a valid service.";
    } elseif ($date < date("Y-m-d")) {
        $message = "Please choose today or a future date.";
    } elseif (createBooking($userId, $userName, $room, $type, $date, $time, $info)) {
        $success = true;
        $message = "Booking submitted successfully.";
    } else {
        $message = "Booking could not be saved.";
    }

    header("Content-Type: application/json");
    echo json_encode(["success" => $success, "message" => $message]);
    exit;
}

$bookings = getUserBookings($userId);
$totalBookings = count($bookings);