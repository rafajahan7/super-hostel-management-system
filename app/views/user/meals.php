
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Meal Menu</title>
    <link rel="stylesheet" href="public/css/meals.css">
</head>
<body>
    <div class="sidebar">
        <h2>User Dashboard</h2>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking">Booking</a>
        <a href="index.php?page=meals" class="active">Meals</a>
        <a href="index.php?page=user-complaints">Complaints</a>
        <a href="index.php?page=profile">User Profile</a>
        <a href="index.php?page=logout">Logout</a>
    </div>

    <div class="main">
        <h1>Weekly Meal Menu</h1>
        <div class="menu-card">
            <p id="mealMessage"></p>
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
                        <?php foreach ($mealMenus as $menu): ?>
                            <tr>
                                <td><?= htmlspecialchars($menu["day"] ?? "") ?></td>
                                <td><?= htmlspecialchars($menu["breakfast"] ?? "") ?></td>
                                <td><?= htmlspecialchars($menu["lunch"] ?? "") ?></td>
                                <td><?= htmlspecialchars($menu["dinner"] ?? "") ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($mealMenus)): ?>
                            <tr>
                                <td colspan="4">No meal menus available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="public/js/user-meals.js"></script>
</body>
</html>
