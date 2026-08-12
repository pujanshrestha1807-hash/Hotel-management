
<?php
include 'connect.php';

$totalBookings = 0;
$activeBookings = 0;
$completedBookings = 0;
$bookingResult = mysqli_query($conn, "SELECT b.*, c.name AS customer_name, r.room_number FROM bookings b
    LEFT JOIN customers c ON b.customer_id = c.id
    LEFT JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC");

$countResult = mysqli_query($conn, "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN status IN ('Reserved','Checked In') THEN 1 ELSE 0 END) AS active,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed
  FROM bookings");

if ($countResult) {
    $counts = mysqli_fetch_assoc($countResult);
    $totalBookings = $counts['total'] ?? 0;
    $activeBookings = $counts['active'] ?? 0;
    $completedBookings = $counts['completed'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking Management</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body {
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.sidebar {
    position:fixed;
    width:250px;
    height:100vh;
    background:#111827;
    color:white;
    padding-top:20px;
}

.logo {
    text-align:center;
    color:#f5c542;
    font-size:23px;
    font-weight:bold;
    padding:20px;
}

.menu a {
    display:block;
    color:#ddd;
    padding:14px 25px;
    text-decoration:none;
}

.menu a:hover,
.menu a.active {
    background:#f5c542;
    color:#111827;
}

.main {
    margin-left:250px;
    padding:25px;
}

.topbar,
.card-box,
.content {
    background:white;
    border-radius:10px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 3px 15px rgba(0,0,0,.06);
}

.topbar {
    display:flex;
    justify-content:space-between;
}

.card-box h3 {
    font-weight:bold;
}

.icon {
    font-size:35px;
    color:#d49e00;
}

.btn-add {
    background:#111827;
    color:white;
}

.btn-add:hover {
    background:#f5c542;
    color:#111;
}

.status {
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.available {
    background:#dcfce7;
    color:#15803d;
}

.occupied {
    background:#fee2e2;
    color:#dc2626;
}

.maintenance {
    background:#fef3c7;
    color:#92400e;
}

.reserved {
    background:#f3f4f6;
    color:#374151;
}

.checked-in {
    background:#dcfce7;
    color:#15803d;
}

.completed {
    background:#dbeafe;
    color:#1d4ed8;
}

.cancelled {
    background:#fee2e2;
    color:#b91c1c;
}

@media(max-width:768px) {

    .sidebar {
        width:70px;
    }

    .sidebar span {
        display:none;
    }

    .main {
        margin-left:70px;
    }
}

</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        🏨 <span>Grand Palace</span>
    </div>

    <div class="menu">

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            <span> Dashboard</span>
        </a>

        <a href="rooms.php">
            <i class="bi bi-door-open"></i>
            <span> Rooms</span>
        </a>

        <a href="booking.php" class="active">
            <i class="bi bi-calendar-check"></i>
            <span> Bookings</span>
        </a>

        <a href="customer.php">
            <i class="bi bi-people"></i>
            <span> Customers</span>
        </a>

        <a href="staff.php">
            <i class="bi bi-person-badge"></i>
            <span> Staff</span>
        </a>

        <a href="payment.php">
            <i class="bi bi-credit-card"></i>
            <span> Payments</span>
        </a>

        <a href="reports.php">
            <i class="bi bi-bar-chart"></i>
            <span> Reports</span>
        </a>

    </div>
</div>


<div class="main">

    <div class="topbar">

        <div>
            <h4>Booking Management</h4>
            <small class="text-muted">
                Track hotel bookings and guest stays
            </small>
        </div>

        <a href="add_booking.php" class="btn btn-add">
            <i class="bi bi-plus"></i> Add Booking
        </a>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="card-box">

                <h6>Total Bookings</h6>

                <h3>
                    <?php echo $totalBookings; ?>
                </h3>

                <i class="bi bi-calendar-check icon"></i>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-box">

                <h6>Active Bookings</h6>

                <h3>
                    <?php echo $activeBookings; ?>
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-box">

                <h6>Completed Bookings</h6>

                <h3>
                    <?php echo $completedBookings; ?>
                </h3>

            </div>

        </div>

    </div>


    <div class="content">

        <h5 class="mb-4">All Bookings</h5>

        <div class="table-responsive">

        <table class="table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Room</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>
            <?php if ($bookingResult && mysqli_num_rows($bookingResult) > 0): ?>
                <?php while ($booking = mysqli_fetch_assoc($bookingResult)): ?>
                    <tr>
                        <td><?php echo $booking['id']; ?></td>
                        <td><?php echo htmlspecialchars($booking['customer_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($booking['room_number'] ?? 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($booking['check_in']); ?></td>
                        <td><?php echo htmlspecialchars($booking['check_out']); ?></td>
                        <td>
                            <span class="status <?php echo strtolower(str_replace(' ', '-', $booking['status'])); ?>">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No bookings found.</td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

        </div>

    </div>

</div>

</body>
</html>