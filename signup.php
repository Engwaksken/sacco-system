<?php session_start();
require_once('dbconnect.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_syslogo ??= null;
date_default_timezone_set('Africa/Nairobi');
require_once('AfricasTalkingGateway.php');
//$swiftbank_numbers = substr(uniqid('', true), -8);
$swiftbank_numbers = substr(uniqid('', true), -5);
$swiftbank_suffix = substr(uniqid('', true), -3,8);
//maka ideba aha...
if(isset($_POST['swiftbank_regsubmit']))
{
    
	$fname=filter_var($_POST['fname'], FILTER_SANITIZE_STRING);
	$lname=filter_var($_POST['lname'], FILTER_SANITIZE_STRING);
	
	$birthdate=filter_var($_POST['birthdate'], FILTER_SANITIZE_STRING);
	$gender=filter_var($_POST['gender'], FILTER_SANITIZE_STRING);
	$state=filter_var($_POST['state'], FILTER_SANITIZE_STRING);
	$contact=filter_var($_POST['contact'], FILTER_SANITIZE_STRING);
		$nin=filter_var($_POST['nin'], FILTER_SANITIZE_STRING);
		$nin_file=filter_var($_POST['nin_file'], FILTER_SANITIZE_STRING);
	$occupation=filter_var($_POST['occupation'], FILTER_SANITIZE_STRING);
	$address=filter_var($_POST['address'], FILTER_SANITIZE_STRING);
	$bnk=filter_var($_POST['bnk'], FILTER_SANITIZE_STRING);
	$bnkno=filter_var($_POST['accno'], FILTER_SANITIZE_STRING);
	$accname=filter_var($_POST['accname'], FILTER_SANITIZE_STRING);
	$nok=filter_var($_POST['nok'], FILTER_SANITIZE_STRING);
	$nokrelationship=filter_var($_POST['nokrelationship'], FILTER_SANITIZE_STRING);
	$nokcontact=filter_var($_POST['nokcontact'], FILTER_SANITIZE_STRING);
	$email=filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ? mysqli_real_escape_string($swiftbank_con, trim($_POST['email'])) : '';
	$swiftb_suffix = $swiftbank_suffix;
	$swiftb_prefix = $swiftbank_numbers;
	$accno="$swiftb_suffix$swiftb_prefix";
	$password=md5($_POST['password']);
	$password2=md5($_POST['password2']);
	$a=date('Y-m-d');
	if($password == $password2){
//	$msg=mysqli_query($swiftbank_con,"insert into users(fname,lname,email,accno,password,posting_date) values('$fname','$lname','$email','$accno','$password','$a')");
	$msg=mysqli_query($swiftbank_con,"insert into users(fname,lname,birthdate,gender,state,email,contact,nin,occupation, bnk,accno,accname,nok,nokrelationship,nokcontact,address,password,posting_date) values('$fname','$lname','$birthdate','$gender','$state','$email','$contact','$nin','$occupation', '$bnk','$accno','$accname','$nok','$nokrelationship','$nokcontact','$address','$password','$a')");
//sending sms 
/*$message ="Hello".'$fname'." Thank you for registering for a loan, you can now login using your ACNo and password!";
    $username = defined('AT_USERNAME') ? AT_USERNAME : 'sandbox';
    $apikey = defined('AT_APIKEY') ? AT_APIKEY : '';
    $recipients=$contact;
    $gateway =new AfricasTalkingGateway($username, $apikey, "sandbox");
    $gateway ->sendMessage($recipients, $message);*/
if($msg)
{

$password=md5($_POST['password']);
$accnoss=$accno;
$ret= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$accnoss' and password='$password'");
$num=mysqli_fetch_array($ret);
if($num>0)
{
//logging user in...
$extra="dashboard.php";
$_SESSION['login']=$num['accno'];
$_SESSION['id']=$num['id'];
$_SESSION['name']=$num['fname'];
$_SESSION['name2']=$num['lname'];
$_SESSION['emailaddress']=$num['email'];
$_SESSION['userphoto']=$num['file'];
$host=$_SERVER['HTTP_HOST'];
$uri=rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
//notifier begins...
$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
		$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['transfee'];//transaction fee...
		}
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'New User Registration';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$type = 'Nu';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,type,posting_date) values('$swift_note','$swift_amt','$status','$user','$type','$a')");
	//email notify website admiistrator...
		$res = mysqli_query($swiftbank_con,"SELECT * FROM admin");
		$num=mysqli_fetch_array($res);
		if($num>0){
		$adminemail=$_POST['admemail'];
		}
	$to = $adminemail;
    $subject = "New Signup";
    $msg = "A new customer has signed up:  ".$fname." ".$lname."";
    $msg = wordwrap($msg,70);
    $headers = "From: noreply@ceridian.com";
    mail($to, $subject, $msg, $headers);
echo '<script>window.location="dashboard";</script>';
}
}
}
else{
	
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
 <link href="https://sacco.kemmytech.com/uploads/<?php echo $swiftbank_syslogo; ?>" rel="icon">
  <title>Register new account</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body class="bg-dark">

  <div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-header">Register an Account</div>
      <div class="card-body">
        <form action="" method="post">
          <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" id="firstName" name="fname" class="form-control" placeholder="First name" required="required" autofocus="autofocus">
                  <label for="firstName">First name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" id="lastName" name="lname" class="form-control" placeholder="Last name" required="required">
                  <label for="lastName">Last name</label>
                </div>
              </div>
            </div>
          </div>
          <label for="gender"> Select your gender</label>
           <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
<select name="gender" class="form-control" required="required>
	<option value="none" selected>Gender</option>
<option value="male">Male</option>
	<option value="female">Female</option>
	<option value="other">other</option>
</select>
</div>
</div>

        <div class="col-md-6">
        
                <div class="form-label-group">
              <input type="date" name="birthdate" id="birthdate" class="form-control" placeholder="Your Date of Birth" required="required">
              <label for="birthdate">Date of Birth</label>
            </div>
          </div>
            </div>
          </div>
          
          
          <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="contact" id="inputContact" class="form-control" placeholder="+256784........" required="required">
                  <label for="inputContact">Telphone Number: +256784........</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="nin" id="nin" class="form-control" placeholder="National ID NIN">
                  <label for="nin">National ID NIN</label>
                </div>
              </div>
              
           </div>
           </div>
         
           <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
             
                 <p><b>Kindly Upload your National ID here: </b></p> 
               
              </div>
              <div class="col-md-6">
                
                  <input type="file" name="nin_file" id="nin_file" class="form-control" placeholder="Upload ID">
                  <label for="nin_file"></label>
                
              </div>
           </div>
           </div>
          <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="address" id="address" class="form-control" placeholder="District" required="required">
                  <label for="address">District</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="state" id="state" class="form-control" placeholder="State/ Country" required="required">
                  <label for="state">State/Country</label>
                </div>
              </div>
              
           </div>
           </div>
               <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="occupation" id="occupation" class="form-control" placeholder="Occupation" required="required">
                  <label for="occupation">Occupation</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="bnk" id="bnk" class="form-control" placeholder="Bank Name (optional)">
                  <label for="bnk">Bank Name (optional)</label>
                </div>
              </div>
              
           </div>
           </div>
                <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="accno" id="accno" class="form-control" placeholder="Bank Account Number (optional)">
                  <label for="accno">Bank Account Number (optional)</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="accname" id="accname" class="form-control" placeholder="Account Name (optional)">
                  <label for="accname">Account Name (optional)</label>
                </div>
              </div>
              
           </div>
           </div>
           <div class="form-group">
            <div class="form-label-group">
              <input type="text" name="nok" id="nok" class="form-control" placeholder="Next of Kin Name" required="required">
              <label for="nok">Next of Kin Name</label>
            </div>
          </div>
                <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="nokrelationship" id="nokrelationship" class="form-control" placeholder="Next of Kin Relationship" required="required">
                  <label for="nokrelationship">Next of Kin Relationship</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="text" name="nokcontact" id="nokcontact" class="form-control" placeholder="Next of Kin Contact" required="required">
                  <label for="nokcontact">Next of Kin Contact</label>
                </div>
              </div>
              
           </div>
           </div>
         
     
          <div class="form-group">
            <div class="form-label-group">
              <input type="email" name="email" id="inputEmail" class="form-control" placeholder="Email address (optional)">
              <label for="inputEmail">Email address (optional)</label>
            </div>
          </div>
          <div class="form-group">
            <div class="form-row">
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Password" required="required">
                  <label for="inputPassword">Password</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-label-group">
                  <input type="password" name="password2" id="confirmPassword" class="form-control" placeholder="Confirm password" required="required">
                  <label for="confirmPassword">Confirm password</label>
                </div>
              </div>
			  <input hidden name="accno" value="20<?php echo $swiftbank_numbers; ?>" >
            </div>
          </div>
		  <button type="submit" class="btn btn-primary btn-block" name="swiftbank_regsubmit">Register</button>
        </form>
        <div class="text-center">
          <a class="d-block small mt-3" href="./">Login instead</a>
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
