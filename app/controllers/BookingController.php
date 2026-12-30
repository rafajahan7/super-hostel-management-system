<?php

require_once __DIR__ . "/../models/Booking.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET["ajax"])) {
    header("Content-Type: application/json");

    $userName = trim($_POST["user_name"] ?? "");
    $roomNumber = trim($_POST["room_number"] ?? "");
    $serviceType = trim($_POST["service_type"] ?? "");
    $serviceDate = trim($_POST["service_date"] ?? "");
    $serviceTime = trim($_POST["service_time"] ?? "");
    $additionalInfo = trim($_POST["additional_info"] ?? "");

    if (
        $userName === "" ||
        $roomNumber === "" ||
        $serviceType === "" ||
        $serviceDate === "" ||
        $serviceTime === ""
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Please fill in all required fields."
        ]);
        exit;
    }

    $validDate = DateTime::createFromFormat("Y-m-d", $serviceDate);

    if (
        !$validDate ||
        $validDate->format("Y-m-d") !== $serviceDate
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Please enter a valid service date."
        ]);
        exit;
    }

    $saved = createBooking(
        $userName,
        $roomNumber,
        $serviceType,
        $serviceDate,
        $serviceTime,
        $additionalInfo
    );

    if ($saved) {
        echo json_encode([
            "success" => true,
            "message" => "Booking submitted successfully."
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Booking could not be saved. Please try again."
        ]);
    }

    exit;
}

$bookings = getAllBookings();
$totalBookings = getBookingCount();

?>
