
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Administrator Dashboard</title>
    <link rel="stylesheet" href="/Super_Hostel/public/css/admin.css">
</head>
<body>

    <nav class="sidebar">
        <h2>Super Hostel</h2>
        <p>ADMIN PANEL</p>

        <a href="/Super_Hostel/index.php?page=admin">Dashboard</a>
        <a href="#users">User Accounts</a>
        <a href="#staff">Staff Members</a>
        <a href="/Super_Hostel/index.php?page=service">Service Management</a>
        <a href="/Super_Hostel/index.php?page=complaints">Complaints and Reports</a>
        <a href="#about">About Hostel</a>
        <a href="/Super_Hostel/index.php?page=profile">My Profile</a>
        <a href="/Super_Hostel/index.php">Visit Homepage</a>
    </nav>

    <div class="main">
        <div class="topbar">
            <div>
                <h2>Administrator Dashboard</h2>
                <p>Manage all your hostel accounts in one place.</p>
            </div>

            <div>
                <h4>Hostel Administrator</h4>
                <small>Administrator Panel</small>
            </div>
        </div>

        <section class="welcome" id="dashboard">
            <div>
                <h1>Welcome, Administrator!</h1>

                <p>
                    Manage user accounts, staff information and
                    hostel services easily from your personalized
                    administrator dashboard.
                </p>

                <a href="#users" class="viewButton">Manage Users</a>
                <a href="#staff" class="viewButton">Manage Staff</a>
            </div>

            <img src="/Super_Hostel/public/images/hostel.jpg"
                 alt="Super Hostel Building"
                 class="image">
        </section>

        <section class="cards">
            
<div class="card1">
    <p>Total Users</p>
    <h2><?php echo $totalUsers; ?></h2>
    <small>Registered hostel users</small>
</div>


            
<div class="card1">
    <p>Total Staff</p>
    <h2><?php echo $totalStaff; ?></h2>
    <small>Registered staff members</small>
</div>


            
<div class="card1">
    <p>Active Accounts</p>
    <h2><?php echo $totalActiveUsers; ?></h2>
    <small>Currently active accounts</small>
</div>

</section>
        
<section class="management" id="users">
    <div class="heading">
        <div>
            <h2>User Account Management</h2>
            <p>View and manage registered user information.</p>
        </div>

        <a href="registration.html" class="add">Add User</a>
    </div>

    <div class="table-container">
        <table>
            <tr>
    <th>User ID</th>
    <th>User Name</th>
    <th>Email</th>
    <th>User Type</th>
    <th>Account Status</th>
</tr>

            <?php if (mysqli_num_rows($users) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($users)) { ?>

                    <tr>
                        <td>
    <span class="status <?php echo strtolower($row['account_status']); ?>">
        <?php echo htmlspecialchars($row['account_status']); ?>
    </span>
</td>

                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['role']); ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No users registered yet.</td>
                </tr>

            <?php } ?>

        </table>
    </div>
</section>


        <section class="management" id="staff">

            <div class="heading">
                <div>
                    <h2>Staff Account Management</h2>
                    <p>View staff members and their assigned roles.</p>
                </div>
                <a href="#staff" class="add">Add Staff</a>
            </div>

            <div>
                
<table>
    <tr>
        <th>Staff ID</th>
        <th>Staff Name</th>
        <th>Assigned Role</th>
        <th>Account Status</th>
    </tr>

    <?php if (mysqli_num_rows($staff) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($staff)) { ?>

            <tr>
                <td><?php echo $row['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($row['full_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['role']); ?>
                </td>

                <td>
                   <span class="status <?php echo strtolower($row['account_status']); ?>">
    <?php echo htmlspecialchars($row['account_status']); ?>
</span>
                </td>
            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="4">No staff members registered yet.</td>
        </tr>

    <?php } ?>

</table>

            </div>

        </section>

        <section class="management">
            <div class="heading">
                <div>
                    <h2>Hostel Administration</h2>
                    <p>Quick access to other administrative responsibilities.</p>
                </div>
            </div>

            <div class="quickLinks">

                <div class="quickCard">
                    <h3>Service Management</h3>
                    <p> Manage hostel services such as room cleaning,
                        food and laundry.</p>
                    <a href="/Super_Hostel/index.php?page=service"
                       class="viewButton">
                        Manage Services
                    </a>
                </div>

                <div class="quickCard">
                    <h3>Complaints and Reports</h3>
                    <p>Review complaints and monitor hostel 
                        service issues.</p>
                    <a href="/Super_Hostel/index.php?page=complaints"
                       class="viewButton">
                        View Complaints
                    </a>
                </div>

            </div>

        </section>

        <section class="about" id="about">
            <h2>About Super Hostel</h2>
            <p>The Super Hostel Management System is designed
                to organize user accounts, staff information,
                hostel services and complaints in one place.
                It helps the hostel administrator manage daily
                operations more efficiently.</p>
        </section>

        <footer>
            <p>Super Hostel Management System</p>
            <small>Administrator Dashboard</small>
        </footer>

    </div>

</body>
</html>
