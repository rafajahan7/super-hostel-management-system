
<?php
require_once __DIR__ . "/../../../config/db.php";

$id = $_SESSION["user_id"] ?? 0;
$error = "";
$success = "";

function findUser($conn, $id)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

$user = findUser($conn, $id);

if (!$user) {
    exit("User not found. Please log in again.");
}

function show($user, $key)
{
    return htmlspecialchars((string)($user[$key] ?? ""), ENT_QUOTES, "UTF-8");
}

// Edit profile
if (isset($_POST["save_profile"])) {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $address = trim($_POST["address"] ?? "");

    $allowedGenders = array("Male", "Female", "Other");

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id FROM users
         WHERE (email = ? OR full_name = ?) AND id != ?"
    );
    mysqli_stmt_bind_param($stmt, "ssi", $email, $name, $id);
    mysqli_stmt_execute($stmt);
    $taken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (
        $name == "" || $email == "" || $phone == "" ||
        $address == "" || $gender == "" || $dob == ""
    ) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email is not valid.";
    } elseif (!in_array($gender, $allowedGenders, true)) {
        $error = "Please select a valid gender.";
    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) ||
        $dob >= date("Y-m-d") ||
        !checkdate(
            (int)substr($dob, 5, 2),
            (int)substr($dob, 8, 2),
            (int)substr($dob, 0, 4)
        )
    ) {
        $error = "Date of birth must be in the past.";
    } elseif ($taken) {
        $error = "That email or name is already used.";
    } else {
        $oldName = $user["full_name"];

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users
             SET full_name = ?, email = ?, phone = ?,
                 gender = ?, dob = ?, address = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $name,
            $email,
            $phone,
            $gender,
            $dob,
            $address,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            // Keep staff assignments linked after a name change.
            if ($user["role"] == "Staff" && $oldName != $name) {
                foreach (
                    array("staff_tasks", "complaints", "cleaning_schedules")
                    as $table
                ) {
                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE `$table` SET assigned_staff = ?
                         WHERE assigned_staff = ?"
                    );
                    mysqli_stmt_bind_param($stmt, "ss", $name, $oldName);
                    mysqli_stmt_execute($stmt);
                }
            }

            $_SESSION["name"] = $name;
            $success = "Profile updated successfully.";
            $user = findUser($conn, $id);
        } else {
            $error = "Unable to update profile. Please try again.";
        }
    }
}

// Change password
if (isset($_POST["change_password"])) {
    $oldPassword = $_POST["old_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!password_verify($oldPassword, $user["password"])) {
        $error = "Current password is wrong.";
    } elseif (strlen($newPassword) < 8) {
        $error = "New password must be at least 8 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New passwords do not match.";
    } else {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users SET password = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "si", $hash, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Password changed successfully.";
            $user = findUser($conn, $id);
        } else {
            $error = "Unable to change password. Please try again.";
        }
    }
}

$home = "index.php";

if ($user["role"] == "Staff") {
    $home = "index.php?page=staff";
} elseif ($user["role"] == "Admin") {
    $home = "index.php?page=admin";
}

// Preserve submitted profile values when validation fails.
$formUser = $user;

if (isset($_POST["save_profile"]) && $error != "") {
    $formUser["full_name"] = trim($_POST["full_name"] ?? "");
    $formUser["email"] = trim($_POST["email"] ?? "");
    $formUser["phone"] = trim($_POST["phone"] ?? "");
    $formUser["gender"] = $_POST["gender"] ?? "";
    $formUser["dob"] = $_POST["dob"] ?? "";
    $formUser["address"] = trim($_POST["address"] ?? "");
}

$initial = strtoupper(substr(trim($user["full_name"] ?? "U"), 0, 1));

