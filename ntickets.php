<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
include ('sidebar.php');
date_default_timezone_set('Africa/Lagos');
$adate=date('Y-m-d');
	if(isset($_POST['swiftbank_send'])){;
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$sender = filter_var($_SESSION['emailaddress'], FILTER_SANITIZE_STRING);
	$fn = $_SESSION['name'];
	$ln = $_SESSION['name2'];
	$user = "$fn ' '$ln";
	$file = filter_var($_SESSION['userphoto'], FILTER_SANITIZE_STRING);
	$recipient = filter_var('1', FILTER_SANITIZE_STRING);
	$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
	$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
	$posting_date = $adate;
	$swiftbank_msg = mysqli_query($swiftbank_con,"INSERT INTO messages(sender,user,file,recipient,subject,emailbody,posting_date) values('$sender','$user','$file','$recipient','$subject','$emailbody','$posting_date')");
	if($swiftbank_msg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Message sent successfully!';
	}
	}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
		  <a href="inbox" class="btn btn-danger btn-sm float-right"><i class="fas fa-arrow-left"></i> Inbox <i class="fas fa-envelope"></i></a>
        </ol>
	<?php if($swiftbank_dog_ == true): ?>
	<div class="alert alert-success alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
    </div>
	<?php else: ?>
	<?php endif; ?>
	<div class="container">
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center">SUBMITTING A NEW SUPPORT TICKET</div>
		<div class="card-body">
		<form action="" method="post">
		<input class="form-control mb-3" type="text" name="swiftbank_subject" placeholder="Subject" required>
		<textarea class="form-control mb-3" name="swiftbank_emailbody" rows="6" placeholder="Your Message"></textarea>
		<button class="btn btn-info btn-space float-right" name="swiftbank_send" type="submit"><i class="fas fa-paper-plane"></i> Send</button>
		</form>
		</div>
	</div>
</div>
  <br>
</div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>