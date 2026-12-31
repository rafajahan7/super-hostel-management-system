<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Status Updates</title>
    <link rel="stylesheet" href="public/css/update-status.css">
</head>
<body>
    <div class="sidebar">
        <h2>Super Hostel</h2>
        <p>staff PANEL</p>

        <a href="index.php?page=staff">Assigned Task Management</a>
        <a href="index.php?page=staff_status" class="active">Service Status Updates</a>
        <a href="index.php?page=staff_complaints">Complaint Handling</a>
        <a href="index.php?page=profile">My Profile</a>
        <a href="index.php">Visit Homepage</a>
        <a href="index.php?page=logout">Log out</a>
    </div>

    <div class="main">
        <div class="heading">
            <div>
                <h1>Service Status Updates</h1>
                <p>Update the progress of your assigned hostel services. Session ends in <b id="sec"><?php echo $remaining; ?></b> seconds.</p>
            </div>
            <div class="role">Service Staff</div>
        </div>

        <div class="subtitle">
            <div class="sub-text">
                <h2>Super Hostel Management</h2>
                <p>Manage your daily hostel services easily. Update cleaning progress, laundry collection status and meal availability from your staff dashboard.</p>
            </div>
            <div class="image">
                <img src="public/images/hostel.png" alt="Hostel Building">
            </div>
        </div>

        <div class="summery">
            <div class="summary-panal">
                <p>Total Services</p>
                <h2><?php echo sprintf("%02d", count($tasks)); ?></h2>
            </div>
            <div class="summary-panal">
                <p>In Progress</p>
                <h2><?php echo sprintf("%02d", $progress); ?></h2>
            </div>
            <div class="summary-panal">
                <p>Completed Services</p>
                <h2><?php echo sprintf("%02d", $completed); ?></h2>
            </div>
        </div>

        <div class="section">
            <div>
                <h2>Service Status Management</h2>
                <p>View and update your assigned service status.</p>
            </div>
        </div>

        <p id="msg"></p>

        <div class="table">
            <table>
                <tr>
                    <th>Service Name</th>
                    <th>Location</th>
                    <th>Current Status</th>
                    <th>Update Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($tasks as $t) { $id = (int) $t['id']; ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['task_name']); ?></td>
                    <td><?php echo htmlspecialchars($t['location'] ?? '-'); ?></td>
                    <td><span class="<?php echo badge($t['task_status']); ?>"><?php echo htmlspecialchars($t['task_status']); ?></span></td>
                    <td>
                        <select id="status<?php echo $id; ?>">
                            <?php foreach ($taskStatuses as $st) { ?>
                                <option <?php if ($st == $t['task_status']) echo "selected"; ?>><?php echo $st; ?></option>
                            <?php } ?>
                        </select>
                    </td>
                    <td><button class="update-btn" onclick="save('task', <?php echo $id; ?>, document.getElementById('status<?php echo $id; ?>').value)">Update</button></td>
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