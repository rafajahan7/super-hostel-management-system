<?php

require_once __DIR__ . "/../models/Meal.php";

if (
    isset($_GET["ajax"]) &&
    $_GET["ajax"] === "1"
) {
    header("Content-Type: application/json; charset=utf-8");

    $mealMenus = getAllMealMenus();

    echo json_encode([
        "success" => true,
        "data" => $mealMenus
    ]);

    exit;
}

$mealMenus = getAllMealMenus();
$totalMealDays = count($mealMenus);

?>