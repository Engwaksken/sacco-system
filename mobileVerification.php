<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
$swiftbank_failed ??= null;
include ('sidebar.php');
$user_accno= $_SESSION['login'];
//confirm PIN sent to user's email
if(isset($_POST['swiftbank_verify']))
{//checking whether token exists
	$veriphone = filter_var($_POST['swiftbank_vericode'], FILTER_SANITIZE_STRING);
	$swiftbank_msg = mysqli_query($swiftbank_con,"SELECT * FROM mobilev WHERE veriphone='$veriphone' AND accno='$user_accno'");
	$swiftbank_num=mysqli_fetch_array($swiftbank_msg);
	if($swiftbank_num>=1){ //updating user password if token exists
	$swiftbank_valid = $swiftbank_num['veriphone'];
	$swiftbank_ret = mysqli_query($swiftbank_con,"UPDATE users SET veriphone='$swiftbank_valid' WHERE accno='$user_accno'");

	
	
	if($swiftbank_ret){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Thank you! Your phone number has been verified. <br><br> <a href='dashboard' class='btn btn-info' >Return</a>";
		}
	}
		else{
	$swiftbank_failed = true;
	$swiftbank_failure = 'Verification failed - INCORRECT CODE';
		}
	}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        
	<div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-body">
	  <?php if($swiftbank_dog_==false): ?>
        <form action="" method="post">
            <div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text">S-</span></div>
                <input type="number" step="any" class="form-control" name="swiftbank_vericode" autofocus="autofocus" placeholder="Enter Code" required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
                </div>
				 <?php if($swiftbank_failed==true): ?>
				 <p class="text-center text-danger"><?php echo $swiftbank_failure; ?></p>
				 <?php else: ?>
				 <?php endif; ?>
                <button type="submit" name="swiftbank_verify" class="btn btn-dark btn-block">Verify >></button>
		</form>
		<?php else: ?>
		<h5 class="text-center text-success"><?php echo $swiftbank_alert_; ?></h5>
		<?php endif; ?>
		</div>
      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>