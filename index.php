<?php
 session_start();
require_once('dbconnect.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_failure ??= null;
date_default_timezone_set('Africa/Nairobi');
//system settings...
	$swiftbank_sysset=mysqli_query($swiftbank_con, "SELECT * FROM settings");
	if($swiftbank_sysset){
	$swiftbank_sysrow = $swiftbank_sysset->fetch_array();	
	$swiftbank_syslogo = htmlspecialchars($swiftbank_sysrow['file'], ENT_QUOTES, 'UTF-8');
	}
	if(isset($_POST['login']))
	{
	$password=md5($_POST['password']);
	$useremail=$_POST['uemail'];
	$ret= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$useremail' and password='$password' AND spd!='susp1'");
	$num=mysqli_fetch_array($ret);
	if($num>0)
	{
	$extra="dashboard.php";
	$_SESSION['login']=$_POST['uemail'];
	$_SESSION['id']=$num['id'];
	$_SESSION['name']=$num['fname'];
	$_SESSION['name2']=$num['lname'];
	$_SESSION['accountno']=$num['accno'];
	$_SESSION['emailaddress']=$num['email'];
	$_SESSION['userphoto']=$num['file'];
	$_SESSION['accofficer']=$num['accofficer'];
	$uri=rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
	echo '<script>window.location="dashboard";</script>';
}
	else
	{
	$swiftbank_failure = "Incorrect account number or password";
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link href="uploads/<?php echo $swiftbank_syslogo; ?>" rel="icon">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>User - Login to account</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body class="bg-dark">

  <div class="container">
    <div class="card card-login mx-auto mt-5">
      <div class="card-header">Login</div>
      <div class="card-body">
        <form action="" method="post">
          <div class="form-group">
            <div class="form-label-group">
              <input type="number" id="inputEmail" class="form-control" placeholder="Account No." name="uemail" required="required" autofocus="autofocus">
              <label for="inputEmail">Account No.</label>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-group">
              <input type="password" id="inputPassword" class="form-control" name="password" placeholder="Password" required="required">
              <label for="inputPassword">Password</label>
            </div>
          </div>
		  <p class="text-center text-danger"><?php echo $swiftbank_failure; ?></p>
          <div class="form-group">
            <div class="checkbox">
              <label>
                <input type="checkbox" value="remember-me">
                Remember Password
              </label>
            </div>
          </div>
           <button class="btn btn-info btn-block" type="submit" name="login">Login</button>
        </form>
        <div class="text-center">
          <a class="d-block small mt-3" href="signup">Register an Account</a>
          <a class="d-block small" href="passwordReset">Forgot Password?</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

</body>

</html>
