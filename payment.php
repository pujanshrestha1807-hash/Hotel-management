<?php
include 'connect.php';

$totalRevenue = 0.00;
$paymentQuery = mysqli_query($conn, "SELECT p.*, c.name AS customer_name, b.id AS booking_id
    FROM payments p
    LEFT JOIN customers c ON p.customer_id = c.id
    LEFT JOIN bookings b ON p.booking_id = b.id
    ORDER BY p.created_at DESC");
$revenueResult = mysqli_query($conn, 'SELECT COALESCE(SUM(amount),0) AS total FROM payments');
if ($revenueResult) {
    $totalRevenue = mysqli_fetch_assoc($revenueResult)['total'] ?? 0.00;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Payment Management</title>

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

.amount {
    color:#15803d;
    font-size:30px;
    font-weight:bold;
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

        <a href="payment.php" class="active">
            💳 Payments
        </a>

        <a href="reports.php">📈 Reports</a>

    </div>

</div>


<div class="main">

    <div class="box">

        <h4>Payment Management</h4>

        <p class="text-muted">
            Track hotel payments and transactions.
        </p>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="box">

                <h6>Total Revenue</h6>

                <div class="amount">
                    $<?php echo number_format($totalRevenue, 2); ?>
                </div>

            </div>

        </div>

    </div>


    <div class="box">

        <h5>Payment Transactions</h5>

        <br>

        <div class="table-responsive">

        <table class="table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>

                </tr>

            </thead>

            <tbody>
            <?php if ($paymentQuery && mysqli_num_rows($paymentQuery) > 0): ?>
                <?php while ($payment = mysqli_fetch_assoc($paymentQuery)): ?>
                    <tr>
                        <td><?php echo $payment['id']; ?></td>
                        <td><?php echo $payment['booking_id'] ? 'Booking #' . $payment['booking_id'] : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment['customer_name'] ?? 'Guest'); ?></td>
                        <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($payment['method']); ?></td>
                        <td><?php echo htmlspecialchars($payment['status']); ?></td>
                        <td><?php echo htmlspecialchars($payment['paid_at'] ?? $payment['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">No payments recorded.</td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

        </div>

    </div>

</div>

</body>

</html>