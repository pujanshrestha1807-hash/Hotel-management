<?php
include 'connect.php';
if(isset($_GET['deleteid'])) {
    $deleteid = $_GET['deleteid'];
    $query = "DELETE FROM `staff` WHERE id = $deleteid";
    $execute = mysqli_query($conn, $query);
    if($execute) {
        echo "<script>
                alert('Data deleted successfully!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Error deleting data: " . mysqli_error($conn) . "');</script>";
    }
}
?>