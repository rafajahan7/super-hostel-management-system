<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Task Management</title>
    <link rel="stylesheet" href="public/css/assigned-task.css">
</head>
<body>
    <div class="sidebar">
        <h2>Super Hostel</h2>
        <p>staff PANEL</p>

        <a href="index.php?page=staff" class="active">Assigned Task Management</a>
        <a href="index.php?page=staff_status">Service Status Updates</a>
        <a href="index.php?page=staff_complaints">Complaint Handling</a>
        <a href="index.php?page=profile">My Profile</a>
        <a href="index.php">Visit Homepage</a>
        <a href="index.php?page=logout">Log out</a>
    </div>

    <div class="main">
        <div class="heading">
            <div>
                <h1>Assigned Task Management</h1>
                <p>View and manage your assigned hostel tasks. Session ends in <b id="sec"><?php echo $remaining; ?></b> seconds.</p>
            </div>
            <div class="role">Service Staff</div>
        </div>

        <div class="subtitle">
            <div class="sub-text">
                <h2>Super Hostel Management</h2>
                <p>Manage your daily hostel duties easily.View assigned cleaning jobs, laundry order and kitchen duties from your staff dashboard.</p>
            </div>
            <div class="image">
                <img src="public/images/hostel.png" alt="Hostel Building">
            </div>
        </div>

        <div class="summery">
            <div class="summary-panal">
                <p>Total Assigned Tasks</p>
                <h2><?php echo sprintf("%02d", count($tasks)); ?></h2>
            </div>
            <div class="summary-panal">
                <p>Pending Tasks</p>
                <h2><?php echo sprintf("%02d", $pending); ?></h2>
            </div>
            <div class="summary-panal">
                <p>Completed Tasks</p>
                <h2><?php echo sprintf("%02d", $completed); ?></h2>
            </div>
        </div>

        <div class="section">
            <div>
                <h2>Assigned Task Management</h2>
                <p>View all tasks assigned to you.</p>
            </div>
        </div>

        <p id="msg"></p>

        <div class="table">
            <table>
                <tr>
                    <th>Task Name</th>
                    <th>Location</th>
                    <th>Assigned Date</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($tasks as $t) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['task_name']); ?></td>
                    <td><?php echo htmlspecialchars($t['location'] ?? '-'); ?></td>
                    <td><?php echo date("d-m-Y", strtotime($t['assigned_date'])); ?></td>
                    <td><span class="<?php echo badge($t['task_status']); ?>"><?php echo htmlspecialchars($t['task_status']); ?></span></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <script src="public/js/staff.js"></script>
    <script>
        let s = <?php echo $remaining; ?>;
        const timer = setInterval(function () {
            s--;
            if (s <= 0) {
                clearInterval(timer);
                document.getElementById("sec").textContent = 0;
                document.getElementById("msg").textContent =
                    "Session time is over. Refresh the page (F5) to see what happens.";
            } else {
                document.getElementById("sec").textContent = s;
            }
        }, 1000);
    </script>
</body>
</html>