<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
include ('sidebar.php');
date_default_timezone_set('Africa/Lagos');
$adate=date('Y-m-d');
	if(isset($_POST['swiftbank_send'])){;
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$sender = filter_var($_POST['swiftbank_sender'], FILTER_SANITIZE_STRING);
	$user = filter_var($_POST['swiftbank_user'], FILTER_SANITIZE_STRING);
	$file = filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
	$recipient = filter_var($_POST['swiftbank_recipient'], FILTER_SANITIZE_STRING);
	$subject = 'FIXED DEPOSIT REQUEST';
	$amt = filter_var($_POST['swiftbank_amt'], FILTER_SANITIZE_STRING);
	$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
	$posting_date = filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
	$swiftbank_msg = mysqli_query($swiftbank_con,"INSERT INTO messages(sender,user,file,recipient,subject,emailbody,posting_date) values('$sender','$user','$file','$recipient','$subject','$emailbody','$posting_date')");
	if($swiftbank_msg)
	{
		$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
		$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['transfee'];//transaction fee...
		}
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'Fixed Deposit Enquiry and Application';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$type = 'Fxd';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,type,posting_date) values('$swift_note','$swift_amt','$status','$user','$type','$a')");
		if($msgss){
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = 'Request sent successfully!';
		}
	}
	}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
	<div class="container">
	<div class="card mx-auto mt-3">
	<div class="card-header bg-dark text-white text-center">NEW FIXED DEPOSIT REQUEST</div>
		<div class="card-body">
		<form action="" method="post">
		<input class="form-control" type="text" name="swiftbank_sender" value="<?php echo $_SESSION['emailaddress'];?>" hidden>
		<input class="form-control" type="text" name="swiftbank_user" value="<?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" hidden>
		<input class="form-control" type="text" name="swiftbank_file" value="<?php echo $_SESSION['userphoto'];?>" hidden >
		<input type="number" name="swiftbank_recipient" value="1" hidden required>
		<input class="form-control mb-3" type="text" name="swiftbank_amt" placeholder="Deposit Amount" required>
		<textarea class="form-control mb-3" name="swiftbank_emailbody" rows="6" placeholder="Your Message"></textarea>
		<input type="text" name="swiftbank_posting_date" value="<?php echo $adate; ?>" hidden> 
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-success alert-dismissible" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			<span aria-hidden="true">&times;</span></button>
			<?php echo $swiftbank_alert_; ?>
		</div>
		<?php else: ?>
		<?php endif; ?>
		<button class="btn btn-info btn-space float-right" name="swiftbank_send" type="submit"><i class="fas fa-paper-plane"></i> Send</button>
		</form>
		</div>
	</div>
</div>
  <br>
</div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>