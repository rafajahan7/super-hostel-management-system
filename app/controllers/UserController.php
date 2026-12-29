
<?php

require_once __DIR__ . "/../models/User.php";


$users = getAllUsers();

$totalUsers = mysqli_num_rows($users);
$totalStaff = getTotalStaff();
$totalActiveUsers = getActiveUsers();
$staff = getAllStaff();
$users = getAllUsers();
$message = "";

if (isset($_POST['add_user'])) {

    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    if (addUser($fullName, $email, $password, $phone, $gender, $dob, $address, $role)) {
        $message = "User added successfully!";
        $users = getAllUsers();
        $totalUsers = mysqli_num_rows($users);
        $totalStaff = getTotalStaff();
        $totalActiveUsers = getActiveUsers();
        $staff = getAllStaff();
    } else {
        $message = "Unable to add user. Email may already exist.";
    }
}

?>
