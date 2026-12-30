<?php
if (!isset($bookings)) {
    require_once __DIR__ . "/../../controllers/BookingController.php";
}

$displayName = $_SESSION["full_name"]
    ?? $_SESSION["user_name"]
    ?? $_SESSION["username"]
    ?? "";

$bookings = $bookings ?? [];
$totalBookings = $totalBookings ?? count($bookings);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hostel Service Booking</title>

    <link rel="stylesheet" href="/super-hostel-management-system/css/booking.css?v=3">

    <style>
        .sidebar h2 {
            color: #ffffff;
            margin: 0 0 30px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
        }

        .main {
            min-width: 0;
        }

        .card1 h3 {
            margin-top: 0;
            color: #52677d;
        }

        .card1 p {
            margin-bottom: 0;
            font-size: 28px;
            font-weight: bold;
            color: #173653;
        }

        .management h2 {
            margin-top: 0;
            margin-bottom: 22px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #438ac5;
            box-shadow: 0 0 0 3px #438ac526;
        }

        .submit-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        #bookingMessage {
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                display: block;
            }

            .card1 {
                width: 100%;
                margin: 0 0 15px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Super Hostel</h2>

        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=booking" class="active">Booking</a>
        <a href="index.php?page=meals">Meals</a>
        <a href="index.php?page=user-complaints">Complaints</a>
    </div>

    <div class="main">

        <div class="topbar">
            <h2>Hostel Service Booking</h2>
        </div>

        <div class="cards">
            <div class="card1">
                <h3>Total Bookings</h3>
                <p><?= (int) $totalBookings ?></p>
            </div>
        </div>

        <div class="management">
            <h2>Book a Service</h2>

            <form id="bookingForm">

                <div class="form-group">
                    <label for="user_name">Full Name</label>

                    <input
                        type="text"
                        id="user_name"
                        name="user_name"
                        value="<?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="room_number">Room Number</label>

                    <input
                        type="text"
                        id="room_number"
                        name="room_number"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_type">Service Type</label>

                    <select id="service_type" name="service_type" required>
                        <option value="">Select a service</option>
                        <option value="Cleaning">Room Cleaning</option>
                        <option value="Laundry">Laundry</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_date">Service Date</label>

                    <input
                        type="date"
                        id="service_date"
                        name="service_date"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="service_time">Service Time</label>

                    <input
                        type="time"
                        id="service_time"
                        name="service_time"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="additional_info">Additional Information</label>

                    <textarea
                        id="additional_info"
                        name="additional_info"
                        rows="4"
                        placeholder="Enter any additional details..."
                    ></textarea>
                </div>

                <button type="submit" class="submit-button">
                    Submit Booking
                </button>

                <p id="bookingMessage" role="status"></p>

            </form>
        </div>

        <div class="management">
            <h2>Booking History</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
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
                    </thead>

                    <tbody id="bookingTable">

                        <?php if (!empty($bookings)): ?>

                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <?= (int) $booking["id"] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["user_name"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["room_number"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["service_type"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["service_date"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["service_time"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking["additional_info"] ?? "", ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="status pending">
                                            <?= htmlspecialchars($booking["status"], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8">No bookings found.</td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        const bookingForm = document.getElementById("bookingForm");
        const bookingMessage = document.getElementById("bookingMessage");

        bookingForm.addEventListener("submit", async function (event) {
            event.preventDefault();

            const submitButton = bookingForm.querySelector(
                "button[type='submit']"
            );

            submitButton.disabled = true;
            bookingMessage.textContent = "Submitting booking...";

            try {
                const response = await fetch(
                    "index.php?page=booking&ajax=1",
                    {
                        method: "POST",
                        body: new FormData(bookingForm)
                    }
                );

                const result = await response.json();

                bookingMessage.textContent = result.message;

                if (result.success) {
                    window.location.reload();
                }
            } catch (error) {
                bookingMessage.textContent =
                    "Something went wrong. Please try again.";
            } finally {
                submitButton.disabled = false;
            }
        });
    </script>

</body>
</html>
