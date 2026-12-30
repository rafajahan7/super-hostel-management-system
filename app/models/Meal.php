<?php

require_once __DIR__ . "/../../config/db.php";

function getAllMealMenus()
{
    global $conn;

    $sql = "SELECT day, breakfast, lunch, dinner FROM meal_menus";
    $result = mysqli_query($conn, $sql);

    $menus = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $menus[] = $row;
        }
    }

    return $menus;
}