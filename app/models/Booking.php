<?php
require_once __DIR__ . "/../../config/db.php";

function createBooking($userId, $userName, $room, $type, $date, $time, $info)
{
    global $conn;
    $stmt = $conn->prepare("INSERT INTO service_bookings (user_id, user_name, room_number, service_type, service_date, service_time, additional_info) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $userId, $userName, $room, $type, $date, $time, $info);
    return $stmt->execute();
}

function getUserBookings($userId)
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM service_bookings WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    return $bookings;
}