if ($initial == "") {
    $initial = "U";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | Super Hostel</title>

    <link rel="stylesheet" href="public/css/profile.css">
</head>

<body>
    <div class="main">

        <h1>User Profile</h1>
        <p class="page-description">
            View and manage your personal account information.
        </p>

        <div class="top-links">
            <a href="<?php echo htmlspecialchars($home, ENT_QUOTES, 'UTF-8'); ?>">
                Back to Home Page
            </a>
            <span>|</span>
            <a href="index.php?page=user-dashboard">
                User Dashboard
            </a>
            <span>|</span>
            <a href="index.php?page=logout">Log out</a>
        </div>

        <?php if ($user["role"] == "user") { ?>
            <div class="top-links user-links">
                <a href="index.php?page=booking">Booking</a>
                <span>|</span>
                <a href="index.php?page=meals">Meals</a>
                <span>|</span>
                <a href="index.php?page=user-complaints">Complaints</a>
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="message error-message">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <?php if ($success != "") { ?>
            <div class="message success-message">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <div class="subtitle">
            <div class="sub-text">
                <h2>Super Hostel Management</h2>
                <p>
                    Your profile helps us provide better and<br>
                    more personalized hostel services.
                </p>
            </div>

            <div class="image">
                <img src="public/images/hostel.png" alt="Hostel Building">
            </div>
        </div>

        <div class="profile-section">

            <!-- Profile information card -->
            <div class="profile">

                <div class="avatar">
                    <h2><?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>

                <h2 class="user-name">
                    <?php echo show($user, "full_name"); ?>
                </h2>

                <p class="role">
                    <?php echo show($user, "role"); ?>
                </p>

                <hr>

                <h3>Profile Information</h3>

                <div class="info-row">
                    <label>Full Name:</label>
                    <span><?php echo show($user, "full_name"); ?></span>
                </div>

                <div class="info-row">
                    <label>Email:</label>
                    <span><?php echo show($user, "email"); ?></span>
                </div>

                <div class="info-row">
                    <label>Phone:</label>
                    <span><?php echo show($user, "phone"); ?></span>
                </div>

                <div class="info-row">
                    <label>Gender:</label>
                    <span><?php echo show($user, "gender"); ?></span>
                </div>

                <div class="info-row">
                    <label>Date of Birth:</label>
                    <span><?php echo show($user, "dob"); ?></span>
                </div>

                <div class="info-row">
                    <label>Address:</label>
                    <span><?php echo show($user, "address"); ?></span>
                </div>

            </div>

            <!-- Edit profile form -->
            <div class="right-column">

                <div class="editprofile">
                    <h2>Edit Profile Information</h2>
                    <p>Update your personal details.</p>

                    <form action="index.php?page=profile" method="post">

                        <label for="fullname">Full Name:</label>
                        <input
                            type="text"
                            id="fullname"
                            name="full_name"
                            value="<?php echo show($formUser, "full_name"); ?>"
                            required
                        >

                        <label for="email">Email:</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo show($formUser, "email"); ?>"
                            required
                        >

                        <label for="phone">Phone:</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="<?php echo show($formUser, "phone"); ?>"
                            required
                        >

                        <label class="field-label">Gender:</label>
                        <div class="gender-options">
                            <?php foreach (array("Male", "Female", "Other") as $g) { ?>
                                <label class="radio-label">
                                    <input
                                        type="radio"
                                        name="gender"
                                        value="<?php echo $g; ?>"
                                        <?php echo (($formUser["gender"] ?? "") == $g) ? "checked" : ""; ?>
                                        required
                                    >
                                    <?php echo $g; ?>
                                </label>
                            <?php } ?>
                        </div>

                        <label for="dob">Date of Birth:</label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?php echo show($formUser, "dob"); ?>"
                            required
                        >

                        <label for="address">Address:</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="4"
                            required
                        ><?php echo show($formUser, "address"); ?></textarea>

                        <div class="form-actions">
                            <input type="submit" name="save_profile" value="Save Changes">
                            <input type="reset" value="Reset">
                        </div>

                    </form>
                </div>

                <!-- Change password form -->
                <div class="editprofile password-section">
                    <h2>Change Password</h2>
                    <p>Choose a new password for your account.</p>

                    <form action="index.php?page=profile" method="post">

                        <label for="old_password">Current Password:</label>
                        <input
                            type="password"
                            id="old_password"
                            name="old_password"
                            autocomplete="current-password"
                            required
                        >

                        <label for="new_password">New Password:</label>
                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <label for="confirm_password">Confirm New Password:</label>
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <div class="form-actions">
                            <input type="submit" name="change_password" value="Change Password">
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
