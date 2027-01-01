
<?php
require_once __DIR__ . "/../../config/db.php";

function getAllMealMenus()
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT day, breakfast, lunch, dinner
         FROM meal_menus
         ORDER BY id"
    );

    $stmt->execute();
    $result = $stmt->get_result();

    $menus = [];

    while ($row = $result->fetch_assoc()) {
        $menus[] = $row;
    }

    return $menus;
}
