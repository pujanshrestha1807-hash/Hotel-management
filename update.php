<?php
include 'connect.php';
$id = $_GET['updateid'];
$query = "SELECT * FROM `staff` WHERE id=$id";
$execute = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($execute);
$name = $row['name'];
$email = $row['email'];
$password = $row['password'];
$mobile = $row['mobile'];


$query = "SELECT * FROM `staff` WHERE id=$id";
$execute = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($execute);
$name = $row['name'];
$email = $row['email']; 
$password = $row['password'];
$mobile = $row['mobile'];

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $mobile = $_POST['mobile'];

    $query = " UPDATE `staff` SET name='$name', email='$email', password='$password', mobile='$mobile' WHERE id=$_GET[updateid]";
    
    $execute = mysqli_query($conn, $query);

    if ($execute) {
        echo "<script>
                alert('Data updated successfully!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Error inserting data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Hotel Management System</title>
   
  </head>
  <body>
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="card card-custom shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="row g-0">
            
              <div class="col-md-7 card-right p-4">
                <p class="small-note mb-4 text-muted">Fill in your details to get started.</p>
                <form method="post">
                  <div class="form-group mb-3">
                    <label class="font-weight-semibold">Name</label>
                    <input type="text" class="form-control rounded-3" placeholder="Enter your name" required name="name" value="<?php echo $name; ?>" >
                  </div>
                  <div class="form-group mb-3">
                    <label class="font-weight-semibold">Email</label>
                    <input type="email" class="form-control rounded-3" placeholder="Enter your email" required name="email" value="<?php echo $email; ?>" >
                  </div>
                  <div class="form-group mb-4">
                    <label class="font-weight-semibold">Password</label>
                    <input type="password" class="form-control rounded-3" placeholder="Enter your password" required name="password" value="<?php echo $password; ?>" >
                  </div>
                  <div class="form-group mb-5">
                    <label class="font-weight-semibold">Mobile Number</label>
                    <input type="text" class="form-control rounded-3" placeholder="Enter your mobile number" required name="mobile">
                  </div>
                  <button type="submit" class="btn btn-primary btn-block rounded-3" name="submit">Update</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>