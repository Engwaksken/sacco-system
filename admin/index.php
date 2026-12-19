<?php
 session_start();
require_once('dbconnect.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$failure ??= null;
date_default_timezone_set('Africa/Nairobi');
//system settings...
	$swiftbank_sysset=mysqli_query($swiftbank_con, "SELECT * FROM settings");
	if($swiftbank_sysset){
	$swiftbank_sysrow = $swiftbank_sysset->fetch_array();
	$swiftbank_syslogo = htmlspecialchars($swiftbank_sysrow['file'], ENT_QUOTES, 'UTF-8');
	}
if(isset($_POST['swiftbank_login']))
{
$email=$_POST['email'];
$password=md5($_POST['password']);
$ret= mysqli_query($swiftbank_con,"SELECT * FROM employees WHERE email='$email' AND password='$password'");
$num=mysqli_fetch_array($ret);
if($num>0)
{
$extra="dashboard.php";
$_SESSION['swiftbank_login']=$_POST['email'];
$_SESSION['swiftbank_id']=$num['id'];
$_SESSION['swiftbank_fname']=$num['fname'];
$_SESSION['swiftbank_lname']=$num['lname'];
$_SESSION['swiftbank_staffid']=$num['staffid'];
$_SESSION['swiftbank_userphoto']=$num['file'];
$_SESSION['swiftbank_addcus']=$num['addcus'];
$_SESSION['swiftbank_edcus']=$num['edcus'];
$_SESSION['swiftbank_addep']=$num['adddep'];
$_SESSION['swiftbank_addwit']=$num['addwit'];
$_SESSION['swiftbank_addloan']=$num['addloan'];
$_SESSION['swiftbank_recrep']=$num['recrep'];
$_SESSION['swiftbank_genrep']=$num['genrep'];
$_SESSION['swiftbank_accmsg']=$num['accmsg'];
$_SESSION['swiftbank_mgexp']=$num['mgexp'];
$_SESSION['swiftbank_branch']=$num['branch'];
$uri=rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
echo '<script>window.location="dashboard";</script>';
}
else
{
$failure = "Invalid username or password";
}
}
	if($_SESSION['swiftbank_login']==true){
	echo '<script>window.location="dashboard"</script>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="../uploads/<?php echo $swiftbank_syslogo; ?>" rel="icon">
  <title>Admin - Login</title>
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">
<script src='js/submit_reset_loader.js' type='text/javascript'></script>
  <!-- Login Content -->
    <div class="row justify-content-center">
        <div class="card shadow-sm my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="login-form">
                  <div class="text-center">
				  <img src="../uploads/<?php echo $swiftbank_syslogo; ?>" height="70" width="100"><br>
                    <h1 class="h4 text-gray-900 mb-4"><span class="text-danger">Rokhrate </span><span class="text-primary"> </span></h1>
                  </div>
                  <form action="" method="post" class="user">
                    <div class="form-group">
                      <input type="email" class="form-control" name="email" autofocus="autofocus"
                        autocomplete="off" placeholder="Enter Email Address">
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>
					<p class="text-center text-danger"><?php echo $failure; ?></p>
                    <div class="form-group">
                      <div class="custom-control custom-checkbox small" style="line-height: 1.5rem;">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember
                          Me</label>
                      </div>
                    </div>
                    <div class="form-group">
                      <input type="submit" name="swiftbank_login" value="Login" class="btn btn-primary btn-block">
                    </div>
                  </form>
                  <hr>
                  <div class="text-center">
                    <a class="font-weight-bold small" href="_reset_password">Forgot Password?</a>
                  </div>
                  <div class="text-center">
                  </div>
                </div>
              </div>
          </div>
      </div>
    </div>
  </div>
  <!-- Login Content -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
</body>

</html>