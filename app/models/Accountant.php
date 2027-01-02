<?php
require_once __DIR__ . "/../../config/db.php";

function runQuery($sql, $types = "", ...$values)
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types != "") $stmt->bind_param($types, ...$values);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : array();
}

function getStudents()
{
     return runQuery("SELECT id, full_name FROM users WHERE role IN ('user', 'Student') ORDER BY full_name");
}

function getPaidByStudent($month)
{
    $rows = runQuery("SELECT user_id, SUM(amount) AS paid FROM fee_payments WHERE fee_month = ? GROUP BY user_id", "s", $month);
    return array_column($rows, "paid", "user_id");
}

function getPayments($month)
{
    return runQuery("SELECT p.*, u.full_name FROM fee_payments p JOIN users u ON u.id = p.user_id WHERE p.fee_month = ? ORDER BY p.pay_date, p.id", "s", $month);
}

function addPayment($userId, $month, $amount, $date, $method)
{
    runQuery("INSERT INTO fee_payments (user_id, fee_month, amount, pay_date, method) VALUES (?, ?, ?, ?, ?)", "isiss", $userId, $month, $amount, $date, $method);
}

function getCharges($month)
{
    $rows = runQuery("SELECT * FROM service_charges WHERE charge_month = ?", "s", $month);
    return array_column($rows, null, "user_id");
}

function saveCharge($userId, $month, $meals, $laundry, $cleaning, $other)
{
    runQuery("REPLACE INTO service_charges (user_id, charge_month, meals, laundry, cleaning, other) VALUES (?, ?, ?, ?, ?, ?)", "issiii", $userId, $month, $meals, $laundry, $cleaning, $other);
}
