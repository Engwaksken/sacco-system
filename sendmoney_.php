<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_limitation ??= null;
include ('sidebar.php');
$swiftbank_conf_ = false;
	//Transfer money...
	if(isset($_POST['swiftbank_etransfear']))
	{//verifying account details...
	$email=$_POST['swiftbank_accno'];
	$depositRequest=$_POST['swiftbank_depositRequest'];
	$user = $_POST['swiftbank_euser'];
	$bnk_name = $_POST['swiftbank_bank'];
	$user = $_POST['swiftbank_swiftcode'];
	$swiftbank_conf_ = true;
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
	}else{
	$depositRequest=$_POST['swiftbank_depositRequest'];
	$sent=$_POST['swiftbank_depositRequest'];
	$method=$_POST['swiftbank_method'];
	$type=$_POST['swiftbank_outgoing'];
	$pending=$_POST['swiftbank_statuse'];
	$file=$_POST['swiftbank_file'];
	$a=date('Y-m-d');
	$sender=$_POST['swiftbank_user_id'];
	$bankno=$_POST['swiftbank_bankno'];
	$email=$_POST['swiftbank_accno'];
	$user = $_POST['swiftbank_user'];
	$euser = $_POST['swiftbank_euser'];
	$cum_int = $_POST['swiftbank_cum_int'];
	$bnk_name = $_POST['swiftbank_bank'];
	$swiftcode = $_POST['swiftbank_swiftcode'];
	$tid = md5(time());
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(depositRequest,sent,method,type,pending,file,posting_date,sender,email,bankno,user,euser,cum_int,bnk_name,swiftcode,tid) VALUES('$depositRequest','$sent','$method','$type','$pending','$file','$a','$sender','$email','$bankno','$user','$euser','$cum_int','$bnk_name','$swiftcode','$tid')");
	if($msg)
	{
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'External Bank Transfer Request';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$accno = $_SESSION['login'];
		$type = 'Bt';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,accno,type,posting_date) values('$swift_note','$swift_amt','$status','$user','$accno','$type','$a')");
		if($msgss){
			echo '<script>window.location="dashboard";</script>';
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
      <div class="card-header bg-dark text-white text-center">TRANSFER TO OTHER BANKS</div>
      <div class="card-body">
	  <?php if($swiftbank_conf_==false): ?>
        <form action="" method="post">
            <div class="input-group mb-3"> 
				<input type="number" class="form-control" name="swiftbank_accno" placeholder="Acc No." autofocus="autofocus" required><br>
				<input type="text" class="form-control" name="swiftbank_euser" placeholder="Account name" required>
            </div>
			<div class="input-group mb-3"> 
				<select class="form-control" name="swiftbank_bank" required>
					<option selected="selected" disabled>Select Bank</option>
					<?php 
					$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM banks");
					$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
					if($swiftbank_num>0)
					{
					foreach($swiftbank_ret as $swiftbank_ret)
					{	?>
					<option><?php echo $swiftbank_ret['bnk_name'];?></option>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
				</select>
				<input type="text" class="form-control" name="swiftbank_swiftcode" placeholder="Swift Code" required>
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
		<h4><i class="fas fa-exclamation-triangle text-warning"></i> Transfer <strong class="text-danger"><?php echo $_POST['swiftbank_depositRequest']; ?></strong> to <?php echo $_POST['swiftbank_euser']; ?>, <?php echo $_POST['swiftbank_accno']; ?> (<?php echo $_POST['swiftbank_bank']; ?>)
		<br>
		<form action="" method="post">
            <div class="input-group mb-3">
				<input hidden type="number" class="form-control" name="swiftbank_bankno" value="<?php echo $_POST['swiftbank_accno']; ?>" placeholder="Acc No." required>
				<input hidden type="number" class="form-control" name="swiftbank_accno" value="<?php echo $_SESSION['login'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_useremail" value="<?php echo $_SESSION['emailaddress'];?>" placeholder="">
                <input hidden type="text" class="form-control" name="swiftbank_euser" value="<?php echo $_POST['swiftbank_euser']; ?> <?php echo $swiftbank_lname_con; ?>" placeholder="Account name" required>
				<input hidden type="text" class="form-control" name="swiftbank_user" value="<?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_file" value="<?php echo $_SESSION['userphoto'];?>">
				<input hidden type="text" class="form-control" name="swiftbank_type" value="Transfer from <?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_outgoing" value="Transfer to" required>
				<input hidden type="text" class="form-control" name="swiftbank_statuse" value="Processing" required>
				<input hidden type="text" class="form-control" name="swiftbank_user_id" value="<?php echo $_SESSION['id'];?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_ab" value="<?php echo $accountbalance;?>">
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
				<input hidden type="text" class="form-control" name="swiftbank_bank" value="<?php echo $_POST['swiftbank_bank']; ?>" placeholder="">
				<input hidden type="text" class="form-control" name="swiftbank_swiftcode" value="<?php echo $_POST['swiftbank_swiftcode']; ?>" placeholder="">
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
      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>