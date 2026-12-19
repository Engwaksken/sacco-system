<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
$swiftbank_confuser ??= null;
date_default_timezone_set('Africa/Lagos');
if (isset($_POST['swiftbank_searchuser'])) {
    $swiftbank_useraccno = $_POST['swiftbank_useraccno'];
$swiftbank_fetchuser = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$swiftbank_useraccno'");
		$swiftbank_numu=mysqli_fetch_array($swiftbank_fetchuser);
		if($swiftbank_numu>0){
		$uid = htmlspecialchars($swiftbank_numu['id'], ENT_QUOTES, 'UTF-8');
		$file = htmlspecialchars($swiftbank_numu['file'], ENT_QUOTES, 'UTF-8');
		$fn = htmlspecialchars($swiftbank_numu['fname'], ENT_QUOTES, 'UTF-8');
		$ln = htmlspecialchars($swiftbank_numu['lname'], ENT_QUOTES, 'UTF-8');
		$uaccno = htmlspecialchars($swiftbank_numu['accno'], ENT_QUOTES, 'UTF-8');
		$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$user = "$fn  $ln";
		if($file<=0){
		$file = 'user.jpg';
		}
		$swiftbank_confuser = true;
		}}
if (isset($_POST['swiftbank_signupu'])) {
		$id = $_POST['id'];
		$pkg = $_POST['swiftbank_pkg'];
		$swift_user = $_POST['swiftbank_user'];
		$accno=$_POST['swiftbank_accno'];
		$user_no = $_POST['swiftbank_uid'];
		$a=date('Y-m-d');
		$rsfname = $_SESSION['swiftbank_fname'];
		$rslname = $_SESSION['swiftbank_lname'];
		$regby = "$rsfname ' '$rslname";
		$atbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_pkgsign = mysqli_query($swiftbank_con,"INSERT INTO sacco(pkg,swift_user,accno,user_no,posting_date,regby,atbranch) values('$pkg','$swift_user','$accno','$user_no','$a','$regby','$atbranch')");
		if($swiftbank_pkgsign){
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = 'Savings account creation successful!';
		}
}
	
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h6 class="h3 mb-0 text-gray-800"><i class='fas fa-user-plus'></i> New Savings Package</h6>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-arrow-left"></i> Back</a></li>
				  </ol>
          </div>
		  
		  <!---- alert box ---->
			<?php
			if($swiftbank_dog_ == true): ?>
			<div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
						<h6><i class="fas fa-check"></i><b> Success!</b></h6>
                    <?php echo $swiftbank_alert_; ?>
             </div>
			 <?php endif; ?>
			 <!---- end alert ---->
		  
          <!-- Row -->
            <div class="row">
            <!-- Message -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
				  <!----- sms path ----->
				  <div class="col-lg-5 mx-auto mb-4">
				  <?php if($swiftbank_confuser!=true): ?>
				  <form action="" method="post">
					<div class="subject">
                        <div class='input-group mb-3'>
                        <input class="form-control" type="text" name="swiftbank_useraccno" placeholder="Account Number">
                        <button class="btn btn-success btn-space float-right ml-2" name="swiftbank_searchuser" type="submit"><i class="fas fa-arrow-right"></i> Continue</button>
					</form>
					<?php else: ?>
					<form action="" method="post" class="text-center">
					<img src="../uploads/<?php echo $file; ?>" style="height:130px; width:120px; border-radius:10px;" ><br>
					<h4 class="mb-2 mt-2"><?php echo $user; ?></h4>
					<input class="form-control" type="text" name="swiftbank_user" value="<?php echo $user; ?>" hidden>
					<input class="form-control" type="text" name="swiftbank_accno" value="<?php echo $uaccno; ?>" hidden>
					<input class="form-control" type="text" name="swiftbank_uid" value="<?php echo $uid; ?>" hidden>
					<select class="form-control mb-3" name="swiftbank_pkg" required>
					<option selected disabled>Select Savings Type</option>
					<?php 
					$swiftbank_saveret= mysqli_query($swiftbank_con,"SELECT * FROM savingspro");
					$swiftbank_savenum=mysqli_fetch_array($swiftbank_saveret);
					if($swiftbank_savenum>0)
					{
					foreach($swiftbank_saveret as $swiftbank_saveret)
					{	?>
						<option><?php echo $swiftbank_saveret['packagen']; ?></option>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
					</select>
                        <a href="#" class="btn btn-success btn-space btn-block float-right ml-2" data-toggle="modal" data-target="#confSign" id="#modalLong"><i class="fas fa-arrow-right"></i> Continue</a>
						
						<div class="modal fade" id="confSign" tabindex="-1" role="dialog"
						aria-labelledby="exampleModalLongTitle" aria-hidden="true">
						<div class="modal-dialog" role="document">
						  <div class="modal-content">
							<div class="modal-header bg-gradient-light">
							  <h5 class="modal-title" id="exampleModalLongTitle">Confirm</h5>
							  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							  </button>
							</div>
							<div class="modal-body">
							<p>Sure to sign up user for a new savings package?</p>
							<button class="btn btn-success btn-space float-right ml-2" name="swiftbank_signupu" type="submit"><i class="fas fa-check"></i> Yes, Continue</button>
							</div>
						  </div>
						</div>
					  </div>
					</form>
					<?php endif; ?>
                    </div>
                 </div>
                </div>
				</div>
				</div>
				</div>
				<!---- end message ----->	
					
                </div>
                  </div>
                </div>
              </div>
          <!--Row-->

        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>