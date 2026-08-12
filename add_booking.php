<?php
include 'connect.php';
$message = '';

$customers = mysqli_query($conn, 'SELECT id, name FROM customers ORDER BY name');
$rooms = mysqli_query($conn, 'SELECT id, room_number FROM rooms WHERE status = "Available" ORDER BY room_number');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id']);
    $room_id = intval($_POST['room_id']);
    $check_in = mysqli_real_escape_string($conn, $_POST['check_in']);
    $check_out = mysqli_real_escape_string($conn, $_POST['check_out']);
    $total_price = floatval($_POST['total_price']);
    $status = 'Reserved';

    $query = "INSERT INTO bookings (customer_id, room_id, check_in, check_out, total_price, status)
        VALUES ($customer_id, $room_id, '$check_in', '$check_out', '$total_price', '$status')";
    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE rooms SET status = 'Occupied' WHERE id = $room_id");
        header('Location: booking.php');
        exit;
    }
    $message = 'Could not create booking: ' . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4">Add Booking</h4>
                    <?php if ($message): ?>
                        <div class="alert alert-danger"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control" required>
                                <option value="">Select customer</option>
                                <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
                                    <option value="<?php echo $customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Room</label>
                            <select name="room_id" class="form-control" required>
                                <option value="">Select room</option>
                                <?php while ($room = mysqli_fetch_assoc($rooms)): ?>
                                    <option value="<?php echo $room['id']; ?>"><?php echo htmlspecialchars($room['room_number']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Check In</label>
                            <input type="date" name="check_in" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Check Out</label>
                            <input type="date" name="check_out" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Total Price</label>
                            <input type="number" step="0.01" name="total_price" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Create Booking</button>
                        <a href="booking.php" class="btn btn-secondary ml-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
