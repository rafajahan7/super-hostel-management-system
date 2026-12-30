<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Meal Menu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 204px;
            height: 100vh;
            padding: 25px 15px;
            background: #172b4d;
        }

        .sidebar h2 {
            margin: 0 0 30px;
            color: white;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315a91;
        }

        .main {
            margin-left: 204px;
            padding: 30px;
        }

        .main h1 {
            margin-top: 0;
            color: #172b4d;
        }

        .subtitle {
            margin-bottom: 25px;
            color: #68778d;
        }

        .menu-card {
            padding: 25px;
            margin-bottom: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .menu-card h2 {
            margin-top: 0;
            color: #172b4d;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #e3e9f0;
            text-align: left;
        }

        th {
            background: #edf3fa;
            color: #172b4d;
        }

        tbody tr:hover {
            background: #f7faff;
        }

        .empty-message {
            padding: 18px;
            color: #68778d;
        }

        #mealMessage {
            margin-bottom: 15px;
            color: #68778d;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Super Hostel</h2>

        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking">Booking</a>
        <a href="index.php?page=meals" class="active">Meals</a>
        <a href="index.php?page=user-complaints">Complaints</a>
    </div>

    <div class="main">

        <h1>Weekly Meal Menu</h1>

        <p class="subtitle">
            Check your daily breakfast, lunch and dinner menu.
        </p>

        <div class="menu-card">
            <h2>Meal Schedule</h2>

            <p id="mealMessage" role="status"></p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Breakfast</th>
                            <th>Lunch</th>
                            <th>Dinner</th>
                        </tr>
                    </thead>

                    <tbody id="mealMenuBody">
                        <?php if (!empty($mealMenus)): ?>
                            <?php foreach ($mealMenus as $menu): ?>
                                <tr>
                                    <td><?= htmlspecialchars($menu["day"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars($menu["breakfast"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars($menu["lunch"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars($menu["dinner"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-message">
                                    No meal menus available.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const mealMenuBody = document.getElementById("mealMenuBody");
            const mealMessage = document.getElementById("mealMessage");

            fetch("index.php?page=meals&ajax=1")
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error("Request failed");
                    }

                    return response.json();
                })
                .then(function (result) {
                    if (!result.success) {
                        throw new Error("Unable to load meal menus");
                    }

                    mealMenuBody.replaceChildren();

                    if (!result.data || result.data.length === 0) {
                        const row = document.createElement("tr");
                        const cell = document.createElement("td");

                        cell.colSpan = 4;
                        cell.className = "empty-message";
                        cell.textContent = "No meal menus available.";

                        row.appendChild(cell);
                        mealMenuBody.appendChild(row);
                    } else {
                        result.data.forEach(function (menu) {
                            const row = document.createElement("tr");

                            ["day", "breakfast", "lunch", "dinner"].forEach(function (field) {
                                const cell = document.createElement("td");
                                cell.textContent = menu[field] ?? "";
                                row.appendChild(cell);
                            });

                            mealMenuBody.appendChild(row);
                        });
                    }

                    mealMessage.textContent = "";
                })
                .catch(function () {
                    mealMessage.textContent =
                        "Could not refresh meal menus. Please reload the page.";
                });
        });
    </script>

</body>
</html>