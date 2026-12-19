<?php
session_start();
require_once('dbconnect.php');
//system settings...
	$swiftbank_sysset=mysqli_query($swiftbank_con, "SELECT * FROM settings");
	if($swiftbank_sysset>0){
	$swiftbank_sysrow = $swiftbank_sysset->fetch_array();
	$swiftbank_syslogo = htmlspecialchars($swiftbank_sysrow['file'], ENT_QUOTES, 'UTF-8');
	}
// maka mbanye
	$swiftbank_dog = false;
	$swiftbank_failure = "";
	$swiftbank_scolor = "red";
	$swiftbank_final = '';
	$swiftbank_success = '';
	$swiftbank_pin = mt_rand(); //when uploaded to server use: $pin = bin2hex(openssl_random_pseudo_bytes(50));
	//eneter email to reset password
if(isset($_POST['swiftbank_resetpas']))
	{
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM employees WHERE email='$email'");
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
	$swiftbank_failure = "Unknown error occured";

	}
	}
//confirm PIN sent to user's email
if(isset($_POST['swiftbank_confirm1']))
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
	$swiftbank_ret = mysqli_query($swiftbank_con,"UPDATE employees SET password='$password' WHERE email='$email'");
	if($swiftbank_ret){
		$swiftbank_final = true;
		$swiftbank_success = "Your password has been reset <br><br> <a href='./' class='btn btn-primary' >Login here</a>";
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
  <link href="img/logo/logo.png" rel="icon">
  <title>Admin - Reset Password</title>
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
                    <h1 class="h4 text-gray-900 mb-4"><span class="text-danger">Swift</span><span class="text-primary">Bank</span></h1>
                  </div>
				  <?php if($swiftbank_final!=true): ?>
				  <?php if($swiftbank_dog!=true): ?>
                  <form action="" method="post" class="user text-center">
				  <p>Enter your email address.</p>
                    <div class="form-group">
                      <input type="email" class="form-control" name="swiftbank_email" autofocus="autofocus"
                        autocomplete="off" placeholder="Enter Email Address">
                    </div>
					<p class="text-center text-danger"><?php echo $swiftbank_failure; ?></p>
                    <div class="form-group">
                    </div>
                    <div class="form-group">
                      <input type="submit" name="swiftbank_resetpas" value="Continue" class="btn btn-primary btn-block">
                    </div>
                  </form>
                  <hr>
				  <?php else: ?>
				  <!--- confirming ---->
				<form action="" method="post" <?php echo $swiftbank_final; ?>>
				<div class="text-center text-danger"><?php echo $swiftbank_failure; ?></div>
                    <div class="form-group">
						<input type="password" class="form-control" name="swiftbank_passky" class="form-control" placeholder="PIN" autocomplete="off" required>
                    </div>
					<div class="form-group">
                        <input class="form-control" name="swiftbank_password" type="password" placeholder="Password" autocomplete="off" required>
                    </div>
					<div class="form-group">
                        <input class="form-control" name="swiftbank_password2" type="password" placeholder="Confirm Password" autocomplete="off" required>
                    </div>
                    
                    <div class="form-group">
                        
                    </div>
                    <button type="submit" name="swiftbank_confirm1" class="btn btn-primary btn-block">Finish</button>
                </form>
				<?php endif; ?>
                  <div class="text-center">
                    <a class="font-weight-bold small" href="./">Login instead</a>
                  </div>
				  <?php else: ?>
				  <div class='text-center'>
				  <?php echo $swiftbank_success; ?>
				  </div>
				  <?php endif; ?>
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