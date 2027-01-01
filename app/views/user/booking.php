<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Service Booking</title>
    <link rel="stylesheet" href="public/css/booking.css">
</head>
<body>
    <div class="sidebar">
        <h2>User Dashboard</h2>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking" class="active">Booking</a>
        <a href="index.php?page=meals">Meals</a>
        <a href="index.php?page=user-complaints">Complaints</a>
        <a href="index.php?page=profile">User Profile</a>
        <a href="index.php?page=logout">Logout</a>
    </div>

    <div class="main">
        <h2>Hostel Service Booking</h2>

        <div class="cards">
            <div class="card1">
                <h3>Total Bookings</h3>
                <p><?= (int) $totalBookings ?></p>
            </div>
        </div>

        <div class="management">
            <h2>Book a Service</h2>

            <form id="bookingForm" novalidate>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" value="<?= htmlspecialchars($userName) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="room_number">Room Number</label>
                    <input type="text" id="room_number" name="room_number">
                </div>

                <div class="form-group">
                    <label for="service_type">Service Type</label>
                    <select id="service_type" name="service_type">
                        <option value="">Select a service</option>
                        <option value="Cleaning">Room Cleaning</option>
                        <option value="Laundry">Laundry</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_date">Service Date</label>
                    <input type="date" id="service_date" name="service_date" min="<?= date('Y-m-d') ?>">
                </div>

                <div class="form-group">
                    <label for="service_time">Service Time</label>
                    <input type="time" id="service_time" name="service_time">
                </div>

                <div class="form-group">
                    <label for="additional_info">Additional Information</label>
                    <textarea id="additional_info" name="additional_info" rows="4"></textarea>
                </div>

                <button type="submit" class="submit-button">Submit Booking</button>
                <p id="bookingMessage"></p>
            </form>
        </div>

        <div class="management">
            <h2>Booking History</h2>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Room</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Details</th>
                        <th>Status</th>
                    </tr>

                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= (int) $b["id"] ?></td>
                            <td><?= htmlspecialchars($b["user_name"]) ?></td>
                            <td><?= htmlspecialchars($b["room_number"]) ?></td>
                            <td><?= htmlspecialchars($b["service_type"]) ?></td>
                            <td><?= htmlspecialchars($b["service_date"]) ?></td>
                            <td><?= htmlspecialchars($b["service_time"]) ?></td>
                            <td><?= htmlspecialchars($b["additional_info"] ?? "") ?></td>
                            <td><span class="status"><?= htmlspecialchars($b["status"]) ?></span></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="8">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <script src="public/js/user-booking.js"></script>
</body>
</html>
