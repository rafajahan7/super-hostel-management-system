<?php
require_once __DIR__ . "/../../config/db.php";

function createBooking($userName, $roomNumber, $serviceType, $serviceDate, $serviceTime, $additionalInfo)
{
    global $conn;

    $sql = "INSERT INTO service_bookings
            (user_name, room_number, service_type, service_date, service_time, additional_info)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $userName,
        $roomNumber,
        $serviceType,
        $serviceDate,
        $serviceTime,
        $additionalInfo
    );

    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $result;
}

function getAllBookings()
{
    global $conn;

    $sql = "SELECT * FROM service_bookings ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $bookings = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $bookings[] = $row;
        }
    }

    return $bookings;
}

function getBookingCount()
{
    global $conn;

    $sql = "SELECT COUNT(*) AS total FROM service_bookings";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return (int) $row["total"];
    }

    return 0;
}
