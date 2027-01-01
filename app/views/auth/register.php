
<?php
require_once __DIR__ . "/../../../config/db.php";

$error = "";

$name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$gender = $_POST["gender"] ?? "";
$dob = $_POST["dob"] ?? "";
$address = trim($_POST["address"] ?? "");
$role = $_POST["role"] ?? "";
$password = $_POST["password"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($name == "" || $phone == "" || $address == "" || $dob == "") {
        $error = "Please fill in all fields.";

    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email is not valid.";

    } else if (!in_array($gender, array("Male", "Female", "Other"))) {
        $error = "Please select your gender.";

    } else if ($dob >= date("Y-m-d")) {
        $error = "Date of birth must be in the past.";

   } else if (!in_array($role, array("Student", "Staff", "Accountant"))) {
    $error = "Please select a valid role.";
     

    } else if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";

    } else if ($password != ($_POST["confirm"] ?? "")) {
        $error = "Passwords do not match.";

    } else {

        // Names must be unique because tasks are matched by name
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ? OR full_name = ?"
        );

        mysqli_stmt_bind_param($stmt, "ss", $email, $name);
        mysqli_stmt_execute($stmt);

        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $error = "That email or name is already registered.";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users
                (full_name, email, password, phone, gender, dob, address, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssss",
                $name,
                $email,
                $hash,
                $phone,
                $gender,
                $dob,
                $address,
                $role
            );

            mysqli_stmt_execute($stmt);

            header("Location: index.php?page=login&registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="public/css/registration.css">
</head>

<body>

    <div class="registration-card">

        <div class="brand-panel">
            <h1>SUPER HOSTEL MANAGEMENT</h1>
            <h2>Your Comfort, Our Priority.</h2>
            <p class="desc">A smarter way to manage hostel life.</p>
        </div>

        <div class="form-panel">

            <h2>Create Account</h2>

            <p style="color:red">
                <?php echo htmlspecialchars($error); ?>
            </p>

            <form method="post" action="index.php?page=register">

                <label>Full Name</label>
                <input
                    type="text"
                    name="full_name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                >

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

                <label>Phone</label>
                <input
                    type="text"
                    name="phone"
                    value="<?php echo htmlspecialchars($phone); ?>"
                    required
                >

                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>

                <label>Date of Birth</label>
                <input
                    type="date"
                    name="dob"
                    value="<?php echo htmlspecialchars($dob); ?>"
                    required
                >

                <label>Address</label>
                <textarea name="address" required><?php echo htmlspecialchars($address); ?></textarea>

                <label>Role</label>
<select name="role" required>
    <option value="">Select Role</option>
    <option value="Student">Student</option>
    <option value="Staff">Service Staff</option>
    <option value="Accountant">Accountant</option>
</select>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Confirm Password</label>
                <input type="password" name="confirm" required>

                <div class="button-group">
                    <input type="submit" value="Register">
                </div>

            </form>

            <p>
                <a href="index.php?page=login">
                    Already have an account? Log in
                </a>
            </p>

        </div>
    </div>

</body>
</html>
