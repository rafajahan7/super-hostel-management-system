<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$defaultUser = $_SESSION["user_name"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Complaints | Super Hostel</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #203864;
            padding: 25px 15px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin: 8px 0;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #355a91;
        }

        .main {
            margin-left: 220px;
            padding: 35px;
        }

        h1 { margin-top: 0; }

        .description {
            color: #667085;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #0000000d;
            margin-bottom: 25px;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd3dd;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            background: #203864;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 12px 22px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover { background: #355a91; }

        button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .success {
            background: #dff5e5;
            color: #176b35;
        }

        .error {
            background: #ffe5e5;
            color: #a32121;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e5e9f0;
            text-align: left;
        }

        th {
            background: #203864;
            color: white;
        }

        .status {
            display: inline-block;
            background: #fff0c2;
            color: #825b00;
            padding: 5px 10px;
            border-radius: 15px;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #667085;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar h2 { margin-bottom: 15px; }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Super Hostel</h2>

        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking">Booking</a>
        <a href="index.php?page=meals">Meals</a>
        <a href="index.php?page=user-complaints" class="active">Complaints</a>
    </div>

    <div class="main">

        <h1>My Complaints</h1>

        <p class="description">
            Submit your hostel complaint and check your complaint history.
        </p>

        <div class="card">
            <h2>Submit a Complaint</h2>

            <div
                id="complaintMessage"
                class="message"
                role="status"
                aria-live="polite"
                hidden
            ></div>

            <form
                id="complaintForm"
                method="POST"
                action="index.php?page=user-complaints"
            >

                <div class="form-group">
                    <label for="user_name">Your Name</label>
                    <input
                        type="text"
                        id="user_name"
                        name="user_name"
                        value="<?= htmlspecialchars($defaultUser, ENT_QUOTES, "UTF-8") ?>"
                        placeholder="Enter your name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="complaint_title">Complaint Title</label>
                    <input
                        type="text"
                        id="complaint_title"
                        name="complaint_title"
                        placeholder="Enter complaint title"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="complaint_description">Description</label>
                    <textarea
                        id="complaint_description"
                        name="complaint_description"
                        placeholder="Describe your complaint"
                        required
                    ></textarea>
                </div>

                <button type="submit" id="submitComplaint">
                    Submit Complaint
                </button>

            </form>
        </div>

        <div class="card">
            <h2>Complaint History</h2>

            <div id="complaintHistory">
                <?php if (empty($userComplaints)): ?>

                    <div class="empty">No complaints submitted yet.</div>

                <?php else: ?>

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

                            <tbody>
                                <?php foreach ($userComplaints as $complaint): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($complaint["complaint_title"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= htmlspecialchars($complaint["complaint_description"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= htmlspecialchars($complaint["complaint_date"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                        <td>
                                            <span class="status">
                                                <?= htmlspecialchars($complaint["complaint_status"] ?? "", ENT_QUOTES, "UTF-8") ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("complaintForm");
            const message = document.getElementById("complaintMessage");
            const history = document.getElementById("complaintHistory");
            const submitButton = document.getElementById("submitComplaint");

            function showMessage(text, type) {
                message.textContent = text;
                message.className = "message " + type;
                message.hidden = false;
            }

            function renderHistory(complaints) {
                history.replaceChildren();

                if (!complaints || complaints.length === 0) {
                    const empty = document.createElement("div");
                    empty.className = "empty";
                    empty.textContent = "No complaints submitted yet.";
                    history.appendChild(empty);
                    return;
                }

                const wrapper = document.createElement("div");
                wrapper.className = "table-wrapper";

                const table = document.createElement("table");
                const thead = document.createElement("thead");
                const headerRow = document.createElement("tr");

                ["Title", "Description", "Date", "Status"].forEach(function (heading) {
                    const th = document.createElement("th");
                    th.textContent = heading;
                    headerRow.appendChild(th);
                });

                thead.appendChild(headerRow);

                const tbody = document.createElement("tbody");

                complaints.forEach(function (complaint) {
                    const row = document.createElement("tr");

                    [
                        complaint.complaint_title,
                        complaint.complaint_description,
                        complaint.complaint_date
                    ].forEach(function (value) {
                        const td = document.createElement("td");
                        td.textContent = value ?? "";
                        row.appendChild(td);
                    });

                    const statusCell = document.createElement("td");
                    const status = document.createElement("span");

                    status.className = "status";
                    status.textContent = complaint.complaint_status ?? "";

                    statusCell.appendChild(status);
                    row.appendChild(statusCell);
                    tbody.appendChild(row);
                });

                table.appendChild(thead);
                table.appendChild(tbody);
                wrapper.appendChild(table);
                history.appendChild(wrapper);
            }

            form.addEventListener("submit", async function (event) {
                event.preventDefault();

                message.hidden = true;
                submitButton.disabled = true;
                submitButton.textContent = "Submitting...";

                try {
                    const response = await fetch(
                        "index.php?page=user-complaints&ajax=1",
                        {
                            method: "POST",
                            body: new FormData(form),
                            headers: {
                                "X-Requested-With": "XMLHttpRequest"
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        showMessage(
                            result.message || "Could not submit complaint. Please try again.",
                            "error"
                        );
                        return;
                    }

                    showMessage(result.message, "success");
                    renderHistory(result.data);

                    form.elements["complaint_title"].value = "";
                    form.elements["complaint_description"].value = "";

                } catch (error) {
                    showMessage(
                        "Request failed. Please check your connection and try again.",
                        "error"
                    );
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = "Submit Complaint";
                }
            });
        });
    </script>

</body>
</html>