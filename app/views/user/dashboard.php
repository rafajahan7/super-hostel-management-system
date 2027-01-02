
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Super Hostel</title>
    <link rel="stylesheet" href="public/css/user-dashboard.css">
</head>
<body>

    <div class="sidebar">
        <h2>User Dashboard</h2>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=user-dashboard" class="active">Dashboard</a>
        <a href="index.php?page=booking">Booking</a>
        <a href="index.php?page=meals">Meals</a>
        <a href="index.php?page=user-complaints">Complaints</a>
        <a href="index.php?page=profile">User Profile</a>
        <a href="index.php?page=logout">Logout</a>
    </div>

    <div class="main">

        <div class="page-header">
            <h1>User Dashboard</h1>
            <p>Manage your hostel services from one place.</p>
        </div>

        <div class="welcome">
            <p>SUPER HOSTEL MANAGEMENT SYSTEM</p>
            <h2>Welcome to Super Hostel!</h2>
            <p>
                Manage your bookings, meals, complaints and profile
                using the options below.
            </p>
        </div>

        <div class="section-heading">
            <h2>My Services</h2>
            <p>Choose a service to continue.</p>
        </div>

        <div class="cards">

            <div class="card booking-card">
                <div class="card-icon">
                    <h3>B</h3>
                </div>

                <h2>Booking</h2>
                <p>Book hostel services and check your booking history.</p>

                <a href="index.php?page=booking">Open Booking</a>
            </div>

            <div class="card meals-card">
                <div class="card-icon">
                    <h3>M</h3>
                </div>

                <h2>Meals</h2>
                <p>Explore the weekly meal menu for your hostel.</p>

                <a href="index.php?page=meals">View Meal Menu</a>
            </div>

            <div class="card complaints-card">
                <div class="card-icon">
                    <h3>C</h3>
                </div>

                <h2>Complaints</h2>
                <p>Submit a complaint and review your complaint history.</p>

                <a href="index.php?page=user-complaints">Open Complaints</a>
            </div>

            <div class="card profile-card">
                <div class="card-icon">
                    <h3>P</h3>
                </div>

                <h2>My Profile</h2>
                <p>View and update your personal account information.</p>

                <a href="index.php?page=profile">View Profile</a>
            </div>

        </div>

        <div class="footer">
            <p>Super Hostel Management System</p>
        </div>

    </div>

</body>
</html>
