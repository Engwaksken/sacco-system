<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
$swiftbank_cardConf ??= null;
$swiftbank_response ??= null;
include ('sidebar.php');
$swift_alert = false;
$swiftbank_transcode = mt_rand();
if(isset($_GET['pay'])){
$swiftbank_pay = $_GET['pay'];
$swiftbank_result=mysqli_query($swiftbank_con, "SELECT * FROM borrowers WHERE id='".(int)$swiftbank_pay."' AND accno='".swift_esc($_SESSION['login'])."'");
}
if(empty($swiftbank_result)) swift_not_found('This loan');
if($swiftbank_result){//the borrower...
		$swiftbank_row = $swiftbank_result->fetch_array();	
		if(!$swiftbank_row) swift_not_found('This loan');
		$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
        $swiftbank_application_id = htmlspecialchars($swiftbank_row['application_id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_borrower = htmlspecialchars($swiftbank_row['borrower'], ENT_QUOTES, 'UTF-8');
		$swiftbank_accoff = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
		$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
		$swiftbank_loanRequest = htmlspecialchars($swiftbank_row['loanRequest'], ENT_QUOTES, 'UTF-8');
		$swiftbank_totalPay = htmlspecialchars($swiftbank_row['totalPay'], ENT_QUOTES, 'UTF-8');
		$swiftbank_monthlyPay = htmlspecialchars($swiftbank_row['monthlyPay'], ENT_QUOTES, 'UTF-8');
		$swiftbank_amountPaid = htmlspecialchars($swiftbank_row['amountPaid'], ENT_QUOTES, 'UTF-8');
		$swiftbank_status = htmlspecialchars($swiftbank_row['status'], ENT_QUOTES, 'UTF-8');
		$swiftbank_declined = htmlspecialchars($swiftbank_row['declined'], ENT_QUOTES, 'UTF-8');
		$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
		$swiftbank_loanMonth = htmlspecialchars($swiftbank_row['loanMonth'], ENT_QUOTES, 'UTF-8');
		$swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
		$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
		}
if(isset($_GET['pay_'])){//track payment history...
		$swiftbank_pay_ = $_GET['pay_'];
		$swift_alert = true;
		$swiftbank_resulting=mysqli_query($swiftbank_con, "SELECT * FROM borrowers WHERE application_id='$swiftbank_pay_'");
		}
		if($swiftbank_resulting){//Getting borrower info...
		$swiftbank_rowing = $swiftbank_resulting->fetch_array();	
		$swiftbank_totalPay = htmlspecialchars($swiftbank_rowing['totalPay'], ENT_QUOTES, 'UTF-8');
        $swiftbank_loantype = htmlspecialchars($swiftbank_rowing['loantype'], ENT_QUOTES, 'UTF-8');
		}
		//loan payment...
		if(isset($_POST['swiftbank_payloan']))
		{////////////////////////////////////////////////////////////
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		if($method=='Card (PayStack)'){
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$user_id=$swiftbank_id;
		$payment_id = "CL$swiftbank_transcode";
		$application_id = $swiftbank_application_id;
		$paymentRequest=filter_var($_POST['swiftbank_paymentRequest'], FILTER_SANITIZE_STRING);
		$borrower=$swiftbank_borrower;
		$totalPay=$swiftbank_totalPay;
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$unverified='Aborted';
		$monthlyPay=$swiftbank_monthlyPay;
		$file=$swiftbank_file;
		$email=$swiftbank_accno;
		$accofficer = $swiftbank_accoff;
		$comment=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$loantype = $swiftbank_loantype;
		$transby = 'User';
		$lbranch = $_SESSION['branch'];
		$a=date('Y-m-d');
		$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO  payment(payment_id,user_id,application_id,email,accofficer,comment,loantype,transby,lbranch,paymentRequest,borrower,totalPay,method,unverified,monthlyPay,file,posting_date) VALUES('$payment_id','$user_id','$application_id','$email','$accofficer','$comment','$loantype','$transby','$lbranch','$paymentRequest','$borrower','$totalPay','$method','$unverified','$monthlyPay','$file','$a')");
			$swiftbank_cardConf = true;
		}else{//////////////////////////////////////////////////////////////////
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$user_id=$swiftbank_id;
		$payment_id = filter_var($_POST['swiftbank_payment_id'], FILTER_SANITIZE_STRING);
		$application_id = $swiftbank_application_id;
		$paymentRequest=filter_var($_POST['swiftbank_paymentRequest'], FILTER_SANITIZE_STRING);
		$borrower=$swiftbank_borrower;
		$totalPay=$swiftbank_totalPay;
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$unverified='Pending';
		$monthlyPay=$swiftbank_monthlyPay;
		$file=$swiftbank_file;
		$email=$swiftbank_accno;
		$accofficer = $swiftbank_accoff;
		$comment=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$loantype = $swiftbank_loantype;
		$lbranch = $_SESSION['branch'];
		$a=date('Y-m-d');
		$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO  payment(payment_id,user_id,application_id,email,accofficer,comment,loantype,lbranch,paymentRequest,borrower,totalPay,method,unverified,monthlyPay,file,posting_date) VALUES('$payment_id','$user_id','$application_id','$email','$accofficer','$comment','$loantype','$lbranch','$paymentRequest','$borrower','$totalPay','$method','$unverified','$monthlyPay','$file','$a')");
		if($swiftbank_msg)
		{//////////////////////////////////////////////////////////////////////
		$sqlresponses = mysqli_query($swiftbank_con,"SELECT * FROM settings");
		$swiftbank_nums=mysqli_fetch_array($sqlresponses);
		if($swiftbank_nums>0){
		$swiftbank_transfee=$swiftbank_nums['transfee'];//transaction fee...
		}//////////
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'Loan Repayment Request';
		$swift_amt = $swiftbank_transfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$type = 'Lp';
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,type,posting_date) values('$swift_note','$swift_amt','$status','$user','$type','$a')");
		if($msgss){
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = 'Payment successful, pending vrification.';
			}
		}
	}
}
//////////////////////////////////////////////	
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
		  <a href="loanHistory" class="btn btn-danger btn-sm float-right"><i class="fas fa-reply"></i> My Loans</a>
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
	<?php if($swiftbank_cardConf == false): ?>
	<?php if($swift_alert==true): ?>
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center">LOAN PAYMENT HISTORY FOR <?php echo $swiftbank_loantype; ?> OF <?php echo $swiftbank_totalPay; ?></div>
      <div class="card-body">
		<table class="table">
	<thead>
	<tr class="border-0">
	    <th class="border-0">Date</th>
	    <th class="border-0">Amount paid</th>
		<th class="border-0">Method</th>
	    <th class="border-0">Status</th>
	</tr>
	</thead>
	<tbody>
	<?php 
	$application_id = $swiftbank_pay_;
	$ret= mysqli_query($swiftbank_con,"SELECT * FROM payment WHERE application_id='$application_id'");
	$num=mysqli_fetch_array($ret);
	if($num>0)
	{
	foreach($ret as $ret)
	{	?>
	<tr>
	    <td><?php echo $ret['posting_date'];?></td>
	  <!--  <td><?php echo $swiftbank_syscurrency;?><?php echo number_format((float)$ret['paymentRequest'], 2, '.', ',');?></td>-->
	     <td><?php echo $swiftbank_syscurrency;?><?php echo number_format((float)$ret['paymentRequest']);?></td>
	    <td><?php echo $ret['method'];?></td>
	    <td><span style="color:green;"><?php echo $ret['status'];?></span><span style="color:red;"><?php echo $ret['unverified'];?></span></td>
	</tr>
	</tbody>
	<?php $cnt=($cnt ?? 0)+1; }}else{$swiftbank_response = 'No payment has been made yet';} ?>
</table>
<p class="text-center"><?php echo $swiftbank_response; ?></p>
		</div>
	</div>
</div>
	<?php else: ?>
    <div class="card card-register mx-auto mt-5">
      <div class="card-header bg-dark text-white text-center">LOAN REPAYMENT FOR <?php echo $swiftbank_loantype; ?> - <?php echo $swiftbank_posting_date; ?></div>
      <div class="card-body">
        <form action="" method="post">
			<input type='number' step="any" class='form-control mb-3' name='swiftbank_paymentRequest' value='<?php echo $swiftbank_monthlyPay; ?>' placeholder="Amount">
			<select class='form-control mb-3' name='swiftbank_method' required>
				<option disabled='disabled' selected='selected'>Select Method</option>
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
			<input class='form-control mb-3' placeholder="Payment Reference" name='swiftbank_payment_id'>
             <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_payloan" class="btn btn-dark btn-block">Pay Now >></button>
			</div>
		</form>
    </div>
  </div>
  <?php endif; ?>
  <?php else: ?>
  <div class="card card-register bg-light mx-auto mt-5 text-center align-items-center">
	<br>
	     	<h4 class='text-center'>Pay <span class="text-danger"><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$paymentRequest); ?></span> via Debit/Credit Card?</h4><br>
	   
		<!--<h4 class='text-center'>Pay <span class="text-danger"><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$paymentRequest, 2, '.', ','); ?></span> via Debit/Credit Card?</h4><br>-->
		<button type='button' class='btn btn-info' onclick='payWithPaystack()'> Pay Now</button>
	<br>
	</div>
	<?php endif; ?>
  <br>
</div>
    <!-- /.container-fluid -->
<?php if($swiftbank_gatesstatus == '1'): ?>
<script src='https://js.paystack.co/v1/inline.js'></script>
<!--- paystack js --->
	<script>
  function payWithPaystack(){
    var handler = PaystackPop.setup({
      key: '<?php echo $swiftbank_gateskey; ?>',
      email: '<?php echo $swiftbank_gatesemail; ?>',
      amount: <?php echo $paymentRequest*100; ?>,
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
  window.location = "loanHistory?reference=<?php echo $payment_id; ?>";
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