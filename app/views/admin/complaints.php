
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Monitoring and Reports</title>
    <link rel="stylesheet" href="public/css/complaints.css">
</head>
<body>

<nav class="sidebar">
    <h2>Super Hostel</h2>
    <p>ADMIN PANEL</p>

    <a href="index.php?page=admin">Dashboard</a>
    <a href="index.php?page=admin#users">Users</a>
    <a href="index.php?page=admin#staff">Staff Members</a>
    <a href="index.php?page=service">Service Management</a>
    <a href="index.php?page=complaints">Complaints and Reports</a>
    <a href="index.php?page=admin#about">About Hostel</a>
    <a href="index.php?page=profile">My Profile</a>
    <a href="index.php">Visit Homepage</a>
    <a href="index.php?page=logout">Log out</a>
</nav>

<div class="main">

    <div class="topbar">
        <div>
            <h2>Complaint Monitoring and Reports</h2>
            <p>Monitor complaints and review hostel service reports.</p>
        </div>

        <div class="admin">
            <h4>Administrator</h4>
        </div>
    </div>

    <section class="welcome" id="dashboard">
        <div>
            <h1>Complaint and Report Management</h1>
            <p>Review student complaints, assign unresolved issues
                and monitor hostel service performance.</p>

            <a href="#complaints" class="viewButton">View Complaints</a>
            <a href="#reports" class="viewButton">View Reports</a>
        </div>

        <img src="public/images/hostel.jpg" alt="Hostel" class="image">
    </section>

    <section class="cards">

        <div class="card1">
            <p>Total Complaints</p>
            <h2 id="totalComplaints"><?php echo $totalComplaints; ?></h2>
            <small>Registered complaints</small>
        </div>

        <div class="card1">
            <p>Unresolved Issues</p>
            <h2 id="unresolvedComplaints"><?php echo $unresolvedComplaints; ?></h2>
            <small>Issues waiting for action</small>
        </div>

        <div class="card1">
            <p>Resolved Complaints</p>
            <h2 id="resolvedComplaints"><?php echo $resolvedComplaints; ?></h2>
            <small>Completed complaints</small>
        </div>

    </section>

    <section class="management" id="complaints">

        <div class="heading">
            <div>
                <h2>User Complaint Management</h2>
                <p>View complaints submitted by hostel students.</p>
            </div>
        </div>

        <details>
            <summary class="add">Add Complaint Information</summary>

            <form id="complaintForm">

                <label>User Name</label>
                <input type="text" name="user_name" required>

                <label>Complaint Title</label>
                <input type="text" name="complaint_title" required>

                <label>Complaint Description</label>
                <textarea name="complaint_description" required></textarea>

                <button type="submit">Add Complaint</button>

            </form>
        </details>

        <p id="complaintMessage"></p>

        <?php if (isset($_COOKIE["last_complaint_action"])) { ?>
            <small>
                Last action:
                <?php
                echo ($_COOKIE["last_complaint_action"] == "added")
                    ? "Complaint added"
                    : "Complaint assigned";
                ?>
            </small>
        <?php } ?>

        <table id="complaintTable">
            <tr>
                <th>Complaint ID</th>
                <th>User Name</th>
                <th>Complaint</th>
                <th>Priority</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($complaints) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($complaints)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['complaint_title']); ?></td>
                        <td>Not Set</td>
                        <td>
                            <span class="status <?php echo ($row['complaint_status'] == 'Resolved') ? 'active' : 'inactive'; ?>">
                                <?php echo htmlspecialchars($row['complaint_status']); ?>
                            </span>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr id="noComplaints">
                    <td colspan="5">No complaints submitted yet.</td>
                </tr>

            <?php } ?>

        </table>

    </section>

    <section class="management" id="assignment">

        <div class="heading">
            <div>
                <h2>Unresolved Issue Assignment</h2>
                <p>Assign unresolved complaints to hostel staff members.</p>
            </div>
        </div>

        <table id="unresolvedTable">
            <tr>
                <th>Issue ID</th>
                <th>Issue Description</th>
                <th>Priority</th>
                <th>Assigned Staff</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($unresolvedComplaintList) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($unresolvedComplaintList)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['complaint_title']); ?></td>

                        <td>Not Set</td>

                        <td>
                            <?php echo htmlspecialchars($row['assigned_staff'] ?? 'Not Assigned'); ?>
                        </td>

                        <td>
                            <span class="status inactive">
                                <?php echo htmlspecialchars($row['complaint_status']); ?>
                            </span>
                        </td>

                        <td>
                            <form method="POST" action="index.php?page=complaints">

                                <input type="hidden" name="complaint_id"
                                       value="<?php echo $row['id']; ?>">

                                <select name="assigned_staff" required>
                                    <option value="">Select Staff</option>

                                    <?php
                                    mysqli_data_seek($staffMembers, 0);

                                    while ($staff = mysqli_fetch_assoc($staffMembers)) {
                                    ?>

                                        <option
                                            value="<?php echo htmlspecialchars($staff['full_name']); ?>"
                                            <?php echo (($row['assigned_staff'] ?? '') == $staff['full_name']) ? 'selected' : ''; ?>>

                                            <?php echo htmlspecialchars($staff['full_name']); ?>

                                        </option>

                                    <?php } ?>

                                </select>

                                <button type="submit" name="assign_complaint">
                                    Assign
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr id="noUnresolved">
                    <td colspan="6">No unresolved issues available.</td>
                </tr>

            <?php } ?>

        </table>

        <?php
        if (isset($_SESSION["assignment_message"])) {
            echo "<p>" . htmlspecialchars($_SESSION["assignment_message"]) . "</p>";
            unset($_SESSION["assignment_message"]);
        }
        ?>

    </section>

    <section class="management" id="reports">

        <div class="heading">
            <div>
                <h2>Service Request Summary</h2>
                <p>View a summary of hostel service requests.</p>
            </div>
        </div>

        <table>
            <tr>
                <th>Service Type</th>
                <th>Total Requests</th>
                <th>Completed Requests</th>
                <th>Pending Requests</th>
            </tr>

            <tr>
                <td>Cleaning Service</td>
                <td>20</td>
                <td>15</td>
                <td>5</td>
            </tr>

            <tr>
                <td>Laundry Service</td>
                <td>18</td>
                <td>12</td>
                <td>6</td>
            </tr>

            <tr>
                <td>Meal Service</td>
                <td>25</td>
                <td>22</td>
                <td>3</td>
            </tr>
        </table>

    </section>

    <section class="about" id="about">
        <h2>About Complaint Monitoring</h2>
        <p>This section helps the administrator monitor user
            complaints, assign unresolved issues and review hostel
            service requests and task completion reports.</p>
    </section>

    <footer>
        <p>© 2026 Super Hostel Management System</p>
        <p>Hostel Administrator Panel</p>
    </footer>

