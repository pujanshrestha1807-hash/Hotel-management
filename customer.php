

<?php
require_once __DIR__ . '/connect.php';

if (!isset($conn) || !$conn) {
    die('Database connection unavailable.');
}

$totalCustomers = 0;
$customersResult = mysqli_query($conn, 'SELECT * FROM customers ORDER BY id DESC');
$countResult = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM customers');
if ($countResult) {
    $countData = mysqli_fetch_assoc($countResult);
    $totalCustomers = $countData['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Management</title>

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
    font-size:23px;
    font-weight:bold;
    text-align:center;
    padding:25px;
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

.btn-add {
    background:#111827;
    color:white;
}

</style>

</head>

<body>

<div class="sidebar">

    <div class="logo">
        🏨 Grand Palace
    </div>

    <div class="menu">

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="rooms.php">
            <i class="bi bi-door-open"></i>
            Rooms
        </a>

        <a href="booking.php">
            <i class="bi bi-calendar-check"></i>
            Bookings
        </a>

        <a href="customer.php" class="active">
            <i class="bi bi-people"></i>
            Customers
        </a>

        <a href="staff.php">
            <i class="bi bi-person-badge"></i>
            Staff
        </a>

        <a href="payment.php">
            <i class="bi bi-credit-card"></i>
            Payments
        </a>

        <a href="reports.php">
            <i class="bi bi-bar-chart"></i>
            Reports
        </a>

    </div>

</div>


<div class="main">

    <div class="box">

        <div class="d-flex justify-content-between">

            <div>

                <h4>Customer Management</h4>

                <p class="text-muted">
                    Manage hotel customers
                </p>

            </div>

            <a href="add_customer.php"
               class="btn btn-add">

                <i class="bi bi-plus"></i>
                Add Customer

            </a>

        </div>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="box">

                <h6>Total Customers</h6>

                <h2>
                    <?php echo $totalCustomers; ?>
                </h2>

            </div>

        </div>

    </div>


    <div class="box">

        <h5>Customer List</h5>

        <br>

        <div class="table-responsive">

        <table class="table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>
            <?php if ($customersResult && mysqli_num_rows($customersResult) > 0): ?>
                <?php while ($customer = mysqli_fetch_assoc($customersResult)): ?>
                    <tr>
                        <td><?php echo (int) $customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($customer['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($customer['mobile'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($customer['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <a href="edit_customer.php?id=<?php echo (int) $customer['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No customers found.</td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

        </div>

    </div>

</div>

</body>

</html>
