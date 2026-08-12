<?php
include 'connect.php';

$totalRooms = 0;
$availableRooms = 0;
$occupiedRooms = 0;
$roomQuery = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");

$countResult = mysqli_query($conn, "SELECT
    SUM(CASE WHEN status = 'Available' THEN 1 ELSE 0 END) AS available,
    SUM(CASE WHEN status = 'Occupied' THEN 1 ELSE 0 END) AS occupied,
    COUNT(*) AS total
  FROM rooms");
if ($countResult) {
    $counts = mysqli_fetch_assoc($countResult);
    $totalRooms = $counts['total'] ?? 0;
    $availableRooms = $counts['available'] ?? 0;
    $occupiedRooms = $counts['occupied'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Room Management</title>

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

        <a href="rooms.php" class="active">
            <i class="bi bi-door-open"></i>
            <span> Rooms</span>
        </a>

        <a href="booking.php">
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
            <h4>Room Management</h4>
            <small class="text-muted">
                Manage hotel rooms and availability
            </small>
        </div>

        <a href="add_room.php" class="btn btn-add">
            <i class="bi bi-plus"></i> Add Room
        </a>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="card-box">

                <h6>Total Rooms</h6>

                <h3>
                    <?php echo $totalRooms; ?>
                </h3>

                <i class="bi bi-building icon"></i>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-box">

                <h6>Available Rooms</h6>

                <h3>
                    <?php echo $availableRooms; ?>
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-box">

                <h6>Occupied Rooms</h6>

                <h3>
                    <?php echo $occupiedRooms; ?>
                </h3>

            </div>

        </div>

    </div>


    <div class="content">

        <h5 class="mb-4">All Rooms</h5>

        <div class="table-responsive">

        <table class="table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Room Number</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>
            <?php if ($roomQuery && mysqli_num_rows($roomQuery) > 0): ?>
                <?php while ($room = mysqli_fetch_assoc($roomQuery)): ?>
                    <tr>
                        <td><?php echo $room['id']; ?></td>
                        <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                        <td><?php echo htmlspecialchars($room['type']); ?></td>
                        <td>$<?php echo number_format($room['price'], 2); ?></td>
                        <td>
                            <span class="status <?php echo strtolower($room['status']); ?>">
                                <?php echo htmlspecialchars($room['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No rooms registered yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

        </div>

    </div>

</div>

</body>
</html>