
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Schedule and Assignment Management</title>
    <link rel="stylesheet" href="public/css/service.css">
</head>
<body>

    <nav class="sidebar">
        <h2>Super Hostel</h2>
        <p>ADMIN PANEL</p>

        <a href="index.php?page=admin">Dashboard</a>
        <a href="index.php?page=admin#users">Students</a>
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
                <h2>Service Schedule and Assignment Management</h2>
                <p>Manage hostel services and assign tasks to staff members.</p>
            </div>

            <div class="admin">
                <h4>Administrator</h4>
            </div>
        </div>

        <section class="welcome" id="dashboard">
            <div>
                <h1>Hostel Service Management</h1>
                <p>
                    Organize cleaning schedules, laundry services, meal menus
                    and staff assignments from one place easily.
                </p>

                <a href="#cleaning" class="viewButton">
                    View Cleaning Schedule
                </a>

                <a href="#tasks" class="viewButton">
                    View Staff Assignments
                </a>
            </div>

            <img src="public/images/hostel.jpg"
                 alt="Hostel" class="image">
        </section>

        <section class="cards">

            <div class="card1">
                <p>Cleaning Tasks</p>
                <h2><?php echo $totalCleaningTasks; ?></h2>
                <small>Scheduled cleaning tasks</small>
            </div>

            <div class="card1">
                <p>Laundry Service</p>
                <h2><?php echo htmlspecialchars($laundryStatus); ?></h2>
                <small>Current service status</small>
            </div>

            <div class="card1">
                <p>Staff Tasks</p>
                <h2><?php echo $totalStaffTasks; ?></h2>
                <small>Assigned tasks</small>
            </div>

        </section>

        <!-- Central Add Service Information Form -->
        <section class="management" id="add-information">

            <h2>Add Service Information</h2>

            <?php if (!empty($message)) { ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <details>
                <summary class="add">Add Service Information</summary>

                <form method="POST"
                      action="index.php?page=service">

                    <label>Select Information Type</label>

                    <select name="service_type" id="service_type"
                            onchange="showServiceFields()" required>
                        <option value="">Select Type</option>
                        <option value="cleaning">Cleaning Schedule</option>
                        <option value="laundry">Laundry Service</option>
                        <option value="meal">Meal Menu</option>
                        <option value="task">Staff Assignment</option>
                    </select>

                    <div id="cleaning_fields" style="display:none;">
                        <h3>Cleaning Schedule</h3>

                        <input type="text" name="area"
                               placeholder="Area to Clean">

                        <input type="text" name="cleaning_day"
                               placeholder="Cleaning Day">

                        <input type="text" name="assigned_staff"
                               placeholder="Assigned Staff">
                    </div>

                    <div id="laundry_fields" style="display:none;">
                        <h3>Laundry Service</h3>

                        <input type="text" name="service_name"
                               placeholder="Service Name">

                        <input type="text" name="available_day"
                               placeholder="Available Day">

                        <select name="service_status">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>

                    <div id="meal_fields" style="display:none;">
                        <h3>Meal Menu</h3>

                        <input type="text" name="meal_day"
                               placeholder="Day">

                        <input type="text" name="breakfast"
                               placeholder="Breakfast">

                        <input type="text" name="lunch"
                               placeholder="Lunch">

                        <input type="text" name="dinner"
                               placeholder="Dinner">
                    </div>

                    <div id="task_fields" style="display:none;">
                        <h3>Staff Assignment</h3>

                        <input type="text" name="task_name"
                               placeholder="Task Name">
                               <select name="task_staff">

                                 <option value="">Select Staff</option>
                                  <?php $staffList = getAllStaff(); while ($st = mysqli_fetch_assoc($staffList)) { ?>
                                 <option><?php echo htmlspecialchars($st['full_name']); ?></option>
                                <?php }
                                 ?>
                                </select>

                        

                        <input type="text" name="due_day"
                               placeholder="Due Day">
                               

                        <select name="task_status">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <button type="submit" name="add_service">
                        Add Information
                    </button>

                </form>
            </details>

        </section>

        <!-- Cleaning Schedule -->
        <section class="management" id="cleaning">

            <div class="heading">
                <div>
                    <h2>Cleaning Schedule Management</h2>
                    <p>View and organize hostel cleaning schedules.</p>
                </div>
            </div>

            <table>
                <tr>
                    <th>Schedule ID</th>
                    <th>Area</th>
                    <th>Cleaning Day</th>
                    <th>Assigned Staff</th>
                </tr>

                <?php if (mysqli_num_rows($cleaningSchedules) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($cleaningSchedules)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['area']); ?></td>
                            <td><?php echo htmlspecialchars($row['cleaning_day']); ?></td>
                            <td><?php echo htmlspecialchars($row['assigned_staff']); ?></td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="4">No cleaning schedules available.</td>
                    </tr>
                <?php } ?>
            </table>

        </section>

        <!-- Laundry Services -->
        <section class="management" id="laundry">

            <div class="heading">
                <div>
                    <h2>Laundry Service Management</h2>
                    <p>Manage laundry-service availability.</p>
                </div>
            </div>

            <table>
                <tr>
                    <th>Service ID</th>
                    <th>Service Name</th>
                    <th>Available Day</th>
                    <th>Service Status</th>
                </tr>

                <?php if (mysqli_num_rows($laundryServices) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($laundryServices)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['available_day']); ?></td>
                            <td>
                                <span class="status <?php echo strtolower($row['service_status']); ?>">
                                    <?php echo htmlspecialchars($row['service_status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="4">No laundry services available.</td>
                    </tr>
                <?php } ?>
            </table>

        </section>

        <!-- Meal Menus -->
        <section class="management" id="meals">

            <div class="heading">
                <div>
                    <h2>Meal Menu Management</h2>
                    <p>View and organize daily hostel meal menus.</p>
                </div>
            </div>

            <table>
                <tr>
                    <th>Day</th>
                    <th>Breakfast</th>
                    <th>Lunch</th>
                    <th>Dinner</th>
                </tr>

                <?php if (mysqli_num_rows($mealMenus) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($mealMenus)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['day']); ?></td>
                            <td><?php echo htmlspecialchars($row['breakfast']); ?></td>
                            <td><?php echo htmlspecialchars($row['lunch']); ?></td>
                            <td><?php echo htmlspecialchars($row['dinner']); ?></td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="4">No meal menus available.</td>
                    </tr>
                <?php } ?>
            </table>

        </section>

        <!-- Staff Assignments -->
        <section class="management" id="tasks">

            <div class="heading">
                <div>
                    <h2>Staff Assignment Management</h2>
                    <p>Assign hostel service tasks to staff members.</p>
                </div>
            </div>

            <table>
                <tr>
                    <th>Task ID</th>
                    <th>Task Name</th>
                    <th>Assigned Staff</th>
                    <th>Due Day</th>
                    <th>Task Status</th>
                </tr>

                <?php if (mysqli_num_rows($staffTasks) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($staffTasks)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['task_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['assigned_staff']); ?></td>
                            <td><?php echo htmlspecialchars($row['due_day']); ?></td>
                            <td>
                                <span class="status <?php echo strtolower($row['task_status']); ?>">
                                    <?php echo htmlspecialchars($row['task_status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="5">No staff tasks assigned yet.</td>
                    </tr>
                <?php } ?>
            </table>

        </section>

        <section class="about" id="about">
            <h2>About Service Management</h2>
            <p>
                This section helps the administrator organize hostel
                services, prepare meal menus and assign duties to staff.
            </p>
        </section>

        <footer>
            <p>© 2026 Super Hostel Management System</p>
            <p>Hostel Administrator Panel</p>
        </footer>

    </div>

    <script>
        function showServiceFields() {

            document.getElementById("cleaning_fields").style.display = "none";
            document.getElementById("laundry_fields").style.display = "none";
            document.getElementById("meal_fields").style.display = "none";
            document.getElementById("task_fields").style.display = "none";

            let type = document.getElementById("service_type").value;

            if (type == "cleaning") {
                document.getElementById("cleaning_fields").style.display = "block";
            }
            else if (type == "laundry") {
                document.getElementById("laundry_fields").style.display = "block";
            }
            else if (type == "meal") {
                document.getElementById("meal_fields").style.display = "block";
            }
            else if (type == "task") {
                document.getElementById("task_fields").style.display = "block";
            }
        }
    </script>

</body>
</html>