</div>

<template id="staffOptions">
    <option value="">Select Staff</option>

    <?php
    mysqli_data_seek($staffMembers, 0);

    while ($staff = mysqli_fetch_assoc($staffMembers)) {
    ?>
        <option value="<?php echo htmlspecialchars($staff['full_name']); ?>">
            <?php echo htmlspecialchars($staff['full_name']); ?>
        </option>
    <?php } ?>
</template>

<script>

document.getElementById("complaintForm").addEventListener("submit", function(e) {

    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    formData.append("add_complaint", "1");

    fetch("index.php?page=complaints", {
        method: "POST",
        body: formData
    })

    .then(response => response.json())

    .then(data => {

        const message = document.getElementById("complaintMessage");
        message.textContent = data.message;

        if (data.success) {

            const userName = formData.get("user_name");
            const title = formData.get("complaint_title");

            const complaintTable = document.getElementById("complaintTable");
            const unresolvedTable = document.getElementById("unresolvedTable");

            const noComplaints = document.getElementById("noComplaints");
            const noUnresolved = document.getElementById("noUnresolved");

            if (noComplaints) noComplaints.remove();
            if (noUnresolved) noUnresolved.remove();

            const row = complaintTable.insertRow(1);

            [data.id, userName, title, "Not Set", "Pending"].forEach((value, index) => {

                const cell = row.insertCell();

                if (index === 4) {
                    const status = document.createElement("span");
                    status.className = "status inactive";
                    status.textContent = value;
                    cell.appendChild(status);
                } else {
                    cell.textContent = value;
                }

            });
const unresolvedRow = unresolvedTable.insertRow(1);

[data.id, title, "Not Set", "Not Assigned", "Pending"].forEach((value, index) => {

    const cell = unresolvedRow.insertCell();

    if (index === 4) {
        const status = document.createElement("span");
        status.className = "status inactive";
        status.textContent = value;
        cell.appendChild(status);
    } else {
        cell.textContent = value;
    }

});

// Create assignment form for the new complaint
const actionCell = unresolvedRow.insertCell();

const assignForm = document.createElement("form");
assignForm.method = "POST";
assignForm.action = "index.php?page=complaints";

const complaintId = document.createElement("input");
complaintId.type = "hidden";
complaintId.name = "complaint_id";
complaintId.value = data.id;

const staffSelect = document.createElement("select");
staffSelect.name = "assigned_staff";
staffSelect.required = true;
staffSelect.appendChild(
    document.getElementById("staffOptions").content.cloneNode(true)
);

const assignButton = document.createElement("button");
assignButton.type = "submit";
assignButton.name = "assign_complaint";
assignButton.textContent = "Assign";

assignForm.appendChild(complaintId);
assignForm.appendChild(staffSelect);
assignForm.appendChild(assignButton);

actionCell.appendChild(assignForm);

           
            document.getElementById("totalComplaints").textContent =
                Number(document.getElementById("totalComplaints").textContent) + 1;

            document.getElementById("unresolvedComplaints").textContent =
                Number(document.getElementById("unresolvedComplaints").textContent) + 1;

            form.reset();

        }

    })

    .catch(error => {
        document.getElementById("complaintMessage").textContent =
            "Something went wrong. Please try again.";
    });

});

</script>

</body>
</html>
