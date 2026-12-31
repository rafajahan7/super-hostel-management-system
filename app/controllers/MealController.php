<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/auth.php";
requireRole("", isset($_GET["ajax"]));

require_once __DIR__ . "/../models/Meal.php";
$mealMenus = getAllMealMenus();

if (isset($_GET["ajax"])) {
    header("Content-Type: application/json");
    echo json_encode(["success" => true, "data" => $mealMenus]);
    exit;
}