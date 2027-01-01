
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Complaints</title>
    <link rel="stylesheet" href="public/css/user-complaints.css">
</head>
<body>
    <div class="sidebar">
        <h2>User Dashboard</h2>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking">Booking</a>
        <a href="index.php?page=meals">Meals</a>
        <a href="index.php?page=user-complaints" class="active">Complaints</a>
        <a href="index.php?page=profile">User Profile</a>
        <a href="index.php?page=logout">Logout</a>
    </div>

    <div class="main">
        <h1>My Complaints</h1>

        <div class="card">
            <h2>Submit a Complaint</h2>
            <div id="complaintMessage" class="message" hidden></div>

            <form id="complaintForm" novalidate>
                <label>Your Name</label>
                <input type="text" value="<?= htmlspecialchars($userName) ?>" readonly>

                <label for="complaint_title">Complaint Title</label>
                <input type="text" id="complaint_title" name="complaint_title" maxlength="150">

                <label for="complaint_description">Description</label>
                <textarea id="complaint_description" name="complaint_description"></textarea>

                <button type="submit" id="submitComplaint">Submit Complaint</button>
            </form>
        </div>

        <div class="card">
            <h2>Complaint History</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="complaintHistory">
                        <?php foreach ($userComplaints as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c["complaint_title"] ?? "") ?></td>
                                <td><?= htmlspecialchars($c["complaint_description"] ?? "") ?></td>
                                <td><?= htmlspecialchars($c["complaint_date"] ?? "") ?></td>
                                <td><?= htmlspecialchars($c["complaint_status"] ?? "") ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($userComplaints)): ?>
                            <tr>
                                <td colspan="4">No complaints submitted yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="public/js/user-complaint.js"></script>
</body>
</html>
