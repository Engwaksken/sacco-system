<?php session_start();
require_once('dbconnect.php');
date_default_timezone_set('Africa/Lagos');
// maka mbanye
	$swiftbank_dog = false;
	$swiftbank_failure = "";
	$swiftbank_scolor = "red";
	$swiftbank_final = '';
	$swiftbank_success = '';
	$swiftbank_pin = mt_rand(); //when uploaded to server use: $pin = bin2hex(openssl_random_pseudo_bytes(50));
	//eneter email to reset password
if(isset($_POST['swiftbank_resetp']))
	{
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE email='$email' AND spd!='susp1'");
	$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
if($swiftbank_num>0)
	{
	$swiftbank_pin = mt_rand();
	$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$passky=$swiftbank_pin;
	$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO  passreset(email,passky) VALUES('$email','$passky')");
if($swiftbank_msg){
	//if email exists, then send email to user
	$to = $email;
	$subject = "Password Reset PIN";
	$msg = "Your password reset PIN is ".$passky.". Please ignore this message if you have not initiated the reset. Thank you.";
	$msg = wordwrap($msg,70);
	$headers = "From: noreply@yourdomain.com";
	mail($to, $subject, $msg, $headers);
	$swiftbank_failure = "Enter the PIN sent to your email!";
	$swiftbank_scolor = "green";
	$swiftbank_dog = true;
	}
	}
	else
	{
	$swiftbank_failure = "The email does not exist";

	}
	}
//confirm PIN sent to user's email
if(isset($_POST['swiftbank_confirmp']))
{
	$passky = filter_var($_POST['swiftbank_passky'], FILTER_SANITIZE_STRING);
	$password = filter_var($_POST['swiftbank_password'], FILTER_SANITIZE_STRING);
	$password2 = filter_var($_POST['swiftbank_password2'], FILTER_SANITIZE_STRING);
	if($password!=$password2) //checking whether passwords match
	{
		$swiftbank_failure = 'Passwords did not match';
		$swiftbank_dog = true;
	}
	else //checking whether token exists
	{
	$swiftbank_msg = mysqli_query($swiftbank_con,"SELECT * FROM passreset WHERE passky='$passky'");
	$swiftbank_num=mysqli_fetch_array($swiftbank_msg);
	if($swiftbank_num>=1){ //updating user password if token exists
	$email = $swiftbank_num['email'];
	$password = md5($_POST['swiftbank_password']);
	$swiftbank_ret = mysqli_query($swiftbank_con,"UPDATE users SET password='$password' WHERE email='$email' AND spd!='susp1'");
	if($swiftbank_ret){
		$swiftbank_final = true;
		$swiftbank_success = "Your password has been reset <br><br> <a href='./' class='btn btn-info' >Login here</a>";
		$swiftbank_color = "green";
			}
		}
		else{
	$swiftbank_failure = 'You have entered incorrect PIN';
	$swiftbank_dog = true;
		}
	}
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

  <title>User - Login to account</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body class="bg-dark">

  <div class="container">
    <div class="card card-login mx-auto mt-5">
      <div class="card-header">Reset Password</div>
      <div class="card-body">
	  <?php if($swiftbank_final!=true): ?>
	  <?php if($swiftbank_dog!=true): ?>
        <form action="" method="post">
          <div class="form-group">
            <div class="form-label-group">
              <input type="email" id="inputEmail" class="form-control" placeholder="Your email address" name="swiftbank_email" required="required" autofocus="autofocus">
              <label for="inputEmail">Your email address</label>
            </div>
          </div>
		  <p class="text-center text-danger"><?php echo $swiftbank_failure; ?></p>
           <button class="btn btn-info btn-block" type="submit" name="swiftbank_resetp">Continue</button>
        </form>
		<?php else: ?>
		<form action="" method="post">
		<p class="text-center text-danger"><?php echo $swiftbank_failure; ?></p>
          <div class="form-group">
            <div class="form-label-group">
              <input type="password" id="inputPin" class="form-control" name="swiftbank_passky" placeholder="PIN" required="required">
              <label for="inputPin">PIN</label>
            </div>
          </div>
          
		  <div class="form-group">
            <div class="form-label-group">
              <input type="password" id="inputPassword" class="form-control" name="swiftbank_password" placeholder="New Password" required="required">
              <label for="inputPassword">New Password</label>
            </div>
          </div>
		  
		  <div class="form-group">
            <div class="form-label-group">
              <input type="password" id="confirmPassword" class="form-control" name="swiftbank_password2" placeholder="Confirm Password" required="required">
              <label for="confirmPassword">Confirm Password</label>
            </div>
          </div>
           <button class="btn btn-info btn-block" type="submit" name="swiftbank_confirmp">Finish</button>
        </form>
		<?php endif; ?>
        <div class="text-center">
          <a class="d-block small mt-3" href="./">Login instead</a>
        </div>
		<?php else: ?>
		<div class='text-center'>
		<?php echo $swiftbank_success; ?>
		</div>
		<?php endif; ?>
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
