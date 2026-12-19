<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/
?><?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
$swiftbank_cConf ??= null;
date_default_timezone_set('Africa/Nairobi');
$swiftbank_payment_id = mt_rand();
$swiftbank_today = date("Y-m-d");
if(isset($_GET['b'])){
$appl_id= (int)$_GET['b'];
$swiftbank_result=mysqli_query($swiftbank_con, "SELECT * FROM borrowers WHERE id=$appl_id");
}
if(empty($swiftbank_result)) swift_not_found('This loan');
if($swiftbank_result){
					$swiftbank_row = $swiftbank_result->fetch_array();	
		if(!$swiftbank_row) swift_not_found('This loan');
					$swiftbank_id = $swiftbank_row['id'];
					$swiftbank_application_id = htmlspecialchars($swiftbank_row['application_id'], ENT_QUOTES, 'UTF-8');
                    $swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
					$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
					$swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'], ENT_QUOTES, 'UTF-8');
					$swiftbank_borrower = htmlspecialchars($swiftbank_row['borrower'], ENT_QUOTES, 'UTF-8');
					$swiftbank_loanRequest = htmlspecialchars($swiftbank_row['loanRequest'], ENT_QUOTES, 'UTF-8');
					$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
					$swiftbank_loanInterest = htmlspecialchars($swiftbank_row['loanInterest'], ENT_QUOTES, 'UTF-8');
					$swiftbank_loanMonth = htmlspecialchars($swiftbank_row['loanMonth'], ENT_QUOTES, 'UTF-8');
                    $swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
					$swiftbank_guarantor = htmlspecialchars($swiftbank_row['guarantor'], ENT_QUOTES, 'UTF-8');
					$swiftbank_gaddress = htmlspecialchars($swiftbank_row['gaddress'], ENT_QUOTES, 'UTF-8');
					$swiftbank_gphone = htmlspecialchars($swiftbank_row['gphone'], ENT_QUOTES, 'UTF-8');
					$swiftbank_monthlyPay = htmlspecialchars($swiftbank_row['monthlyPay'], ENT_QUOTES, 'UTF-8');
					$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
					$swiftbank_totalPay = htmlspecialchars($swiftbank_row['totalPay'], ENT_QUOTES, 'UTF-8');
					$swiftbank_loanReason = htmlspecialchars($swiftbank_row['loanReason'], ENT_QUOTES, 'UTF-8');
					$swiftbank_salary = htmlspecialchars($swiftbank_row['salary'], ENT_QUOTES, 'UTF-8');
					$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
					$file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
					$swiftbank_status = htmlspecialchars($swiftbank_row['status'], ENT_QUOTES, 'UTF-8');
					$swiftbank_startdate = htmlspecialchars($swiftbank_row['startdate'], ENT_QUOTES, 'UTF-8');
					$swiftbank_declined = htmlspecialchars($swiftbank_row['declined'], ENT_QUOTES, 'UTF-8');
					$swiftbank_amountPaid = htmlspecialchars($swiftbank_row['amountPaid'], ENT_QUOTES, 'UTF-8');
					$swiftbank_debit = htmlspecialchars($swiftbank_row['debit'], ENT_QUOTES, 'UTF-8');
					$swiftbank_fine = htmlspecialchars($swiftbank_row['fine'], ENT_QUOTES, 'UTF-8');
					$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
					$swiftbank_duedate = htmlspecialchars($swiftbank_row['duedate'], ENT_QUOTES, 'UTF-8');
					$swiftbank_totalInterest = (float)$swiftbank_row['totalPay']-(float)$swiftbank_row['loanRequest'];
					$swiftbank_fine0 = (int)$swiftbank_row['monthlyPay']-(int)$swiftbank_row['paymentRequest'];
					$swiftbank_fine2 = (float)$swiftbank_row['loanInterest']/100;
					$swiftbank_fine3 = 12;
					$swiftbank_balance = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine']-(int)$swiftbank_row['amountPaid'];
					$swiftbank_penalty = number_format((float)$swiftbank_fine0 * $swiftbank_fine2 /$swiftbank_fine3, 2, '.', '');
					$swiftbank_grandcomplete = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine'];
					$swiftbank_buttondie = '';
					$swiftbank_progress='In progress';
					$swiftbank_trashdie = 'borrow.php?delete=".$id."';
					if ($swiftbank_status='Approved!'){
					  $swiftbank_trashdie='';
					}
					if ($swiftbank_declined=='Declined'){
					  $swiftbank_progress='Declined';
					}
					if ($swiftbank_declined=='Pending'){
					  $swiftbank_progress='Pending';
					}
					if($file<=0){
							$file = 'user.jpg';
						}
					if($swiftbank_fine<=0){
							$swiftbank_fine = '-';
						}
					if($swiftbank_amountPaid<=0){
							$swiftbank_amountPaid = '-';
						}
				}
				////the rules begin...
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate;
						$swiftbank_nextdt = new DateTime($swiftbank_currentDate); // used only to work out next month's date
						$swiftbank_fdate = date("Y-m-d", strtotime($swiftbank_dt));
						$swiftbank_indicator = '';
						$swiftbank_buzz = 'text-danger';
						$swiftbank_pena = '';
						////////m-1..
					//	$swiftbank_nextDate = date("Y-m-d", mktime(0, 0, 0, date("m")+1, +(int)$swiftbank_duedate));//next month's due..
						$swiftbank_nextdt->modify('+1 month');
					$swiftbank_nextDate = $swiftbank_nextdt->format('Y-m-d');
						$swiftbank_thisDate = date("Y-m-$swiftbank_duedate", strtotime($swiftbank_dt));//this month's due..
						$swiftbank_nextpayDate = date('jS F, Y', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..
						$swiftbank_thisDate2 = date('jS F', strtotime("$swiftbank_thisDate"));//next pay date eg 5th May..
						///////////////
						$swiftbank_future = strtotime($swiftbank_nextDate);//convert to integer..
						$swiftbank_start = strtotime($swiftbank_thisDate);////....
						$swiftbank_end = strtotime($swiftbank_dt);////....
						//getting the number left...
						$swiftbank_diff = ($swiftbank_start-$swiftbank_end)/60/60/24;
						//outcome...
						if($swiftbank_diff < '0'){
							$swiftbank_diff = ($swiftbank_future-$swiftbank_end)/60/60/24;
						}
						//checking payments...
						$swiftbank_pquery = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM payment WHERE application_id='$swiftbank_application_id' AND posting_date >= '$swiftbank_fdate' AND status='Verified!'");
						$swiftbank_ppays = $swiftbank_pquery->fetch_row();
						$swiftbank_checkpayments = $swiftbank_ppays[0];
						if($swiftbank_checkpayments <= '0'){
						if($swiftbank_diff > '0' AND $swiftbank_diff <= '7'){
							$swiftbank_indicator = "Upcoming ($swiftbank_thisDate2): $swiftbank_diff days left";
							$swiftbank_buzz = 'text-danger';
						}else{
							$swiftbank_indicator = "$swiftbank_thisDate2";
						}
						if($swiftbank_diff == '0'){
							$swiftbank_indicator = "Due today";
							$swiftbank_buzz = 'text-danger';
						}
						if($swiftbank_diff == '1'){
							$swiftbank_indicator = "Upcoming ($swiftbank_thisDate2): $swiftbank_diff day left";
							$swiftbank_buzz = 'text-danger';
						}
						if ($swiftbank_amountPaid>=$swiftbank_grandcomplete){
						  $swiftbank_progress='Loan Completed';
						  $swiftbank_indicator = 'Loan Completed';
						  $swiftbank_buzz = 'text-success';
						}
						}else{
							$swiftbank_indicator = "Paid, Next due: $swiftbank_nextpayDate";
							$swiftbank_buzz = 'text-success';
						}
						if($swiftbank_amountPaid>=$swiftbank_grandcomplete){
							$swiftbank_progress = 'Loan Completed';
							$swiftbank_indicator = 'Loan Completed';
							$swiftbank_buzz = 'text-success';
							$swiftbank_pena = 'hidden';
						}
						if($swiftbank_declined=='Pending'){
							$swiftbank_pena = 'hidden';
						}
			//loan repayment...
			if(isset($_POST['swiftbank_payloan']))
			{
			$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
			if($method == 'Card (PayStack)'){
				$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
						$user_id = $swiftbank_user_id;
						$payment_id = "CL$swiftbank_payment_id";
						$loan_id = $swiftbank_id;
						$application_id = $swiftbank_application_id;
						$paymentRequest=filter_var($_POST['swiftbank_paymentRequest'], FILTER_SANITIZE_STRING);
						$borrower=$swiftbank_borrower;
						$accofficer=$swiftbank_accofficer;
						$totalPay=$swiftbank_totalPay;
						$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
						$unverified='Aborted';
						$status='';
						$monthlyPay=$swiftbank_monthlyPay;
						$file=$file;
						$email=$swiftbank_accno;
						$posting_date = filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
						$comment = filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
						$loantype = $swiftbank_loantype;
						$lbranch = $_SESSION['swiftbank_branch'];
						$sefname = $_SESSION['swiftbank_fname'];
						$selname = $_SESSION['swiftbank_lname'];
						$transby = "$sefname ' '$selname";
						$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO  payment(payment_id,user_id,loan_id,application_id,email,paymentRequest,borrower,accofficer,totalPay,method,unverified,status,monthlyPay,file,posting_date,comment,loantype,lbranch,transby) VALUES('$payment_id','$user_id','$loan_id','$application_id','$email','$paymentRequest','$borrower','$accofficer','$totalPay','$method','$unverified','$status','$monthlyPay','$file','$posting_date','$comment','$loantype','$lbranch','$transby')");
						$swiftbank_cConf = true;
			}else{
						$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
						$user_id = $swiftbank_user_id;
						$payment_id = $swiftbank_payment_id;
						$application_id = $swiftbank_application_id;
						$paymentRequest=filter_var($_POST['swiftbank_paymentRequest'], FILTER_SANITIZE_STRING);
						$borrower=$swiftbank_borrower;
						$accofficer=$swiftbank_accofficer;
						$totalPay=$swiftbank_totalPay;
						$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
						$unverified='';
						$status='Verified!';
						$monthlyPay=$swiftbank_monthlyPay;
						$file=$file;
						$email=$swiftbank_accno;
						$posting_date = filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
						$comment = filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
						$loantype = $swiftbank_loantype;
						$lbranch = $_SESSION['swiftbank_branch'];
						$sefname = $_SESSION['swiftbank_fname'];
						$selname = $_SESSION['swiftbank_lname'];
						$transby = "$sefname ' '$selname";
						$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO  payment(payment_id,user_id,application_id,email,paymentRequest,borrower,accofficer,totalPay,method,unverified,status,monthlyPay,file,posting_date,comment,loantype,lbranch,transby) VALUES('$payment_id','$user_id','$application_id','$email','$paymentRequest','$borrower','$accofficer','$totalPay','$method','$unverified','$status','$monthlyPay','$file','$posting_date','$comment','$loantype','$lbranch','$transby')");
						if($swiftbank_msg)
						{///validating payment...
							$application_id = $swiftbank_application_id;
							$paymentRequest = filter_var($_POST['swiftbank_paymentRequest'], FILTER_SANITIZE_STRING);
							$swiftbank_msgl=mysqli_query($swiftbank_con,"UPDATE borrowers SET amountPaid = amountPaid+$paymentRequest, paymentRequest=$paymentRequest, paytimes=paytimes+1 WHERE application_id = '".$application_id."'");
							
						
							if($swiftbank_msgl){
						{
							//email notify website admiistrator...
							$swiftbank_res = mysqli_query($swiftbank_con,"SELECT * FROM admin ORDER BY id LIMIT 1");
							$swiftbank_num=mysqli_fetch_array($swiftbank_res);
							if($swiftbank_num>0){
							$adminemail=$swiftbank_num['admemail'];
							}
							$to = $adminemail;
							$subject = "New Loan Payment";
							$msg = "A new loan payment of ".$swiftbank_paymentRequest." has been recorded for client: ".$swiftbank_borrower."";
							$msg = wordwrap($msg,70);
							$headers = "From: noreply@ceridian.com";
							mail($to, $subject, $msg, $headers);
							$swiftbank_dog_ = true;
							$swiftbank_alert_ = "Payment successful!";
							}
					}
			}}}
		if(isset($_POST['swiftbank_ldoc']))
		{	//uploading loan docs...
						$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
						$doc_name=filter_var($_POST['swiftbank_docname'], FILTER_SANITIZE_STRING);
						$borrower_id = $swiftbank_id;
						$file = swift_save_upload('file', '../ldocs/', 'doc');
						if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
						$swiftbank_ld=mysqli_query($swiftbank_con,"INSERT INTO loandoccs (doc_name,borrower_id,file) values ('$doc_name','$borrower_id','$file')");
					if($swiftbank_ld)
					{
						$swiftbank_dog_ = true;
						$swiftbank_alert_="Document has been added!";
					}
			}
		//the end... is come...
		if(isset($_POST['swiftbank_cancel'])){//verify loan repayment.......
						$swiftbank_application_id = filter_var($_POST['swiftbank_appid'], FILTER_SANITIZE_STRING);
						$id = filter_var($_POST['swiftbank_payid'], FILTER_SANITIZE_STRING);
						$status = '';
						$unverified = 'Canceled';
						$sefname = $_SESSION['swiftbank_fname'];
						$selname = $_SESSION['swiftbank_lname'];
						$transby = "$sefname ' '$selname";
						$lbranch = $_SESSION['swiftbank_branch'];
						$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE payment SET status='$status', unverified='$unverified', transby='$transby', lbranch='$lbranch' WHERE id='$id'");
						if($swiftbank_msg){
						$swiftbank_pay = filter_var($_POST['swiftbank_pay'], FILTER_SANITIZE_STRING);
						$swiftbank_ms=mysqli_query($swiftbank_con,"UPDATE borrowers SET amountPaid = amountPaid-$swiftbank_pay, paymentRequest=$swiftbank_pay WHERE application_id = '$swiftbank_application_id'");
						////////////////////////////////////////////////////
						$swiftbank_dog_ = true;
						$swiftbank_alert_ = "Payment canceled!";
						}
			}///////////////////////////////////////////////////////////////////////
						if(isset($_GET['reference'])){//confirming payment..
						$swiftbank_ref = swift_esc($_GET['reference']);
						$unverified = '';
						$status = 'Verified!';
						$swiftbank_plquery = mysqli_query($swiftbank_con,"SELECT * FROM payment WHERE payment_id='$swiftbank_ref' AND unverified='Aborted' AND status=''");
						$swiftbank_querynum=mysqli_fetch_array($swiftbank_plquery);
						if($swiftbank_querynum>0){
						$swiftbank_conf_plrequest=$swiftbank_querynum['paymentRequest'];
						$swiftbank_conf_loanid=$swiftbank_querynum['loan_id'];
						$swiftbank_conf_applid=$swiftbank_querynum['application_id'];
						/////////////////////////////////////////////////////////////
						$swiftbank_msgpl=mysqli_query($swiftbank_con,"UPDATE borrowers SET amountPaid = amountPaid+$swiftbank_conf_plrequest, paymentRequest=$swiftbank_conf_plrequest, paytimes=paytimes+1 WHERE application_id = '".$swiftbank_conf_applid."'");
						$swiftbank_upayment = mysqli_query($swiftbank_con,"UPDATE payment SET status='$status', unverified='$unverified' WHERE payment_id='$swiftbank_ref'");
						if($swiftbank_msgpl){
						echo '<script>window.location="borrower?b='.$swiftbank_conf_loanid.'";</script>';
						}
						}else{
							echo '<script>window.location="error";</script>';
						}
						
				}
				if(isset($_POST['swiftbank_default_fine'])){
						$id = $swiftbank_id;
						$fine = filter_var($_POST['swiftbank_fine'], FILTER_SANITIZE_STRING);
						$swiftbank_fmsg = mysqli_query($swiftbank_con,"UPDATE borrowers SET fine = fine+$fine WHERE id='$id'");
						if($swiftbank_fmsg)
					{
						$swiftbank_dog_ = true;
						$swiftbank_alert_ = "Fine applied successfully!";
				}
		}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Borrower Profile</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
		<!--- alert info --->
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-success alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>
          <div class="row mb-3">
            <!-- Borrower info-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  <img src="../uploads/<?php echo $file; ?>" width="100%" >
                <div class="card-header py-4 bg-gradient-info d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $swiftbank_borrower; ?> [<?php echo $swiftbank_accno; ?>]</h6>
                </div>
                <div>
				
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="#">
                      <div class="small text-gray-500 message-time font-weight-bold">Account Officer: <?php echo $swiftbank_accofficer; ?></div>
					  </a>
					  </div>
					  <div class="customer-message align-items-center">
					  <a class="font-weight-bold" href="#" data-toggle="modal" data-target="#loanCount" id="#modalLong">
					  <div class="small text-gray-500 message-time font-weight-bold"><span class="btn btn-secondary btn-sm">Loan Count : 
					  <?php
					    $user_count = $swiftbank_user_id;
						$swiftbank_loancounts = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS borrower FROM `borrowers` WHERE user_id='$user_count' AND status='Approved!'");
						$swiftbank_counts = $swiftbank_loancounts->fetch_row();
						echo ' ', $swiftbank_counts[0];
					  ?>
					  </span>
					  <span class="btn btn-secondary btn-sm">Track History</span>
					  </div>
					  </a>
					  </div>
					  
					  <div class="customer-message align-items-center">
					  <a class="font-weight-bold" href="cprofile?v=<?php echo $swiftbank_accno; ?>">
					  <div class="small text-gray-500 message-time font-weight-bold">Borrower Profile >>
					  </div>
					  </a>
					  </div>
					  
                  <div class="card-footer text-center bg-gradient-info text-white">
                    <a class="m-0 small card-link text-white" href="#" data-toggle="modal" data-target="#loanDoccs" id="#modalLong">Loan Documents <i
                        class="fas fa-chevron-right"></i></a>
                  </div>
                </div>
              </div>	
            </div>
          
		  
            <!-- Loan info -->
			<?php if($swiftbank_cConf == false): ?>
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold">Status: <?php echo $swiftbank_progress; ?> <?php echo $swiftbank_startdate; ?></h6>
                  <a <?php echo $swiftbank_pena; ?> class="m-0 float-right btn bg-gradient-danger text-white btn-sm" href="#" data-toggle="modal" data-target="#loanP" id="#modalLong">Apply Penalty <i
                      class="fas fa-chevron-right"></i></a>
                </div>
				
				<div class="card-body border-top">
				<div class="card-header bg-gradient-success card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">LOAN DETAILS</h6>
                </div>
					<table class="table table-bordered">
							<tr class="border-0">
						<!--	<td>Principal</td><td><?php echo number_format((float)$swiftbank_loanRequest, 2, '.', ','); ?></td>-->
								<td>Principal</td><td><?php echo number_format((float)$swiftbank_loanRequest); ?></td>
							</tr>
							
							<tr class="border-0">
							    <!--	<td>Total Interest</td><td><?php echo number_format((float)$swiftbank_totalInterest, 2, '.', ','); ?> (<?php echo $swiftbank_loantype; ?>)</td>-->
							<td>Total Interest</td><td><?php echo number_format((float)$swiftbank_totalInterest); ?> (<?php echo $swiftbank_loantype; ?>)</td>
							</tr>
							
							<tr class="border-0">
						<!--	<td>Grand Total</td><td><?php echo number_format((float)$swiftbank_totalPay, 2, '.', ','); ?></td>-->
							<td>Grand Total</td><td><?php echo number_format((float)$swiftbank_totalPay); ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Period</td><td><?php echo $swiftbank_loanMonth; ?> Months</td>
							</tr>
							
							<tr class="border-0">
							<!--<td>Monthly Pay</td><td><?php echo number_format((float)$swiftbank_monthlyPay, 2, '.', ','); ?></td>-->
								<td>Monthly Pay</td><td><?php echo number_format((float)$swiftbank_monthlyPay); ?></td>
							</tr>
							<tr class="border-0">
							<td>Next Payment</td><td><span class="<?php echo $swiftbank_buzz; ?>"><?php echo $swiftbank_indicator; ?></span></td>
							</tr>
							
							<tr class="border-0">
							<td>Amount Paid</td><td><?php echo $swiftbank_amountPaid; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Penalty</td><td><span class="text-danger"><?php echo $swiftbank_fine; ?></span></td>
							</tr>
							
							<tr class="border-0">
							<td>Balance</td>
							<td>
						<!--	<a href="#" class="btn btn-sm btn-primary"><?php echo number_format((float)$swiftbank_balance, 2, '.', ','); ?></a> -->
							<a href="#" class="btn btn-sm btn-primary"><?php echo number_format((float)$swiftbank_balance); ?></a> 
							<?php if($_SESSION['swiftbank_recrep']=='Yes'): ?>
							<a <?php echo $swiftbank_pena; ?> href="#" class="btn btn-sm bg-gradient-success text-white" data-toggle="modal" data-target="#payLoan" id="#modalLong">Pay Now</a></td>
							<?php else: ?>
							<?php endif; ?>
							</td>
							</tr>
					</table>
				</div>	
				
				<div class="card-body border-top">
				<div class="card-header bg-gradient-success card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">GUARANTOR INFO</h6>
                </div>
					<table class="table table-bordered">
							<tr class="border-0">
							<td>Guarantor</td><td><?php echo $swiftbank_guarantor; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Phone</td><td><?php echo $swiftbank_gphone; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Address</td><td><?php echo $swiftbank_gaddress; ?></td>
							</tr>
					</table>
				</div>	
				
				<!---payment history--->
				<div class="table-responsive">
				<div class="card-body border-top">
				<div class="card-header bg-gradient-success card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">PAYMENT HISTORY</h6>
                </div>
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
						$user_id = $swiftbank_application_id;
						$swiftbank_ph= mysqli_query($swiftbank_con,"SELECT * FROM payment WHERE application_id='$user_id' ORDER BY id DESC");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ph);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ph as $swiftbank_ph)
						{	
						$swiftbank_pdate = $swiftbank_ph['posting_date'];
						$swiftbank_paidDate = date('jS F, Y', strtotime("$swiftbank_pdate"));//
						$swiftbank_watchdog = $swiftbank_ph['unverified'];
						?>
                      <tr>
                        <td><?php echo $swiftbank_paidDate; ?></a></td>
                        <td><?php echo $swiftbank_ph['paymentRequest'];?></td>
                        <td><?php echo $swiftbank_ph['method'];?></td>
						<td><a href="#" data-toggle='modal' data-target='#Det<?php echo $swiftbank_ph['id'];?>' id='#modalLong'><?php echo $swiftbank_ph['status'];?> <span class='text-danger'><?php echo $swiftbank_ph['unverified'];?></span></a></td>
						<div class='modal fade' id='Det<?php echo $swiftbank_ph['id'];?>' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
									<div class='modal-dialog' role='document'>
										<div class='modal-content'>
											<div class='modal-header bg-gradient-secondary text-white'>
											<h5 class='modal-title' id='exampleModalLongTitle'>Info</h5>
											<button type='button' class='close' data-dismiss='modal' aria-label='Close'>
											<span aria-hidden='true'>&times;</span>
											</button>
											</div>
											<div class='modal-body'>
											<?php if($swiftbank_watchdog!='Canceled' AND $swiftbank_watchdog!='Pending' AND $swiftbank_watchdog!='Aborted' AND $swiftbank_watchdog!='Unverified'): ?>
											<div class='dropdown no-arrow float-right'>
												<a class='dropdown-toggle bg-gradient-light' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown'
													aria-haspopup='true' aria-expanded='false'>
													<i class='fas fa-ellipsis-v fa-sm fa-fw text-white'></i>
													</a>
													<div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
													  aria-labelledby='dropdownMenuLink'>
													  <form action='' method='post'>
													  <input hidden type='text' name='swiftbank_appid' value='<?php echo $swiftbank_ph['application_id'];?>' required>
													  <input hidden type='text' name='swiftbank_payid' value='<?php echo $swiftbank_ph['id'];?>' required>
													  <input hidden type='text' name='swiftbank_pay' value='<?php echo $swiftbank_ph['paymentRequest'];?>' required>
													  <button type='submit' class='dropdown-item' name='swiftbank_cancel'><i class='fas fa-times'></i> Cancel this payment</button>
													  </form>
												</div>
											</div>
											<?php else: ?>
											<?php endif; ?>
											Ref.: <?php echo $swiftbank_ph['payment_id'];?><br>
											Branch: <?php echo $swiftbank_ph['lbranch'];?><br>
											Personnel: <?php echo $swiftbank_ph['transby'];?><br>
											Date: <?php echo $swiftbank_paidDate;?><br>
											Comment: <?php echo $swiftbank_ph['comment'];?><br>
											<?php if($swiftbank_watchdog=='Canceled'): ?>
											Canceled by: <?php echo $swiftbank_ph['transby'];?><br>
											<?php else: ?>
											<?php endif; ?>
											<div class='modal-footer'>
											<button class='btn btn-light btn-sm' type='button' data-dismiss='modal'>Close</button>
											</div>
										</div>
									</div>
								</div>
							</div>
                      </tr>
					  <?php $cnt=($cnt ?? 0)+1; }} ?>
                    </tbody>
                  </table>
				  </div>
				  </div>
				  <!----end payment history---->
                <div class="card-footer"></div>
              </div>
            </div>
          <!--Row-->
		  <?php else: ?>
		  <div class="col-xl-8 col-lg-7 mb-4">
		  <div class="card-body border-top">
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Deposit</h6>
                </div><br>
				<h2 class="text-center">Pay <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_paymentRequest']; ?> via debit/credit card?</h2>
				<form action="" method="post" class="text-center bg-gradient-light">
				<br>
				<button type='button' class='btn btn-secondary margin-5' onclick='payWithPaystack()'> Pay Now</button> <span> </span> 
				<button class="btn btn-danger btn-space margin-5" type="submit"><i class="fas fa-times"></i> Cancel</button>
				<br><br>
				</form>
			</div>
		  </div>
		  <!--- end cConf --->
		  <?php endif; ?>

		  <!---- loan count ---->
          <div class="modal fade" id="loanCount" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Borrower's Loan History</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<?php
					$user_count = $swiftbank_user_id;
					$swiftbank_lhistory = mysqli_query($swiftbank_con,"SELECT * FROM borrowers WHERE user_id='$user_count' AND status='Approved!'");
					$swiftbank_num=mysqli_fetch_array($swiftbank_lhistory);
					if($swiftbank_num>0)
					{
					foreach($swiftbank_lhistory as $swiftbank_lhistory)
					{	?>
					<!--	<a class="btn btn-info btn-block btn-sm" href="borrower?b=<?php echo $swiftbank_lhistory['id']; ?>"><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_lhistory['loanRequest'], 2, '.', ','); ?> | <?php echo $swiftbank_lhistory['posting_date']; ?> </a>-->
			
				<a class="btn btn-info btn-block btn-sm" href="borrower?b=<?php echo $swiftbank_lhistory['id']; ?>"><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_lhistory['loanRequest']); ?> | <?php echo $swiftbank_lhistory['posting_date']; ?> </a>
				<?php $cnt=($cnt ?? 0)+1; }} ?>
				</div>
              </div>
            </div>
          </div>
		  <!---- end loan count ---->
		  <!---- loan docs ---->
          <div class="modal fade" id="loanDoccs" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Loan Documents</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post" enctype="multipart/form-data">
				<div class='input-group mb-3'>
				<input type="text" class="form-control" name="swiftbank_docname" placeholder="Document Name" required>
				<label class="btn btn-light"><i class="fas fa-folder-open"></i> Browse
				<input type="file" class="form-control" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" required hidden>
				</label>
				</div>
				<button type="submit" class="btn btn-light btn-block" name="swiftbank_ldoc"><i class="fas fa-upload"></i> Upload</button>
				</form>
				<br>
				<table class="table table-bordered">
				<?php 
						$swiftbank_borrowerid = $swiftbank_id;
						$swiftbank_retts= mysqli_query($swiftbank_con,"SELECT * FROM loandoccs WHERE borrower_id='$swiftbank_borrowerid'");
						$swiftbank_numss=mysqli_fetch_array($swiftbank_retts);
						if($swiftbank_numss>0)
						{
						foreach($swiftbank_retts as $swiftbank_retts)
						{	?>
					<tr class="border-0">
					<td><a href="../ldocs/<?php echo $swiftbank_retts['file'];?>" download><i class="fas fa-download"></i> <?php echo $swiftbank_retts['doc_name'];?></a></td>
					</tr>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
				</table>
				</div>
              </div>
            </div>
          </div>
		  <!---- end loan docs ---->
		  <!---- defaulter penalties ---->
          <div class="modal fade" id="loanP" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Penalty</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action='' method='post'>
				<input name='swiftbank_fine' class='form-control' value='<?php echo $swiftbank_penalty; ?>'><br>
				<button type='submit' name='swiftbank_default_fine' class='btn btn-danger btn-sm'>Apply</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <?php if($_SESSION['swiftbank_recrep']=='Yes'): ?>
		  <!---- pay loan ---->
          <div class="modal fade" id="payLoan" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-success text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Record Payment</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<table class="table table-bordered">
					<form action='' method='post'>
							<tr class="border-0">
							<td>Amount to pay</td><td>
							<input type='text' class='form-control' name='swiftbank_paymentRequest' value='<?php echo $swiftbank_monthlyPay; ?>'>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Payment method</td><td>
							<select class='form-control' name='swiftbank_method' required='required'>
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
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Payment date</td><td>
							<input type='date' class='form-control' type='text' value='<?php echo $swiftbank_today; ?>' name='swiftbank_posting_date' required>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Comment</td><td>
							<input type='text' class='form-control' name='swiftbank_comment' placeholder='Optional'>
							<!---more-->
							<input hidden name='swiftbank_payment_id' value='<?php echo $swiftbank_payment_id; ?>'>
							<input hidden name='swiftbank_user_id' value='<?php echo $swiftbank_user_id; ?>'>
							</td>
							</tr>
						</table>
						<button type='submit' name='swiftbank_payloan' class='btn btn-success float-right'>Confirm Payment</button>
					</form>
				</div>
              </div>
            </div>
          </div>
		  <?php else: ?>
		  <?php endif; ?>
		  <!---- end pay loan ---->
          
        </div>
        <!---Container Fluid-->
		</div>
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
      firstname: "<?php echo $_SESSION['swiftbank_fname']; ?>",
      lastname: "<?php echo $_SESSION['swiftbank_lname']; ?>",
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
  window.location = "borrower?reference=<?php echo $payment_id; ?>";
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