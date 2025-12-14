<?php
include("connect.php");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['regbtn'])) {

    $fname = $_POST['fullname'];
    $eid   = $_POST['email'];
    $pwd   = $_POST['pass'];
    $cn    = $_POST['contact'];
    $city  = $_POST['city'];

    $qry = "INSERT INTO student (fullname, email, password, contact, city)
            VALUES ('$fname', '$eid', '$pwd', '$cn', '$city')";

    $execute = mysqli_query($con, $qry);

    if ($execute) {
        echo "<script>alert('Register Successful');</script>";
    } else {
        echo mysqli_error($con); // 🔥 SHOW REAL MYSQL ERROR
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration Form</title>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center min-vh-100">
        <div class="col-md-6 my-auto">
            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Student Registration</h4>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" class="form-control" placeholder="Enter full name" name="fullname">
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" placeholder="Enter email" name="email">
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" placeholder="Enter password" name="pass">
                        </div>

                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" class="form-control" placeholder="Enter contact number" name="contact">
                        </div>

                        <div class="form-group">
                            <label>City</label>
                            <input type="text" class="form-control" placeholder="Enter city" name="city">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" name="regbtn">
                            Register
                        </button>

                        <p>Have an Account?<a href="login.php" class="_blank">Log in </a></p>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 4 JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
