<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Handling</title>
    <link rel="stylesheet" href="public/css/complaint.css">
</head>
<body>
    <div class="sidebar">
        <h2>Super Hostel</h2>
        <p>staff PANEL</p>

        <a href="index.php?page=staff">Assigned Task Management</a>
        <a href="index.php?page=staff_status">Service Status Updates</a>
        <a href="index.php?page=staff_complaints" class="active">Complaint Handling</a>
        <a href="index.php?page=profile">My Profile</a>
        <a href="index.php">Visit Homepage</a>
        <a href="index.php?page=logout">Log out</a>
    </div>

    <div class="main">
        <div class="heading">
            <div>
                <h1>Complaint Handling</h1>
                <p>View and manage your assigned hostel complaints. Session ends in <b id="sec"><?php echo $remaining; ?></b> seconds.</p>
            </div>
            <div class="role">Service Staff</div>
        </div>

        <div class="subtitle">
            <div class="sub-text">
                <h2>Super Hostel Management</h2>
                <p>Handle hostel complaints easily. View assigned complaints, add progress notes and mark complaints as resolved when the issues are addressed.</p>
            </div>
            <div class="image">
                <img src="public/images/hostel.png" alt="Hostel Building">
            </div>
        </div>

        <div class="summery">
            <div class="summary-panal">
                <p>Total Complaints</p>
                <h2><?php echo sprintf("%02d", count($complaints)); ?></h2>
            </div>
            <div class="summary-panal">
                <p>Pending Complaints</p>
                <h2><?php echo sprintf("%02d", $pending); ?></h2>
            </div>
            <div class="summary-panal">
                <p>Resolved Complaints</p>
                <h2><?php echo sprintf("%02d", $resolved); ?></h2>
            </div>
        </div>

        <div class="section">
            <div>
                <h2>Assigned Complaints</h2>
                <p>View complaints and update their progress.</p>
            </div>
        </div>

        <p id="msg"></p>

        <div class="table">
            <table>
                <tr>
                    <th>Complaint Details</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Progress Notes</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($complaints as $c) {
                    $id = (int) $c['id'];
                    $done = $c['complaint_status'] == 'Resolved'; ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['complaint_title']); ?></td>
                    <td><?php echo htmlspecialchars($c['location'] ?? '-'); ?></td>
                    <td><span class="<?php echo badge($c['complaint_status']); ?>"><?php echo htmlspecialchars($c['complaint_status']); ?></span></td>
                    <td>
                        <textarea class="complaint-note" id="note<?php echo $id; ?>" placeholder="<?php echo $done ? 'Complaint resolved' : 'Add progress note'; ?>" onchange="saveComplaint('note', <?php echo $id; ?>)" <?php if ($done) echo "readonly"; ?>><?php echo htmlspecialchars($c['progress_note'] ?? ''); ?></textarea>
                    </td>
                    <td>
                        <?php if ($done) { ?>
                            <button class="resolve-btn" disabled>Resolved</button>
                        <?php } else { ?>
                            <button class="resolve-btn" onclick="saveComplaint('resolve', <?php echo $id; ?>)">Mark Resolved</button>
                        <?php } ?>
                    </td>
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