
<?php

require_once __DIR__ . "/app/controllers/UserController.php";

if (mysqli_num_rows($users) > 0) {
    echo "Users retrieved successfully!";
} else {
    echo "Connection successful! No users found yet.";
}

?>
