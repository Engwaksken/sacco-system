<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_limitation ??= null;
$swiftbank_confm ??= null;
include ('sidebar.php');
$user_accno= $_SESSION['login'];//////////////////////////////////////////////////////////////
$swiftbank_resultb=mysqli_query($swiftbank_con, "SELECT * FROM users WHERE accno=$user_accno");
if($swiftbank_resultb){//fetching user info...
		$swiftbank_row = $swiftbank_resultb->fetch_array();
		$swiftbank_bnk = htmlspecialchars($swiftbank_row['bnk'], FILTER_SANITIZE_STRING);
		$swiftbank_bnkno = htmlspecialchars($swiftbank_row['bnkno'], FILTER_SANITIZE_STRING);
		$swiftbank_accname = htmlspecialchars($swiftbank_row['accname'], FILTER_SANITIZE_STRING);
}
///////////////////////withdraw money...
if(isset($_POST['swiftbank_withdraw']))
{
	$ab=$accountbalance;
	$withdrawalRequest=$_POST['swiftbank_withdrawalRequest'];
	$sqlresponse = mysqli_query($swiftbank_con,"SELECT * FROM settings");
	$swiftbank_num=mysqli_fetch_array($sqlresponse);
		if($swiftbank_num>0){
		$swiftbank_currency=$swiftbank_num['currency'];//transaction fee...
		$swiftbank_minbal=$swiftbank_num['minbal'];//minimum account balance...
		$swiftbank_transfee=$swiftbank_num['transfee'];//transaction fee...
		}////////////////verifying balance.....
	$swiftbank_totalwith = $withdrawalRequest+$swiftbank_transfee;//total withdrawal...
	$swiftbank_newending = $ab-$swiftbank_totalwith;
	$withdrawalRequest=$_POST['swiftbank_withdrawalRequest'];
	$method=$_POST['swiftbank_method'];
	$user=$_POST['swiftbank_user'];
	$type=$_POST['swiftbank_type'];
	$pending=$_POST['swiftbank_pending'];
	$file=$_POST['swiftbank_file'];
	$email=$_SESSION['login'];
	$user_id=$_POST['swiftbank_user_id'];
	$a=date('Y-m-d');
	$cum_int = $_POST['swiftbank_cum_int'];
	$swiftbank_confm = true;
	}//////////////////////////////////////////////////////////////////
	if(isset($_POST['swiftbank_withdraw_conf']))
{////////////////////////Withraw proper///////////////////////////////
	$swiftbank_newending=$_POST['swiftbank_newending'];
	$swiftbank_minbal=$_POST['swiftbank_minbal'];
	if($swiftbank_newending<$swiftbank_minbal){
		$swiftbank_limitation = true;
	}else{
	$fn = $_SESSION['name'];
	$ln = $_SESSION['name2'];
	$user = "$fn ' '$ln";
	$withdrawalRequest=$_POST['swiftbank_withdrawalRequest'];
	$method=$_POST['swiftbank_method'];
	$type='Withdrawal';
	$pending='Pending';
	$file=$_SESSION['userphoto'];
	$email=$_SESSION['login'];
	$user_id=$_SESSION['id'];
	$a=date('Y-m-d');
	$cum_int = $_POST['swiftbank_cum_int'];
	$bnk = $swiftbank_bnk;
	$accname = $swiftbank_accname;
	$bnkaccno = $swiftbank_bnkno;
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,withdrawalRequest,type,method,posting_date,cum_int,pending,user,file,user_id,bnk,accname,bnkaccno) VALUES('$email','$withdrawalRequest','$type','$method','$a','$cum_int','$pending','$user','$file','$user_id','$bnk','$accname','$bnkaccno')");
	if($msg){//////////////////////////////////////////////////////////////
	$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
	$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['transfee'];//transaction fee...
		}
		$id = $_POST['id'];
		$swift_note = 'Pending Withdrawal Request';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$accno = $_SESSION['login'];
		$type = 'Trans';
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
      <div class="card-header bg-dark text-white">WITHDRAW MONEY</div>
      <div class="card-body">
	  <?php if($swiftbank_confm==false): ?>
        <form action="" method="post">
            <div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><?php echo $swiftbank_syscurrency; ?></span></div>
                <input type="number" step="any" class="form-control" name="swiftbank_withdrawalRequest" placeholder="Withdrawal amount" required>
				<div class="input-group-append"><span class="input-group-text">.00</span></div>
                </div>
				</div>
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_withdraw" class="btn btn-dark btn-block">Confirm Withdrawal</button>
			</div>
		</form>
		<?php else: ?>
		<!--- confirm ---->
		<form action="" method="post">
		<h4>Withdraw <span class="text-danger"><?php echo $swiftbank_currency; ?><?php echo $withdrawalRequest; ?></span> from your account?</h4>
		<p>Transaction fee of <span class="text-danger"> <?php echo $swiftbank_currency; ?><?php echo $swiftbank_transfee; ?></span> applies.</p>
            <div hidden class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><?php echo $swiftbank_syscurrency; ?></span></div>
                <input hidden type="number" step="any" class="form-control" name="swiftbank_withdrawalRequest" value="<?php echo $withdrawalRequest;?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_newending" value="<?php echo $swiftbank_newending; ?>">
				<input hidden type="text" class="form-control" name="swiftbank_minbal" value="<?php echo $swiftbank_minbal; ?>">
				<div class="input-group-append"><span class="input-group-text">.00</span></div>
                </div>
				<select name="swiftbank_method" class="form-control" required>
					<option selected="selected" disabled>Payout Method</option>
					<option>Bank Transfer</option>
					<option>Cash</option>
					</select>
				<input hidden type="number" step="any" class="form-control" name="swiftbank_cum_int" value="<?php echo $inttoday; ?>" placeholder="Cumulative Saving Interest" required>
				</div>
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_withdraw_conf" class="btn btn-dark btn-block">Confirm Withdrawal</button>
			</div>
		</form>
		<!--- end confirm --->
		<?php endif; ?>
    </div>
  </div><br>
	<?php else: ?>
  <div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-header bg-dark text-white"><i class="fas fa-exclamation-triangle text-danger"></i> ERROR OCCURED</div>
      <div class="card-body">
        <h5 class="text-danger">Sorry, transaction failed due to insufficient account balance!</h5>
    </div>
  </div><br>
	<?php endif; ?>
      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>