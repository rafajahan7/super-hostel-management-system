<?php
require_once __DIR__ . "/../../config/db.php";

function getAllMealMenus()
{
    global $conn;
    $result = $conn->query("SELECT day, breakfast, lunch, dinner FROM meal_menus ORDER BY id");

    $menus = [];
    while ($row = $result->fetch_assoc()) {
        $menus[] = $row;
    }
    return $menus;
}