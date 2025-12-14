<?php

$con = mysqli_connect("localhost","root","Mysql","COLLAGE");


if(isset($_POST["logbtn"])){

$eid=$_POST['email'];
$pwd=$_POST['pass'];

$qry = "SELECT * FROM student WHERE email='$eid' AND password='$pwd'";


$result = mysqli_query($con, $qry);

if ($result === false) {
    die("Query failed: " . mysqli_error($con));
}

if (mysqli_num_rows($result) > 0) {
     echo"Login Successful";
} else {
    echo "Invalid username or password";
}



}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">


<div class="container">
    <div class="row justify-content-center min-vh-100">
        <div class="col-md-6 my-auto">
            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Login</h4>
                </div>

                <div class="card-body">
                    <form method="POST">

                    	<div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" placeholder="Enter email" name="email">
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" placeholder="Enter password" name="pass">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" name="logbtn">
                            Login
                        </button>

                        <p>Dont have an Account?<a href="resister.php" class="_blank">Sign Up </a></p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
   




</body>
</html>