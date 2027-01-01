<?php
require_once __DIR__ . "/../../../config/db.php";

$error = "";
$email = $_COOKIE["remember_email"] ?? "";
if (isset($_GET["expired"])) $error = "Your session expired. Please log in again.";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
   
    $roles = array("administrator" => "Admin", "user" => "Student", "staff" => "Staff", "accountant" => "Accountant");
    $role = $roles[$_POST["role"] ?? ""] ?? "";

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ? AND account_status = 'Active'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && $row["role"] == $role && password_verify($password, $row["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["name"] = $row["full_name"];
        $_SESSION["role"] = $row["role"];
        $_SESSION["login_time"] = time();

        if (isset($_POST["remember"])) setcookie("remember_email", $email, time() + 60 * 60 * 24 * 30);
        else setcookie("remember_email", "", time() - 3600);

        if ($role == "Staff") header("Location: index.php?page=staff");
        else if ($role == "Admin") header("Location: index.php?page=admin");
        else if ($role == "Accountant") header("Location: index.php?page=accountant");
        else header("Location: index.php?page=profile");
        exit;
    }
    $error = "Wrong email, password or role";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/login.css">
    <title>Login Form</title>
</head>
<body>
    <div class="login-card">
        <div class="brand-panel">
            <h1>SUPER HOSTEL MANAGEMENT </h1>
            <h2>Your Comfort, Our Priority.</h2>
            <p class="desc">A smarter way to manage hostel life.</p>
            <div class="features">
                <p class="feature-item">Smart Living</p>
                <p class="feature-item">Quality Services</p>
                <p class="feature-item">Secure Accommodation</p>
            </div>
        </div>

        <div class="form-panel">
            <h2>Welcome back</h2>
            <p class="subtitle">Please login to your account</p>
            <?php if ($error != "") { echo "<p style='color:red'>" . $error . "</p>"; } ?>

            <form id="loginForm" method="post" action="index.php?page=login">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <label for="role">Select Role</label>
                <select id="role" name="role" required>
                    <option value="">Choose your role</option>
                    <option value="administrator">Administrator</option>
                    <option value="user">User</option>
                    <option value="staff">Staff</option>
                    <option value="accountant">Accountant</option>
                </select>

                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember Me</label>
                    </div>
                    <a href="admin/passwordreset.html">Forgot Password?</a>
                </div>

                <input type="submit" value="Login">
                <input type="reset" value="Reset">

                <p class="signup">
                    Don't have an account?
                    <a href="index.php?page=register">Create Account</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>