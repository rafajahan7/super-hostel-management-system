<?php
require_once __DIR__ . "/../models/Accountant.php";

const MONTHLY_FEE = 12000;
const MEAL_RATE = 40;
const LAUNDRY_RATE = 40;
const CLEANING_RATE = 50;

$month = $_REQUEST["month"] ?? date("Y-m");
if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) $month = date("Y-m");

$message = "";
$success = false;
$students = getStudents();
$ids = array_column($students, "id");
$userId = (int) ($_REQUEST["student"] ?? ($ids[0] ?? 0));
$isPost = $_SERVER["REQUEST_METHOD"] == "POST";

if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));

$errors = array();
$old = array("amount" => "", "pay_date" => "", "method" => "Cash");
$status = 200;

function wholeNumber($value, $min, $max)
{
    return filter_var($value, FILTER_VALIDATE_INT, array("options" => array("min_range" => $min, "max_range" => $max)));
}

function input($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

if ($isPost && !hash_equals($_SESSION["csrf"], input("csrf"))) {
    $status = 403;
    $message = "The form expired. Please reload the page.";
} else if ($isPost && isset($_POST["add_payment"])) {
    $old = array("amount" => input("amount"), "pay_date" => input("pay_date"), "method" => input("method"));
    $due = MONTHLY_FEE - (getPaidByStudent($month)[$userId] ?? 0);
    $amount = wholeNumber($old["amount"], 1, MONTHLY_FEE);
    $date = DateTime::createFromFormat("Y-m-d", $old["pay_date"]);

    if (!in_array($userId, $ids)) $errors["student"] = "Please select a student.";
    if ($amount === false) $errors["amount"] = "Enter a whole amount from 1 to " . MONTHLY_FEE . ".";
    else if ($amount > $due) $errors["amount"] = "Only Tk $due is due for this month.";
    if (!$date || $date->format("Y-m-d") !== $old["pay_date"]) $errors["pay_date"] = "Please enter a valid payment date.";
    if (!in_array($old["method"], array("Cash", "Bank Transfer", "bKash"), true)) $errors["method"] = "Please select a payment method.";

    if (empty($errors)) {
        addPayment($userId, $month, $amount, $old["pay_date"], $old["method"]);
        $message = "Payment saved successfully!";
        $success = true;
        $old = array("amount" => "", "pay_date" => "", "method" => "Cash");
    }
} else if ($isPost && isset($_POST["save_charge"])) {
    if (!in_array($userId, $ids)) $errors["student"] = "Please select a student.";

    $numbers = array();
    foreach (array("laundry", "cleaning", "other") as $field) {
        $numbers[$field] = wholeNumber(input($field), 0, 100000);
        if ($numbers[$field] === false) $errors[$field] = "Enter a whole number from 0 to 100000.";
    }

    if (empty($errors)) {
        $ticked = (array) ($_POST["meal"] ?? array());
        $meals = "";
        for ($i = 0; $i < 90; $i++) $meals .= isset($ticked[$i]) ? "1" : "0";
        saveCharge($userId, $month, $meals, $numbers["laundry"], $numbers["cleaning"], $numbers["other"]);
        $message = "Service charge saved successfully!";
        $success = true;
    }
}

if (!empty($errors)) {
    $status = 400;
    $message = "Please correct the marked fields.";
}
http_response_code($status);

$paid = getPaidByStudent($month);
$payments = getPayments($month);
$charges = getCharges($month);

$totalFee = MONTHLY_FEE * count($students);
$collected = 0;
$mealTotal = 0;
$otherTotal = 0;
$rows = array();

foreach ($students as $s) {
    $c = $charges[$s["id"]] ?? array("meals" => "", "laundry" => 0, "cleaning" => 0, "other" => 0);
    $mealCharge = substr_count($c["meals"], "1") * MEAL_RATE;
    $laundry = $c["laundry"] * LAUNDRY_RATE;
    $cleaning = $c["cleaning"] * CLEANING_RATE;
    $studentPaid = $paid[$s["id"]] ?? 0;

    $rows[] = array(
        "name" => $s["full_name"], "paid" => $studentPaid, "due" => MONTHLY_FEE - $studentPaid,
        "meals" => $mealCharge, "laundry" => $laundry, "cleaning" => $cleaning, "other" => $c["other"],
        "service" => $mealCharge + $laundry + $cleaning + $c["other"]
    );

    $collected += $studentPaid;
    $mealTotal += $mealCharge;
    $otherTotal += $laundry + $cleaning + $c["other"];
}

$outstanding = $totalFee - $collected;
$selected = $charges[$userId] ?? array("meals" => "", "laundry" => 0, "cleaning" => 0, "other" => 0);

if (isset($_POST["save_charge"]) && !empty($errors)) {
    foreach (array("laundry", "cleaning", "other") as $field) $selected[$field] = input($field);
    $ticked = (array) ($_POST["meal"] ?? array());
    $selected["meals"] = "";
    for ($i = 0; $i < 90; $i++) $selected["meals"] .= isset($ticked[$i]) ? "1" : "0";
}

if ($isPost && isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    echo json_encode(array("success" => $success, "message" => $message, "errors" => $errors, "rows" => $rows, "payments" => $payments));
    exit;
}
