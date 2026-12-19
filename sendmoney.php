<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_limitation ??= null;
include ('sidebar.php');
$swiftbank_transcode = mt_rand();
	$swiftbank_conf_ = false;
	//Transfer money...
	if(isset($_POST['swiftbank_etransfear']))
	{
	//fetching transaction fees...
	$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
	$swiftbank_nums=mysqli_fetch_array($sqlresponses);
	if($swiftbank_nums>0){
	$swiftbank_currencys=$swiftbank_nums['currency'];//transaction fee...
	$swiftbank_minbals=$swiftbank_nums['minbal'];//minimum account balance...
	$swiftbank_transfees=$swiftbank_nums['transfee'];//transaction fee...
		}	
	//verifying account details...
	$swiftbank_accno=$_POST['swiftbank_accno'];
	$depositRequest=$_POST['swiftbank_depositRequest'];
	$user = $_POST['swiftbank_euser'];
	$res = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$swiftbank_accno'");
	$num=mysqli_fetch_array($res);
	if($num>0){
	$swiftbank_conf_ = true;
	$swiftbank_email_con=$num['accno'];
	$swiftbank_fname_con=$num['fname'];
	$swiftbank_lname_con=$num['lname'];
	$depositRequest=$_POST['swiftbank_depositRequest'];
	}
}
	//transfer proper...
	if(isset($_POST['swiftbank_etransfers']))
	{//credit...
	$withdrawalRequest=$_POST['swiftbank_depositRequest'];
	$ab=$accountbalance;
	$sqlresponse = mysqli_query($swiftbank_con,"SELECT * FROM settings");
	$swiftbank_num=mysqli_fetch_array($sqlresponse);
		if($swiftbank_num>0){
		$swiftbank_currency=$swiftbank_num['currency'];//transaction fee...
		$swiftbank_minbal=$swiftbank_num['minbal'];//minimum account balance...
		$swiftbank_transfee=$swiftbank_num['fundtransfer'];//transaction fee...
		}
	$swiftbank_totalwith = $withdrawalRequest+$swiftbank_transfee;//withdrawal amt plus transaction fee...
	$swiftbank_newending = $ab-$swiftbank_totalwith;
	if($swiftbank_newending<$swiftbank_minbal){
		$swiftbank_limitation = true;
	}else{//////////////////////////////////////cred.../
	$email=$_POST['swiftbank_email'];
	$depositRequest=$_POST['swiftbank_depositRequest'];
	$depositeAmount=$_POST['swiftbank_depositRequest'];
	$method=$_POST['swiftbank_method'];
	$type=$_POST['swiftbank_type'];
	$statuse=$_POST['swiftbank_statuse'];
	$user = $_POST['swiftbank_euser'];
	$file=$_POST['swiftbank_file'];
	$a=date('Y-m-d');
	$transby = 'Customer';
	$transcode = "UTR-$swiftbank_transcode";
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,depositRequest,depositeAmount,type,method,statuse,user,posting_date,file,transby,transcode) VALUES('$email','$depositRequest','$depositeAmount','$type','$method','$statuse','$user','$a','$file','$transby','$transcode')");
	if($msg)
	{//////////////////////////////////////////debit...//
	$depositRequest=$_POST['swiftbank_depositRequest'];
	$sent=$_POST['swiftbank_depositRequest'];
	$method=$_POST['swiftbank_method'];
	$type=$_POST['swiftbank_outgoing'];
	$statuse=$_POST['swiftbank_statuse'];
	$file=$_POST['swiftbank_file'];
	$a=date('Y-m-d');
	$sender=$_POST['swiftbank_user_id'];
	$email=$_POST['swiftbank_accno'];
	$user = $_POST['swiftbank_user'];
	$euser = $_POST['swiftbank_euser'];
	$cum_int = $_POST['swiftbank_cum_int'];
	$transby = 'Customer';
	$transcode = "UTR-$swiftbank_transcode";
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(depositRequest,sent,method,type,statuse,file,posting_date,sender,email,user,euser,cum_int,transby,transcode) VALUES('$depositRequest','$sent','$method','$type','$statuse','$file','$a','$sender','$email','$user','$euser','$cum_int','$transby','$transcode')");
	if($msg)
	{/////////////////////////////////////////
		$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
		$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['fundtransfer'];//transaction fee...
		}////////////////////////////////////
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'Customer to Customer Fund Transfer';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$accno = $_SESSION['login'];
		$type = 'PtoP';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,accno,type,posting_date) values('$swift_note','$swift_amt','$status','$user','$accno','$type','$a')");
		if($msgss){
			echo '<script>window.location="dashboard";</script>';
				}
			}
		}
	}
}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
          </li>
        </ol>
	<?php if($swiftbank_limitation==false): ?>
	<div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-header bg-dark text-white text-center">SEND MONEY</div>
      <div class="card-body">
	  <?php if($swiftbank_conf_==false): ?>
        <form action="" method="post">
            <div class="input-group mb-3"> 
				<input type="number" class="form-control" name="swiftbank_accno" placeholder="Acc No." autofocus="autofocus" required><br>
				<input type="text" class="form-control" name="swiftbank_euser" placeholder="Account name" required>
                </div>
				<div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><?php echo $swiftbank_syscurrency; ?></span></div>
				<input type="number" class="form-control" name="swiftbank_depositRequest" placeholder="Transfer Amount" required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				</div>
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_etransfear" class="btn btn-dark btn-block">Continue>></button>
			</div>
		</form>
		<?php else: ?>
		<h4><i class="fas fa-exclamation-triangle text-danger"></i> Transfer <strong class="text-danger"><?php echo $swiftbank_currencys; ?><?php echo $_POST['swiftbank_depositRequest']; ?></strong> to <?php echo $swiftbank_fname_con; ?> <?php echo $swiftbank_lname_con; ?></h4>
		<p><i class="fas fa-stamp text-primary"></i> Transaction fee of <span class="text-danger"> <?php echo $swiftbank_currencys; ?><?php echo $swiftbank_transfees; ?></span> applies.</p>
		<br>
		<form action="" method="post">
            <div class="input-group mb-3">
				<input hidden type="number" class="form-control" name="swiftbank_email" value="<?php echo $_POST['swiftbank_accno']; ?>" placeholder="Acc No." required>
				<input hidden type="number" class="form-control" name="swiftbank_accno" value="<?php echo $_SESSION['login'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_useremail" value="<?php echo $_SESSION['emailaddress'];?>" placeholder="">
                <input hidden type="text" class="form-control" name="swiftbank_euser" value="<?php echo $swiftbank_fname_con; ?> <?php echo $swiftbank_lname_con; ?>" placeholder="Account name" required>
				<input hidden type="text" class="form-control" name="swiftbank_user" value="<?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_file" value="<?php echo $_SESSION['userphoto'];?>">
				<input hidden type="text" class="form-control" name="swiftbank_type" value="Transfer from <?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_outgoing" value="Transfer to" required>
				<input hidden type="text" class="form-control" name="swiftbank_statuse" value="Completed" required>
				<input hidden type="text" class="form-control" name="swiftbank_user_id" value="<?php echo $_SESSION['id'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_ab" value="<?php echo $accountbalance;?>">
				<input hidden type="text" class="form-control" name="swiftbank_newending" value="<?php echo $swiftbank_newending; ?>">
				<input hidden type="text" class="form-control" name="swiftbank_minbal" value="<?php echo $swiftbank_minbal; ?>">
				<?php
				$ret= mysqli_query($swiftbank_con,"SELECT * FROM settings");
				$num=mysqli_fetch_array($ret);
				if($num>0)
				{
				foreach($ret as $ret)
				{	?>
				<input hidden type="number" class="form-control" name="swiftbank_depositRequest" value="<?php echo $_POST['swiftbank_depositRequest']; ?>" placeholder="Amount">
				<?php $cnt=($cnt ?? 0)+1; }} ?>
                </div>
                <input hidden type="text" name="swiftbank_method" value="Transfer" class="custom-control-input">
				<!---cumulative interest --->
				<input hidden type="number" step="any" class="form-control" name="swiftbank_cum_int" value="<?php echo number_format($dailyinterest*$diff, 2, '.', ','); ?>" placeholder="Cumulative Saving Interest">
				</div>
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_etransfers" class="btn btn-dark btn-block">Confirm Transfer>></button>
				<a href="dashboard" class="btn btn-danger btn-block">Cancel</a>
				</form>
		<?php endif; ?>
    </div>
  </div><br>
		<?php else: ?>
  <div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-header bg-dark text-white"><i class="fas fa-exclamation-triangle text-danger"></i> ERROR</div>
      <div class="card-body">
        <h5 class="text-danger">Sorry, transaction failed due to insufficient account balance!</h5>
    </div>
  </div><br>
	<?php endif; ?>
      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>