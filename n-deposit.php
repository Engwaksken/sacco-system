<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_cardconf_ ??= null;
$swiftbank_conf_ ??= null;
include ('sidebar.php');
//new deposit..
$swiftbank_transcode = mt_rand();
$rand = substr(uniqid('', true), -5);
if(isset($_POST['swiftbank_paynow'])){
	$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
	$method=$_POST['swiftbank_method'];
	if($method=='Bank Transfer'){
	$swiftbank_conf_ = true;
	}////////////////////////////////////
	if($method=='Card (PayStack)'){
		$id = $_POST['id'];
	$fn = $_SESSION['name'];
	$ln = $_SESSION['name2'];
	$user = "$fn ' '$ln";
	$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
	$method='PayStack';
	$type='Deposit (Card)';
	$pending='Failed';
	$file=$_SESSION['userphoto'];
	$user_id=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
	$email=$_SESSION['login'] ;
	$savingsInterest=filter_var($_POST['swiftbank_savingsInterest'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$interestr=$_POST['depositRequest']*$savingsInterest/100;
	$cum_int = $inttoday;
	$savingspkgtype=filter_var($_POST['swiftbank_accpkg'], FILTER_SANITIZE_STRING);
	if($savingspkgtype!='1'){
			$cum_int = '0';
		} 
	$accofficer = $swiftbank_useraccofficer;
	$transcode = "CDP$swiftbank_transcode";
	$transby = 'User';
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(user,email,depositRequest,type,method,pending,posting_date,interestr,cum_int,savingspkgtype,file,user_id,accofficer,transcode,transby) VALUES('$user','$email','$depositRequest','$type','$method','$pending','$a','$interestr','$cum_int','$savingspkgtype','$file','$user_id','$accofficer','$transcode','$transby')");
	if($msg)
	{/////////////////////////////////////////////////
		//alert...
	$swiftbank_cardconf_ = true;
	}
}else{
	$id = $_POST['id'];
	$fn = $_SESSION['name'];
	$ln = $_SESSION['name2'];
	$user = "$fn ' '$ln";
	$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
	$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
	$type='Deposit';
	$pending='Pending';
	$file=$_SESSION['userphoto'];
	$user_id=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
	$email=$_SESSION['login'] ;
	$savingsInterest=filter_var($_POST['swiftbank_savingsInterest'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$interestr=(int)$_POST['depositRequest']*(int)$savingsInterest/100;
	$cum_int = $inttoday;
	$savingspkgtype=filter_var($_POST['swiftbank_accpkg'], FILTER_SANITIZE_STRING);
	if($savingspkgtype!='1'){
			$cum_int = '0';
		} 
	$accofficer = $swiftbank_useraccofficer;
	$msg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(user,email,depositRequest,type,method,pending,posting_date,interestr,cum_int,savingspkgtype,file,user_id,accofficer) VALUES('$user','$email','$depositRequest','$type','$method','$pending','$a','$interestr','$cum_int','$savingspkgtype','$file','$user_id','$accofficer')");
	if($msg)
	{/////////////////////////////////////////////////////////////////////
	$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
	$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['transfee'];//transaction fee...
		}
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$swift_note = 'Pending Deposit via Bank Transfer';
		$status = '1';
		$user = "$fn ' '$ln";
		$accno = $_SESSION['login'];
		$type = 'Dep';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,status,user,accno,type,posting_date) values('$swift_note','$status','$user','$accno','$type','$a')");
		if($msgss){
	//////////////email notify website admin...
		$res = mysqli_query($swiftbank_con,"SELECT * FROM admin ORDER BY id LIMIT 1");
		$num=mysqli_fetch_array($res);
		if($num>0){///////////////////////////
		$adminemail=$num['admemail'];
		}
		$to = $adminemail;
		$subject = "Deposit Request";
		$msg = "A new deposit request has been submitted by a customer";
		$msg = wordwrap($msg,70);
		$headers = "From: noreply@frain.com";
		mail($to, $subject, $msg, $headers);
		echo '<script>window.location="dashboard";</script>';
		}
	}
}
}
///////////////////////////////////////////////////////
if(isset($_GET['reference'])){//confirming payment..
		$swiftbank_ref = swift_esc($_GET['reference']);
		$swiftbank_reference = "CDP$swiftbank_ref";
		$email = swift_esc($_SESSION['login']);
		$pending = '';
		$statuse = 'Completed';
		$swiftbank_payquery = mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE email='$email' AND transcode='$swiftbank_reference'");
		$swiftbank_querynum=mysqli_fetch_array($swiftbank_payquery);
		$swiftbank_finalresult = false;
		if($swiftbank_querynum){
		$swiftbank_conf_payrequest=$swiftbank_querynum['depositRequest'];
		$swiftbank_finalresult = mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$swiftbank_conf_payrequest', pending='$pending', statuse='$statuse' WHERE transcode='$swiftbank_reference' AND email='$email'");
		}
		if($swiftbank_finalresult){
		echo '<script>window.location="dashboard";</script>';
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
	
	<div class="container">
    <div class="card card-register mx-auto mt-5">
      <div class="card-header bg-dark text-white">NEW DEPOSIT</div>
      <div class="card-body">
	  <?php if($swiftbank_cardconf_ == false): ?>
	  <?php if($swiftbank_conf_ == false): ?>
        <form action="" method="post">
            <div class="input-group mb-3">
				<div class="input-group-prepend"><span class="input-group-text"><?php echo $swiftbank_syscurrency; ?></span></div>
					<input type="number" step="any" class="form-control" name="swiftbank_depositRequest" placeholder="Amount" required>
			</div>
			<select class="form-control mb-3" name="swiftbank_accpkg" required>
				<option selected disabled>Select Account</option>
				<option value='1'>Primary Account</option>
				<?php 
				$suseracc = $_SESSION['login'];
				$swiftbank_saveret= mysqli_query($swiftbank_con,"SELECT * FROM sacco WHERE accno='$suseracc'");
				$swiftbank_savenum=mysqli_fetch_array($swiftbank_saveret);
				if($swiftbank_savenum>0)
				{
				foreach($swiftbank_saveret as $swiftbank_saveret)
				{	?>
					<option value='<?php echo $swiftbank_saveret['pkg']; ?>'><?php echo $swiftbank_saveret['pkg']; ?></option>
				<?php $cnt=($cnt ?? 0)+1; }} ?>
				</select>
			<select name="swiftbank_method" class="form-control">
			<option selected="selected" disabled>Deposit Method</option>
			<?php 
				$swiftbank_gateret= mysqli_query($swiftbank_con,"SELECT * FROM gatesways WHERE status='1'");
				$swiftbank_gatenum=mysqli_fetch_array($swiftbank_gateret);
				if($swiftbank_gatenum>0)
				{
				foreach($swiftbank_gateret as $swiftbank_gateret)
				{	?>
					<option><?php echo $swiftbank_gateret['gway']; ?></option>
				<?php $cnt=($cnt ?? 0)+1; }} ?>
			</select>
			<br>
            <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_paynow" class="btn btn-dark btn-block">Continue >></button>
			</div>
		</form>
		<?php else: ?>
		<h4>Confirm deposit of <span class="text-danger"><?php echo $swiftbank_syscurrency; ?><?php echo $depositRequest; ?></span> via Bank Transfer</h4>
		<form action="" method="post">
		<div class="input-group mb-3" hidden>
				<div class="input-group-prepend"><span class="input-group-text"><?php echo $swiftbank_syscurrency; ?></span></div>
					<input type="number" step="any" class="form-control" name="swiftbank_depositRequest" value="<?php echo $_POST['swiftbank_depositRequest']; ?>" required>
                    <?php
                    $ret= mysqli_query($swiftbank_con,"SELECT * FROM settings");
    				$num=mysqli_fetch_array($ret);
    				if($num>0)
    				{
    				foreach($ret as $ret)
    				{	?>
                    <input hidden type="number" step="any" class="form-control" value="<?php echo $ret['savingsInterest'];?>" name="swiftbank_savingsInterest" placeholder="Interest" required>
                    <?php $cnt=($cnt ?? 0)+1; }} ?>
                    </div>
					<!--- cumulative interest --->
					<input hidden type="text" step="any" class="form-control" name="swiftbank_method" value="<?php echo $_POST['swiftbank_method'];?>" required>
				</div>
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_confpay" class="btn btn-dark btn-block">Confirm Deposit</button>
			</div>
			</form>
		<?php endif; ?>
		<?php else: ?>
		<h4>You are about to deposit <span class="text-danger"><?php echo $swiftbank_syscurrency; ?><?php echo $depositRequest; ?></span> via Debit/Credit Card</h4><br>
		<button type='button' class='btn btn-info btn-block' onclick='payWithPaystack()'> Pay Now</button>
		<?php endif; ?>
    </div>
  </div><br>
  
      <!-- /.container-fluid -->
<?php if($swiftbank_gatesstatus == '1'): ?>
<script src='https://js.paystack.co/v1/inline.js'></script>
<!--- paystack js --->
	<script>
  function payWithPaystack(){
    var handler = PaystackPop.setup({
      key: '<?php echo $swiftbank_gateskey; ?>',
      email: '<?php echo $swiftbank_gatesemail; ?>',
      amount: <?php echo $depositRequest*100; ?>,
      currency: "UGX",
      ref: ''+Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference.
      firstname: "<?php echo $_SESSION['name']; ?>",
      lastname: "<?php echo $_SESSION['name2']; ?>",
      // label: "Optional string that replaces customer email"
      metadata: {
         custom_fields: [
            {
                display_name: "Mobile Number",
                variable_name: "mobile_number",
                value: ""
            }
         ]
      },
      callback: function(response){
  window.location = "n-deposit?reference=<?php echo $transcode; ?>";
},
      onClose: function(){
          alert('window closed');
      }
    });
    handler.openIframe();
  }
</script>
<!---- end paystadck js ---->
<?php else: ?>
<?php endif; ?>
<?php include('footer.php'); ?>