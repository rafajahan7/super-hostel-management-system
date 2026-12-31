<?php
define("SESSION_TIMEOUT", 1800); // session lifetime in seconds (1 minute)

function requireRole($role, $isAjax = false)
{
    // not logged in, or wrong role
    if (!isset($_SESSION['role']) || ($role != '' && $_SESSION['role'] != $role)) {
        $url = "index.php?page=login";
    } else {
        $age = time() - $_SESSION['login_time'];
        if ($age <= SESSION_TIMEOUT) {
            return; // session is still valid
        }
        session_unset();
        session_destroy();
        $url = "index.php?page=login&expired=1";
    }

    if ($isAjax) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo json_encode(array("success" => false, "message" => "Please log in again."));
    } else {
        header("Location: " . $url);
    }
    exit;
}