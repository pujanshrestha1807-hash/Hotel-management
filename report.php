

<?php
include 'connect.php';

$totalCustomers = 0;
$totalRooms = 0;
$totalBookings = 0;
$totalRevenue = 0.00;
$currentMonthRevenue = 0.00;

$customerResult = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM customers');
if ($customerResult) {
    $data = mysqli_fetch_assoc($customerResult);
    $totalCustomers = $data['total'] ?? 0;
}

$roomResult = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM rooms');
if ($roomResult) {
    $data = mysqli_fetch_assoc($roomResult);
    $totalRooms = $data['total'] ?? 0;
}

$bookingResult = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM bookings');
if ($bookingResult) {
    $data = mysqli_fetch_assoc($bookingResult);
    $totalBookings = $data['total'] ?? 0;
}

$revenueResult = mysqli_query($conn, 'SELECT COALESCE(SUM(amount),0) AS total FROM payments');
if ($revenueResult) {
    $data = mysqli_fetch_assoc($revenueResult);
    $totalRevenue = $data['total'] ?? 0.00;
}

$currentMonthResult = mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS total FROM payments WHERE YEAR(paid_at) = YEAR(CURDATE()) AND MONTH(paid_at) = MONTH(CURDATE())");
if ($currentMonthResult) {
    $data = mysqli_fetch_assoc($currentMonthResult);
    $currentMonthRevenue = $data['total'] ?? 0.00;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Hotel Reports</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body {
    background:#f4f6f9;
    font-family:Arial;
}

.sidebar {
    position:fixed;
    width:250px;
    height:100vh;
    background:#111827;
}

.logo {
    color:#f5c542;
    text-align:center;
    padding:25px;
    font-size:23px;
    font-weight:bold;
}

.menu a {
    display:block;
    padding:15px 25px;
    color:white;
    text-decoration:none;
}

.menu a:hover,
.menu a.active {
    background:#f5c542;
    color:#111;
}

.main {
    margin-left:250px;
    padding:30px;
}

.box {
    background:white;
    padding:25px;
    border-radius:10px;
    margin-bottom:25px;
    box-shadow:0 3px 15px rgba(0,0,0,.06);
}

.stat {
    font-size:30px;
    font-weight:bold;
}

.icon {
    font-size:35px;
    color:#d49e00;
}

</style>

</head>

<body>


<div class="sidebar">

    <div class="logo">
        🏨 Grand Palace
    </div>

    <div class="menu">

        <a href="dashboard.php">📊 Dashboard</a>

        <a href="rooms.php">🚪 Rooms</a>

        <a href="booking.php">📅 Bookings</a>

        <a href="customer.php">👥 Customers</a>

        <a href="staff.php">👤 Staff</a>

        <a href="payment.php">💳 Payments</a>

        <a href="reports.php" class="active">
            📈 Reports
        </a>

    </div>

</div>


<div class="main">


    <div class="box">

        <h4>Hotel Reports</h4>

        <p class="text-muted">
            Overview of your hotel business.
        </p>

    </div>


    <div class="row">


        <div class="col-md-3">

            <div class="box">

                <h6>Total Customers</h6>

                <div class="stat">
                    <?php echo $totalCustomers; ?>
                </div>

                <i class="bi bi-people icon"></i>

            </div>

        </div>


        <div class="col-md-3">

            <div class="box">

                <h6>Total Rooms</h6>

                <div class="stat">
                    <?php echo $totalRooms; ?>
                </div>

                <i class="bi bi-door-open icon"></i>

            </div>

        </div>


        <div class="col-md-3">

            <div class="box">

                <h6>Total Bookings</h6>

                <div class="stat">
                    <?php echo $totalBookings; ?>
                </div>

                <i class="bi bi-calendar-check icon"></i>

            </div>

        </div>


        <div class="col-md-3">

            <div class="box">

                <h6>Total Revenue</h6>

                <div class="stat">
                    $<?php echo number_format($totalRevenue, 2); ?>
                </div>

                <i class="bi bi-cash-stack icon"></i>

            </div>

        </div>

    </div>


    <div class="box">

        <h5>Monthly Revenue</h5>

        <hr>

        <h2>$<?php echo number_format($currentMonthRevenue, 2); ?></h2>
        <p class="text-muted">
            Revenue generated during the current month.
        </p>

    </div>


    <div class="box">

        <h5>Report Summary</h5>

        <table class="table">

            <tr>

                <th>Total Customers</th>

                <td>
                    <?php echo $totalCustomers; ?>
                </td>

            </tr>

            <tr>

                <th>Total Rooms</th>

                <td>
                    <?php echo $totalRooms; ?>
                </td>

            </tr>

            <tr>

                <th>Total Bookings</th>

                <td>
                    <?php echo $totalBookings; ?>
                </td>

            </tr>

            <tr>

                <th>Total Revenue</th>

                <td>$<?php echo number_format($totalRevenue, 2); ?></td>

            </tr>

            <tr>

                <th>Current Month Revenue</th>

                <td>$<?php echo number_format($currentMonthRevenue, 2); ?></td>

            </tr>

        </table>

    </div>

</div>

</body>

</html>