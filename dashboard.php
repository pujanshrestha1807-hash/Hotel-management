```php
<?php
include 'connect.php';

$sql = "SELECT * FROM `staff`";
$result = mysqli_query($conn, $sql);

// Get total staff
$totalStaff = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hotel Management - Staff Dashboard</title>

    <!-- Bootstrap -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            padding-top: 20px;
        }

        .logo {
            text-align: center;
            font-size: 23px;
            font-weight: bold;
            color: #f5c542;
            padding: 20px;
            border-bottom: 1px solid #374151;
        }

        .logo i {
            margin-right: 8px;
        }

        .menu {
            margin-top: 25px;
        }

        .menu a {
            display: block;
            padding: 14px 25px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .menu a i {
            margin-right: 12px;
            width: 20px;
        }

        .menu a:hover,
        .menu a.active {
            background: #f5c542;
            color: #111827;
        }

        /* ================= MAIN ================= */

        .main {
            margin-left: 250px;
            padding: 25px;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .topbar h4 {
            margin: 0;
            font-weight: bold;
            color: #111827;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-icon {
            width: 40px;
            height: 40px;
            background: #f5c542;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111827;
        }

        /* ================= CARDS ================= */

        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .dashboard-card h6 {
            color: #6b7280;
            margin-bottom: 8px;
        }

        .dashboard-card h3 {
            font-weight: bold;
            margin: 0;
            color: #111827;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            background: #fff4c2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d49e00;
            font-size: 25px;
        }

        /* ================= PAGE HEADER ================= */

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h4 {
            font-weight: bold;
            margin: 0;
        }

        .page-header p {
            margin: 5px 0 0;
            color: #6b7280;
        }

        .add-btn {
            background: #111827;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
        }

        .add-btn:hover {
            background: #f5c542;
            color: #111827;
            text-decoration: none;
        }

        /* ================= SEARCH ================= */

        .search-section {
            background: white;
            padding: 0 25px 20px;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 12px;
            color: #9ca3af;
        }

        .search-box input {
            padding-left: 40px;
            height: 42px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        /* ================= TABLE ================= */

        .table-container {
            background: white;
            padding: 0 25px 25px;
            border-radius: 0 0 10px 10px;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: #f9fafb;
        }

        .table thead th {
            border-top: none;
            color: #6b7280;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table tbody td,
        .table tbody th {
            vertical-align: middle;
            padding: 15px 10px;
        }

        .staff-name {
            font-weight: 600;
            color: #111827;
        }

        .staff-email {
            color: #6b7280;
            font-size: 14px;
        }

        .staff-avatar {
            width: 38px;
            height: 38px;
            background: #f5c542;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }

        /* ================= STATUS ================= */

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #dcfce7;
            color: #15803d;
        }

        /* ================= ACTION BUTTONS ================= */

        .action-btn {
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 5px;
            margin-right: 5px;
        }

        .update-btn {
            background: #e0f2fe;
            color: #0284c7;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-btn:hover {
            opacity: 0.75;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 768px) {

            .sidebar {
                width: 70px;
            }

            .logo span,
            .menu a span {
                display: none;
            }

            .menu a {
                text-align: center;
                padding: 18px 0;
            }

            .menu a i {
                margin: 0;
            }

            .main {
                margin-left: 70px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .table-container {
                overflow-x: auto;
            }

        }

    </style>
</head>

<body>


<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

    <div class="logo">

        <i class="bi bi-building"></i>

        <span>Grand Palace</span>

    </div>

    <div class="menu">

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="rooms.php">
            <i class="bi bi-door-open"></i>
            <span>Rooms</span>
        </a>

        <a href="booking.php">
            <i class="bi bi-calendar-check"></i>
            <span>Bookings</span>
        </a>

        <a href="customer.php">
            <i class="bi bi-people"></i>
            <span>Customers</span>
        </a>

        <a href="staff.php" class="active">
            <i class="bi bi-person-badge"></i>
            <span>Staff</span>
        </a>

        <a href="payment.php">
            <i class="bi bi-credit-card"></i>
            <span>Payments</span>
        </a>

        <a href="reports.php">
            <i class="bi bi-bar-chart"></i>
            <span>Reports</span>
        </a>

        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>

    </div>

</div>


<!-- ================= MAIN ================= -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <h4>
            Staff Management
        </h4>

        <div class="admin">

            <div class="admin-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <strong>Admin</strong>
                <small class="d-block text-muted">
                    Hotel Manager
                </small>
            </div>

        </div>

    </div>


    <!-- DASHBOARD CARDS -->

    <div class="row">

        <div class="col-md-4">

            <div class="dashboard-card">

                <div>

                    <h6>Total Staff</h6>

                    <h3>
                        <?php echo $totalStaff; ?>
                    </h3>

                </div>

                <div class="card-icon">

                    <i class="bi bi-people-fill"></i>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="dashboard-card">

                <div>

                    <h6>Active Staff</h6>

                    <h3>
                        <?php echo $totalStaff; ?>
                    </h3>

                </div>

                <div class="card-icon">

                    <i class="bi bi-person-check-fill"></i>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="dashboard-card">

                <div>

                    <h6>Departments</h6>

                    <h3>6</h3>

                </div>

                <div class="card-icon">

                    <i class="bi bi-diagram-3-fill"></i>

                </div>

            </div>

        </div>

    </div>


    <!-- STAFF TABLE -->

    <div class="page-header">

        <div>

            <h4>Hotel Staff</h4>

            <p>
                Manage your hotel employees and their information.
            </p>

        </div>

        <a href="user.php" class="add-btn">

            <i class="bi bi-plus-lg"></i>

            Add Staff

        </a>

    </div>


    <!-- SEARCH -->

    <div class="search-section">

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input
                type="text"
                id="searchStaff"
                class="form-control"
                placeholder="Search staff by name, email or mobile..."
            >

        </div>

    </div>


    <!-- TABLE -->

    <div class="table-container">

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>Staff</th>

                        <th>Email</th>

                        <th>Mobile</th>

                        <th>Password</th>

                        <th>Status</th>

                        <th>Operation</th>

                    </tr>

                </thead>

                <tbody id="staffTable">

                <?php

                // Run the query again because the previous
                // mysqli_num_rows() only counted the result.
                $sql = "SELECT * FROM `staff`";
                $result = mysqli_query($conn, $sql);

                while($row = mysqli_fetch_assoc($result)) {

                    $id = $row['id'];
                    $name = $row['name'];
                    $email = $row['email'];
                    $mobile = $row['mobile'];
                    $password = $row['password'];

                    // First letter of name
                    $firstLetter = strtoupper(substr($name, 0, 1));

                    echo '

                    <tr>

                        <td>

                            <div class="staff-avatar">
                                '.$firstLetter.'
                            </div>

                            <span class="staff-name">
                                '.$name.'
                            </span>

                        </td>

                        <td>
                            <span class="staff-email">
                                '.$email.'
                            </span>
                        </td>

                        <td>
                            '.$mobile.'
                        </td>

                        <td>
                            ********
                        </td>

                        <td>
                            <span class="status">
                                Active
                            </span>
                        </td>

                        <td>

                            <a
                                href="update.php?updateid='.$id.'"
                                class="action-btn update-btn d-inline-flex align-items-center justify-content-center"
                                title="Update"
                            >

                                <i class="bi bi-pencil"></i>

                            </a>


                            <a
                                href="delete.php?deleteid='.$id.'"
                                class="action-btn delete-btn d-inline-flex align-items-center justify-content-center"
                                title="Delete"
                                onclick="return confirm(\'Are you sure you want to delete this staff member?\')"
                            >

                                <i class="bi bi-trash"></i>

                            </a>

                        </td>

                    </tr>

                    ';
                }

                ?>

                </tbody>

            </table>

        </div>

    </div>


</div>


<!-- ================= SEARCH SCRIPT ================= -->

<script>

document.getElementById("searchStaff").addEventListener("keyup", function() {

    let search = this.value.toLowerCase();

    let rows = document.querySelectorAll("#staffTable tr");

    rows.forEach(function(row) {

        let text = row.innerText.toLowerCase();

        if(text.includes(search)) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

});

</script>


</body>
</html>
```
