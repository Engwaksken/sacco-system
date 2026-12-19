<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/
?><?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
$swiftbank_transcode = mt_rand();
if(isset($_GET['token'])){
$swiftbank_transactions = $_GET['token'];
$swiftbank_result=mysqli_query($swiftbank_con, "SELECT * FROM transactions WHERE tkn='$swiftbank_transactions'");
}
if($swiftbank_result>0){//Getting savings info...
		$swiftbank_row = $swiftbank_result->fetch_array();	
		$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
        $swiftbank_user = htmlspecialchars($swiftbank_row['user'], ENT_QUOTES, 'UTF-8');
		$swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'], ENT_QUOTES, 'UTF-8');
        $swiftbank_depositRequest = htmlspecialchars($swiftbank_row['depositRequest'], ENT_QUOTES, 'UTF-8');
		$swiftbank_method = htmlspecialchars($swiftbank_row['method'], ENT_QUOTES, 'UTF-8');
		$swiftbank_type = htmlspecialchars($swiftbank_row['type'], ENT_QUOTES, 'UTF-8');
		$swiftbank_euser = htmlspecialchars($swiftbank_row['euser'], ENT_QUOTES, 'UTF-8');
		$swiftbank_pending = htmlspecialchars($swiftbank_row['pending'], ENT_QUOTES, 'UTF-8');
		$swiftbank_accno = htmlspecialchars($swiftbank_row['email'], ENT_QUOTES, 'UTF-8');
		$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
		$swiftbank_withdrawalRequest = htmlspecialchars($swiftbank_row['withdrawalRequest'], ENT_QUOTES, 'UTF-8');
		$swiftbank_depositeAmount = htmlspecialchars($swiftbank_row['depositeAmount'], ENT_QUOTES, 'UTF-8');
		$swiftbank_withdrawalAmount = htmlspecialchars($swiftbank_row['withdrawalAmount'], ENT_QUOTES, 'UTF-8');
		$swiftbank_sent = htmlspecialchars($swiftbank_row['sent'], ENT_QUOTES, 'UTF-8');
		$swiftbank_statuse = htmlspecialchars($swiftbank_row['statuse'], ENT_QUOTES, 'UTF-8');
		$swiftbank_sender = htmlspecialchars($swiftbank_row['sender'], ENT_QUOTES, 'UTF-8');
		$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
		$swiftbank_comment = htmlspecialchars($swiftbank_row['comment'], ENT_QUOTES, 'UTF-8');
		$swiftbank_cum_int = htmlspecialchars($swiftbank_row['cum_int'], ENT_QUOTES, 'UTF-8');
		$swiftbank_with_int = htmlspecialchars($swiftbank_row['with_int'], ENT_QUOTES, 'UTF-8');
		$swiftbank_debit = htmlspecialchars($swiftbank_row['debit'], ENT_QUOTES, 'UTF-8');
	}
	
	//getting bio data...
		$swiftbank_biodata= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE tkn='$swiftbank_transactions'");
		$swiftbank_biorow = mysqli_fetch_assoc($swiftbank_biodata); 
		$swiftbank_bioid = htmlspecialchars($swiftbank_biorow['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biofname = htmlspecialchars($swiftbank_biorow['fname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biolname = htmlspecialchars($swiftbank_biorow['lname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bioaccno = htmlspecialchars($swiftbank_biorow['accno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bioemail = htmlspecialchars($swiftbank_biorow['email'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bioaccofficer = htmlspecialchars($swiftbank_biorow['accofficer'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biopic = htmlspecialchars($swiftbank_biorow['file'], ENT_QUOTES, 'UTF-8');
	//getting money deposited so far...
		$swiftbank_dep= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno'");
		$swiftbank_deprows = mysqli_fetch_assoc($swiftbank_dep); 
		$swiftbank_depsums = $swiftbank_deprows['totalsum'];
	//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
		$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno' AND pending='Reversed'");
		$revrow = mysqli_fetch_assoc($revbalresult); 
		$reversedsum = $revrow['totalsum'];
	//so total deposit..
		$totdeposit = $swiftbank_depsums-$reversedsum;
	//getting money withdrawn so far...
		$swiftbank_with= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE user_id='$swiftbank_user_id' AND statuse='Completed'");
		$swiftbank_withrows = mysqli_fetch_assoc($swiftbank_with); 
		$swiftbank_withsums = htmlspecialchars($swiftbank_withrows['totalsum'], ENT_QUOTES, 'UTF-8');
	//getting money transfered so far...
		$swiftbank_transf= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno'");
		$swiftbank_transfrows = mysqli_fetch_assoc($swiftbank_transf); 
		$swiftbank_transfsums = htmlspecialchars($swiftbank_transfrows['totalsum'], ENT_QUOTES, 'UTF-8');
	//getting other transaction fees...
		$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$swiftbank_bioaccno'");
		$transactrow = mysqli_fetch_assoc($transactresult); 
		$transactsum = $transactrow['totalsum'];
	//Account balance//
		$swiftbank_exps = $swiftbank_withsums+$swiftbank_transfsums+$transactsum;
		$swiftbank_accbalance = $swiftbank_depsums-$swiftbank_exps;
	/////Savings interest////////////////////////
	//Getting total interest withdrawn so far...
		$swiftbank_wit_int= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno'");
		$swiftbank_wit_introws = mysqli_fetch_assoc($swiftbank_wit_int); 
		$swiftbank_totalwith = htmlspecialchars($swiftbank_wit_introws['totalsum'], ENT_QUOTES, 'UTF-8');
	//bringing interest rate from admin settings...
	//calculating interest yearly for acc balance
		$swiftbank_yrlyint= mysqli_query($swiftbank_con,"SELECT SUM(savingsInterest) AS totalsum FROM settings");
		$swiftbank_yrlyintrow = mysqli_fetch_assoc($swiftbank_yrlyint); 
		$swiftbank_yearlyinte = htmlspecialchars($swiftbank_yrlyintrow['totalsum'], ENT_QUOTES, 'UTF-8');
	//GET TODAY'S DATE AND FETCH USER LAST TRANSACTION DATE IN ORDER TO GENERATE INTEREST TODAY
		$swiftbank_currentDate = date('Y-m-d');
		$swiftbank_dt = $swiftbank_currentDate;
		$swiftbank_query = "SELECT * FROM transactions WHERE email='$swiftbank_bioaccno' AND statuse='Completed' ORDER BY id DESC LIMIT 1";
		$swiftbank_result_ = mysqli_query($swiftbank_con,$swiftbank_query);
		while($swiftbank_row_ = mysqli_fetch_array($swiftbank_result_)){
        $swiftbank_id = htmlspecialchars($swiftbank_row_['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_posting_date = $swiftbank_row_['posting_date'];
		$swiftbank_start = strtotime($swiftbank_posting_date);
		$swiftbank_end = strtotime($swiftbank_dt);
	//getting the number of days since the last transaction...
		$swiftbank_diff = ($swiftbank_end-$swiftbank_start)/60/60/24;
		}
	//getting current interest this day...
		$swiftbank_depinterest = $swiftbank_accbalance*$swiftbank_yearlyinte/100; //this is exact yearly interest
		$swiftbank_dailyinterest = $swiftbank_depinterest/365; //this is exact daily interest
	// getting total cumulative interest so far...
		$swiftbank_totint= mysqli_query($swiftbank_con,"SELECT SUM(cum_int) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno' AND statuse='Completed'");
		$swiftbank_totintrow = mysqli_fetch_assoc($swiftbank_totint); 
		$swiftbank_totalcumint = htmlspecialchars($swiftbank_totintrow['totalsum'], ENT_QUOTES, 'UTF-8');
	//therefore account balance is this:
		$swiftbank_inttoday = $swiftbank_dailyinterest*$swiftbank_diff;
		$swiftbank_alltimeint = $swiftbank_totalcumint+$swiftbank_inttoday-$swiftbank_totalwith;
	///////////////// savings interest ends ///////////////
	// Other admin settings ...
		$swiftbank_admsettings= mysqli_query($swiftbank_con,"SELECT * FROM settings");
		$swiftbank_admrow = mysqli_fetch_assoc($swiftbank_admsettings);
		$swiftbank_currency = htmlspecialchars($swiftbank_admrow['currency'], ENT_QUOTES, 'UTF-8');
		$swiftbank_savingsInterest = htmlspecialchars($swiftbank_admrow['savingsInterest'], ENT_QUOTES, 'UTF-8');
		$swiftbank_minbal = htmlspecialchars($swiftbank_admrow['minbal'], ENT_QUOTES, 'UTF-8');
		$swiftbank_minwit = htmlspecialchars($swiftbank_admrow['minwit'], ENT_QUOTES, 'UTF-8');
	////////////////////////////////////////////////////////////////////////////////////
	// Cash deposit...
		if(isset($_POST['swiftbank_pay']))
		{
		$depositeAmounts=filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
		$methods=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$comments=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		if($methods=='Card'){
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$user = "$swiftbank_biofname $swiftbank_biolname";
		$depositRequest = $depositeAmounts;
		$method = 'PayStack';
		$type = 'Deposit (Card)';
		$pending = 'Failed';
		$file = $swiftbank_biopic;
		$user_id = $swiftbank_bioid;
		$email = $swiftbank_bioaccno;
		$comment = $comments;
		$posting_date = date('Y-m-d');
		$cum_int = $swiftbank_inttoday;
		$accofficer = $swiftbank_bioaccofficer;
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "CDP$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_cardmsg=mysqli_query($swiftbank_con,"INSERT INTO transactions(user,depositRequest,method,type,pending,file,user_id,email,comment,posting_date,cum_int,accofficer,transby,transcode,tbranch) VALUES('$user','$depositRequest','$method','$type','$pending','$file','$user_id','$email','$comment','$posting_date','$cum_int','$accofficer','$transby','$transcode','$tbranch')");
		$swiftbank_cardconf = true;
		}else{
		$swiftbank_conf_ = true;
		}}
		if(isset($_POST['swiftbank_payconf']))
		{
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$user="$swiftbank_biofname $swiftbank_biolname";
		$depositeAmount=filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
		$depositRequest=filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$type='Deposit (Desk)';
		$statuse='Completed';
		$file=$swiftbank_biopic;
		$user_id=$swiftbank_bioid;
		$email=$swiftbank_bioaccno;
		$comment=$comments;
		$savingsInterest=$swiftbank_savingsInterest;
		$posting_date=date('Y-m-d');
		$cum_int = $swiftbank_inttoday;
		$interest=$depositeAmountu*$swiftbank_savingsInterest/100;
		$accofficer = $swiftbank_bioaccofficer;
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "DR-$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO transactions(user,email,comment,depositeAmount,depositRequest,type,method,statuse,posting_date,cum_int,interest,file,user_id,accofficer,transby,transcode,tbranch) VALUES('$user','$email','$comment','$depositeAmount','$depositRequest','$type','$method','$statuse','$posting_date','$cum_int','$interest','$file','$user_id','$accofficer','$transby','$transcode','$tbranch')");
		if($swiftbank_msg)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Deposit succeeded";
			$swiftbank_conf_ = false;
			echo '<script>window.location="sas?token='.$swiftbank_transactions.'";</script>';
		}
		}
		if(isset($_GET['reference'])){//confirming payment..
		$swiftbank_ref = $_GET['reference'];
		$pending = '';
		$statuse = 'Completed';
		$swiftbank_payquery = mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE transcode='$swiftbank_ref'");
		$swiftbank_querynum=mysqli_fetch_array($swiftbank_payquery);
		if($swiftbank_querynum>0){
		$swiftbank_conf_payrequest=$swiftbank_querynum['depositRequest'];
		$swiftbank_conf_userid=$swiftbank_querynum['user_id'];
		}
		$swiftbank_finalresult = mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$swiftbank_conf_payrequest', pending='$pending', statuse='$statuse' WHERE transcode='$swiftbank_ref'");
		if($swiftbank_finalresult){
		echo '<script>window.location="sah?sah='.$swiftbank_conf_userid.'";</script>';
			}
		}
	// Confirm withdrawal...
		if(isset($_POST['swiftbank_withdraw']))
		{
		$withdrawalAmount=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$comment=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$posting_date=filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$swiftbank_confwithdraw = true;
		}	
		// Cash withdrawal...
		if(isset($_POST['swiftbank_withdrawconf']))
		{
		$withdrawalAmount=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$withdrawalRequest=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$user=filter_var($_POST['swiftbank_user'], FILTER_SANITIZE_STRING);
		$type=filter_var($_POST['swiftbank_type'], FILTER_SANITIZE_STRING);
		$statuse=filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
		$file=filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$comment=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$user_id=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
		$posting_date=filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$cum_int = filter_var($_POST['swiftbank_cum_int'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "WTR-$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_msg_=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,comment,withdrawalAmount,withdrawalRequest,type,method,posting_date,cum_int,statuse,user,file,user_id,transby,transcode,tbranch) VALUES('$email','$comment','$withdrawalAmount','$withdrawalRequest','$type','$method','$posting_date','$cum_int','$statuse','$user','$file','$user_id','$transby','$transcode','$tbranch')");
		if($swiftbank_msg_)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Withdrawal succeeded!";
		}}	
	// Withdrawing savings interest...
		if(isset($_POST['swiftbank_withdrawint']))
		{
		$withdrawalAmount=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$withdrawalRequest=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$with_int=filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$user=filter_var($_POST['swiftbank_user'], FILTER_SANITIZE_STRING);
		$type=filter_var($_POST['swiftbank_type'], FILTER_SANITIZE_STRING);
		$statuse=filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
		$file=filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$comment=filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$user_id=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
		$posting_date=filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "ITR-$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbankmsg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,comment,withdrawalAmount,with_int,withdrawalRequest,type,method,posting_date,statuse,user,file,user_id,transby,transcode,tbranch) VALUES('$email','$comment','$withdrawalAmount','$with_int','$withdrawalRequest','$type','$method','$posting_date','$statuse','$user','$file','$user_id','$transby','$transcode','$tbranch')");
		if($swiftbankmsg)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Withdrawal succeeded!";
		}}
	//Transfering fund...
		if(isset($_POST['swiftbank_etransfer']))
		{
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$swiftbank_restrans = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$email'");
		$swiftbank_numtrans=mysqli_fetch_array($swiftbank_restrans);
		if($swiftbank_numtrans>0){
		$fn = htmlspecialchars($swiftbank_numtrans['fname'], ENT_QUOTES, 'UTF-8');
		$ln = htmlspecialchars($swiftbank_numtrans['lname'], ENT_QUOTES, 'UTF-8');
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$user = "$fn ' '$ln";
		$swiftbank_conftrans = true;
		}}
	//confirm transfering fund...
		if(isset($_POST['swiftbank_etransferconf']))
		{
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$swiftbank_restrans = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$email'");
		$swiftbank_numtrans=mysqli_fetch_array($swiftbank_restrans);
		if($swiftbank_numtrans>0){
		$fn = htmlspecialchars($swiftbank_numtrans['fname'], ENT_QUOTES, 'UTF-8');
		$ln = htmlspecialchars($swiftbank_numtrans['lname'], ENT_QUOTES, 'UTF-8');
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$depositeAmount=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$type=filter_var($_POST['swiftbank_type'], FILTER_SANITIZE_STRING);
		$statuse=filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
		$user = "$fn ' '$ln";
		$file=filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
		$a=date('Y-m-d');
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "TTR-$swiftbank_transcode";
		$tbranch = $_SESSION['branch'];
		$swiftbank_msgtrans=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,depositRequest,depositeAmount,type,method,statuse,user,posting_date,file,transby,transcode,tbranch) VALUES('$email','$depositRequest','$depositeAmount','$type','$method','$statuse','$user','$a','$file','$transby','$transcode','$tbranch')");
		if($swiftbank_msgtrans)
		{
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$swiftbank_restra = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$email'");
		$swiftbank_numtra=mysqli_fetch_array($swiftbank_restra);
		if($swiftbank_numtra>0){
		$fn = htmlspecialchars($swiftbank_numtrans['fname'], ENT_QUOTES, 'UTF-8');
		$ln = htmlspecialchars($swiftbank_numtrans['lname'], ENT_QUOTES, 'UTF-8');
		$depositRequest=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$sent=filter_var($_POST['swiftbank_depositRequest'], FILTER_SANITIZE_STRING);
		$method=filter_var($_POST['swiftbank_method'], FILTER_SANITIZE_STRING);
		$type=filter_var($_POST['swiftbank_outgoing'], FILTER_SANITIZE_STRING);
		$statuse=filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
		$file=filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
		$a=date('Y-m-d');
		$sender=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
		$email=filter_var($_POST['swiftbank_accno'], FILTER_SANITIZE_STRING);
		$user = filter_var($_POST['swiftbank_user'], FILTER_SANITIZE_STRING);
		$euser = "$fn ' '$ln";
		$cum_int = filter_var($_POST['swiftbank_cum_int'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "TR-$swiftbank_transcode";
		$tbranch = $_SESSION['branch'];
		$swiftbank_msgs=mysqli_query($swiftbank_con,"INSERT INTO  transactions(depositRequest,sent,method,type,statuse,file,posting_date,sender,email,user,euser,cum_int,transby,transcode,tbranch) VALUES('$depositRequest','$sent','$method','$type','$statuse','$file','$a','$sender','$email','$user','$euser','$cum_int','$transby','$transcode','$tbranch')");
		if($swiftbank_msgs)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Transfer succeeded!";
		}}}}
		else{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Transaction failed due to invalid account number";
		}}
	//approve deposit...
	if(isset($_POST['swiftbank_approve'])){
		$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
		$depositeAmount = filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
		$withdrawalAmount = filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
		$statuse = filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
		$pending = filter_var($_POST['swiftbank_pending'], FILTER_SANITIZE_STRING);
		$interest = filter_var($_POST['swiftbank_interest'], FILTER_SANITIZE_STRING);
		$interestr = filter_var($_POST['swiftbank_interestr'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$depositeAmount', withdrawalAmount='$withdrawalAmount', id='$id', interest='$interest', interestr='$interestr', statuse='$statuse', pending='$pending', transby='$transby' WHERE id='$id'");
	if($swiftbank_msg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Deposit approved';
		}
	}
	//declining deposit...
	if(isset($_POST['swiftbank_decline'])){
		$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
		$pending = filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
		$depositeAmount = filter_var($_POST['swiftbank_declineDeposit'], FILTER_SANITIZE_STRING);
		$comment = filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
		$statuse = filter_var($_POST['swiftbank_declineStatuse'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET pending='$pending', depositeAmount='$depositeAmount', comment='$comment', statuse='$statuse', transby='$transby' WHERE id='$id'");
	if($swiftbank_msg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Deposit declined';
		}
	}
?>

        <!-- Container Fluid-->
        <div class="container-fluid bg-gradient-light" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Savings Profile</h1> 
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>

          <div class="row">
            <!-- General Colors-->
            <div class="col-lg-4">
              <div class="card mb-4">
			  <?php if($swiftbank_biopic>=1): ?>
                <img src="../uploads/<?php echo $swiftbank_biopic; ?>" width="100%" >
				<?php else: ?>
				<img id="blah" src="../img/user.jpg" alt="your image" width="100%">
				<?php endif; ?>
                <div class="card-header bg-secondary align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?> - <?php echo $swiftbank_bioaccno; ?></h6>
                </div>
				<?php if($_SESSION['swiftbank_addep']=='Yes'): ?>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="#" data-toggle="modal" data-target="#newDeposit" id="#modalLong" >
                  <h6 class="m-0 font-weight-bold text-light">NEW DEPOSIT<i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
				<?php else: ?>
				<?php endif; ?>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="#" data-toggle="modal" data-target="#fundTransfer" id="#modalLong" >
                  <h6 class="m-0 font-weight-bold text-light">FUND TRANSFER <i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="cprofile?v=<?php echo $swiftbank_bioaccno; ?>">
                  <h6 class="m-0 font-weight-bold text-light">GO TO PROFILE <i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
              </div>
            </div>
            <!-- Savings information -->
			<?php if($swiftbank_confwithdraw == false): ?>
			<?php if($swiftbank_conftrans == false): ?>
			<?php if($swiftbank_cardconf == false): ?>
			<?php if($swiftbank_conf_ == false): ?>
            <div class="col-lg-8">
              <div class="card sm mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-danger text-light">
                        <div class="card-body">
                          Deposit : 
                         <!-- <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($totdeposit, 2, '.', ','); ?></h2></div>-->
                          <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($totdeposit); ?></h2></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-success text-light">
                        <div class="card-body">
                          Withdrawal :
                        <!--  <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_withsums+$swiftbank_transfsums-$reversedsum, 2, '.', ','); ?></h2></div>-->
                           <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_withsums+$swiftbank_transfsums-$reversedsum); ?></h2></div>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-primary text-light">
                        <div class="card-body">
                          Account Balance :
                          <!--<div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_accbalance, 2, '.', ','); ?></h2></div>-->
                           <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_accbalance); ?></h2></div>
						  <?php if($_SESSION['swiftbank_addwit']=='Yes'): ?>
						  <a href="#" class="btn bg-gradient-primary text-white" data-toggle="modal" data-target="#cashWithdrawal" id="#modalLong">Withdraw Now</a>
                        <?php else: ?>
						<?php endif; ?>
						</div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-success text-white">
                        <div class="card-body">
                          Savings Interest :
                         <!-- <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?></h2></div>-->
                           <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_alltimeint); ?></h2></div>
						  <?php if($_SESSION['swiftbank_addwit']=='Yes'): ?>
						  <a href="#" class="btn bg-gradient-success text-white" data-toggle="modal" data-target="#interestWit" id="#modalLong">Withdraw Now</a>
                        <?php else: ?>
						<?php endif; ?>
						</div>
                      </div>
                    </div>
				
				
                  <div class="table-responsive">
				  <div class="card-body border-top">
				  <a class="m-0 float-right btn btn-danger btn-sm" href="#">Export Report <i class="fas fa-chevron-right"></i></a>
				  <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light">TRANSACTIONS HISTORY</h6>
                </div>
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Date</th>
                        <th>Transaction</th>
						<th>Amount</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
						$swiftbank_accnum = $swiftbank_bioaccno;
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE email='$swiftbank_accnum' AND statuse!='' ORDER BY id DESC");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ret as $swiftbank_ret)
						{	
						$swiftbank_tradate = $swiftbank_ret['posting_date'];
						$swiftbank_tDate = date('jS F, Y', strtotime("$swiftbank_tradate"));//date joined...
						$swiftbank_wthdrawalrequest = $swiftbank_ret['withdrawalRequest'];
						$swiftbank_depositerequest = $swiftbank_ret['depositRequest'];
						if($swiftbank_depositerequest<='0'){
							$swiftbank_depositerequest = '';
						}else{
						//	$swiftbank_depositerequest = number_format($swiftbank_depositerequest, 2, '.', ',');
							$swiftbank_depositerequest = number_format($swiftbank_depositerequest);
						}
						if($swiftbank_wthdrawalrequest<='0'){
							$swiftbank_wthdrawalrequest = '';
						}else{
						//	$swiftbank_wthdrawalrequest = number_format($swiftbank_wthdrawalrequest, 2, '.', ',');
								$swiftbank_wthdrawalrequest = number_format($swiftbank_wthdrawalrequest);
						}
						?>
                      <tr>
                        <td><?php echo $swiftbank_tDate; ?></td>
                        <td><?php echo $swiftbank_ret['type'];?> <?php echo $swiftbank_ret['euser'];?></td>
						 <td>
						<a href="#" data-toggle='modal' data-target='#Det<?php echo $swiftbank_ret['id'];?>' id='#modalLong'><span class="text-secondary"><?php echo $swiftbank_depositerequest; ?></span> <span class="text-danger"><?php echo $swiftbank_wthdrawalrequest; ?> </span></a>
						<div class='modal fade' id='Det<?php echo $swiftbank_ret['id'];?>' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-primary text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>INFO</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<form action='' method='post'>
									<div class='input-group mb-3'>
									<p class='form-control'>Account: <strong><?php echo $swiftbank_ret['email'];?></strong></p>
									<p class='form-control'>Amount: <strong><?php echo $swiftbank_syscurrency; ?><?php echo $swiftbank_depositerequest; ?><?php echo $swiftbank_wthdrawalrequest; ?></strong></p>
									</div>
									
									<div class='input-group mb-3'>
									<p class='form-control'>Ref. No: <strong><?php echo $swiftbank_ret['transref'];?><?php echo $swiftbank_ret['transcode'];?></strong></p>
									<p class='form-control'><?php echo $swiftbank_ret['statuse'];?><?php echo $swiftbank_ret['pending'];?>: <strong><?php echo $swiftbank_ret['transby'];?></strong></p>
									</div>
									
									<div class='input-group mb-3'>
									<p class='form-control'>Comment: <strong><?php echo $swiftbank_ret['comment'];?><?php echo $swiftbank_ret['cmt'];?></strong></p>
									</div>
									</form>
									</div>
								  </div>
								</div>
							  </div>
						</td>
                        <td><span class="badge badge-success"><?php echo $swiftbank_ret['statuse'];?></span><span class="badge badge-danger"><?php echo $swiftbank_ret['pending'];?></span></td>
                       </tr>
                     <?php $cnt=$cnt+1; }} ?>
                    </tbody>
                  </table>
                </div>
				</div>
				
                  </div>
                </div>
              </div>
            </div>
		<?php else: ?>
	<!--- confirm deposit --->
		<div class="col-lg-8">
			<div class="card sm mb-4">
			<div class="card bg-gradient-light text-secondary">
             <div class="card-body">
			 <div class="card-body border-top">
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Deposit</h6>
                </div><br>
				<h2 class="text-center">You are about to deposit <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_depositeAmount']; ?> via <?php echo $_POST['swiftbank_method']; ?>!</h2>
				<form action="" method="post">
				<input hidden type="number" step="any" class="form-control" value="<?php echo $swiftbank_inttoday; ?>" name="swiftbank_cum_int" >
				<input type="number" step="any" class="form-control" name="swiftbank_depositeAmount" value="<?php echo $_POST['swiftbank_depositeAmount']; ?>" required hidden>
				<input type="date" class="form-control" value="<?php echo $_POST['swiftbank_posting_date']; ?>" name="swiftbank_posting_date" hidden>
				<button class="btn btn-secondary btn-space btn-block" name="swiftbank_payconf" type="submit"><i class="fas fa-check"></i> Yes, Continue</button>
				<button class="btn btn-danger btn-space btn-block" type="submit"><i class="fas fa-times"></i> Cancel</button>
				</form>
			</div>
			</div>
			</div>
		</div>
		</div>
		<?php endif; ?>
	<!--- confirming card deposit --->
		<?php else: ?>
		<div class="col-lg-8">
			<div class="card sm mb-4">
			<div class="card bg-gradient-light text-secondary">
             <div class="card-body">
			 <div class="card-body border-top">
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Deposit</h6>
                </div><br>
				<h2 class="text-center">You are about to deposit <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_depositeAmount']; ?> into <?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?>'s account via debit/credit card?</h2>
				<form action="" method="post">
				<button type='button' class='btn btn-secondary btn-block' onclick='payWithPaystack()'> Pay Now</button>
				<button class="btn btn-danger btn-space btn-block" type="submit"><i class="fas fa-times"></i> Cancel</button>
				</form>
			</div>
			</div>
			</div>
		</div>
		</div>
		<?php endif; ?>
	<!--- end card confirmation --->
	<?php else: ?>
	<!--- confirm transfer --->
		<div class="col-lg-8">
			<div class="card sm mb-4">
             <div class="card-body bg-gradient-light">
			 <div class="card-body border-top">
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Transfer</h6>
                </div><br>
				<h2 class="text-center">You are about to transfer <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_depositRequest']; ?> to <?php echo $fn; ?> <?php echo $ln; ?>!</h2>
				<form action="" method="post">
                <div class="input-group mb-3">
				<input hidden type="number" class="form-control" name="swiftbank_email" value="<?php echo $_POST['swiftbank_email']; ?>" required>
				<input hidden type="number" class="form-control" name="swiftbank_accno" value="<?php echo $swiftbank_bioaccno;?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_useremail" value="<?php echo $swiftbank_bioemail;?>" placeholder="" required>
                <input hidden type="text" class="form-control" name="swiftbank_euser" placeholder="Acc. Name">
				<input hidden type="text" class="form-control" name="swiftbank_user" value="<?php echo $swiftbank_biofname;?> <?php echo $swiftbank_biolname; ?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_file" value="<?php echo $swiftbank_biopic;?>">
				<input hidden type="text" class="form-control" name="swiftbank_type" value="Transfer from <?php echo $swiftbank_biofname;?> <?php echo $swiftbank_biolname; ?>" required>
				<input hidden type="text" class="form-control" name="swiftbank_outgoing" value="Transfer to" required>
				<input hidden type="text" class="form-control" name="swiftbank_statuse" value="Completed" required>
				<input hidden type="text" class="form-control" name="swiftbank_user_id" value="<?php echo $swiftbank_bioid;?>" required>
				<input hidden type="number" class="form-control" name="swiftbank_depositRequest" min="<?php echo $swiftbank_minwit; ?>" max="<?php echo $swiftbank_accbalance-$swiftbank_minbal; ?>" value="<?php echo $_POST['swiftbank_depositRequest']; ?>" placeholder="Amount" required>
				</div>
				<h5 hidden>Select method</h5>
				<label hidden class="custom-control custom-radio custom-control-inline" >
				<input type="radio" name="swiftbank_method" value="Transfer" checked="" class="custom-control-input"><span class="custom-control-label">e-Transfer</span>
				</label>
				<!--- this inserts cumulative interest --->
				<input hidden type="number" step="any" class="form-control" name="swiftbank_cum_int" value="<?php 
				echo number_format($swiftbank_inttoday, 2, '.', ',');
				?>" placeholder="Cumulative Saving Interest" required>
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_etransferconf" type="submit"><i class="fas fa-check-circle"></i> Yes, Transfer</button>
				<button class="btn btn-danger btn-space btn-block" type="submit"><i class="fas fa-times"></i> Cancel</button>
				</form>
			</div>
			</div>
		</div>
		</div>
		<?php endif; ?>
		<!--- end confirm transfer --->
		<?php else: ?>
		<!--- confirm withdraw --->
		<div class="col-lg-8">
			<div class="card sm mb-4">
             <div class="card-body bg-gradient-light">
			 <div class="card-body border-top">
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Transfer</h6>
                </div><br>
				<h2 class="text-center">Withdraw <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_withdrawalAmount']; ?>?</h2>
				<form action="" method="post">
				<input hidden type="number" step="any" class="form-control" value="<?php echo $swiftbank_inttoday; ?>" name="swiftbank_cum_int" >
				<input hidden type="number" step="any" class="form-control lg" name="swiftbank_withdrawalAmount" value="<?php echo $_POST['swiftbank_withdrawalAmount']; ?>" min="<?php echo $swiftbank_minbal; ?>" max="<?php echo $swiftbank_accbalance-$swiftbank_minbal;?>" placeholder="Amount" required>
				<br>
				<input hidden type="date" class="form-control" value="<?php echo $_POST['swiftbank_posting_date']; ?>" name="swiftbank_posting_date" >
				<input hidden type="text" class="form-control lg" name="swiftbank_comment" placeholder="Comment (Optional)">
				<input hidden type="text" name="swiftbank_user" value="<?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_user_id" value="<?php echo $swiftbank_bioid; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_email" value="<?php echo $swiftbank_bioaccno; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_file" value="<?php echo $swiftbank_biopic; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_method" value="Cash" checked="" class="custom-control-input" placeholder="method">
				<input hidden type="text" class="form-control" name="swiftbank_type" value="Withdrawal (Desk)" required>
				<input hidden type="text" class="form-control" name="swiftbank_statuse" value="Completed" required>
				<button class="btn btn-info  btn-space btn-block" name="swiftbank_withdrawconf" type="submit"><i class="fas fa-check-circle"></i> Confirm Withdrawal</button>
				<button class="btn btn-danger btn-space btn-block" type="submit"><i class="fas fa-times"></i> Cancel</button>
				</form>
			</div>
			</div>
		</div>
		</div>
		<?php endif; ?>
        </div>
          <!--Row-->
		  
 <!---- new deposit ---->
          <div class="modal fade" id="newDeposit" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-success text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">NEW DEPOSIT</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
				<input type="number" step="any" class="form-control" name="swiftbank_depositeAmount" placeholder="Amount" required>
				<br>
				<select class="form-control" name="swiftbank_method" required>
					<option>Cash</option>
					<option>Bank</option>
					<option>Card</option>
				</select>
				<br>
				<input type="text" class="form-control lg" name="swiftbank_comment" placeholder="Comment (Optional)">
				<br>
				<button class="btn btn-success btn-space btn-block" name="swiftbank_pay" type="submit"><i class="fas fa-check-circle"></i> Confirm Deposit</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end deposit ---->	
		 <?php if($_SESSION['swiftbank_addwit']=='Yes'): ?>
 <!---- cash withdrawal ---->
          <div class="modal fade" id="cashWithdrawal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-danger text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">CASH WITHDRAWAL</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
				<input type="number" step="any" class="form-control lg" name="swiftbank_withdrawalAmount" min="<?php echo $swiftbank_minbal; ?>" max="<?php echo $swiftbank_accbalance-$swiftbank_minbal;?>" placeholder="Amount" required>
				<br>
				<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_posting_date" >
				<br>
				<input type="text" class="form-control lg" name="swiftbank_comment" placeholder="Comment (Optional)">
				<br>
				<button class="btn btn-danger  btn-space btn-block" name="swiftbank_withdraw" type="submit"><i class="fas fa-check-circle"></i> Confirm Withdrawal</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end withdrawal ---->
		
		  <!---- interest withdrawal ---->
          <div class="modal fade" id="interestWit" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">WITHDRAW INTEREST</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
			<!--	<input type="number" step="any" class="form-control" name="swiftbank_withdrawalAmount" value="<?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?>" max="<?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?>" placeholder="Amount" required>-->
					<input type="number" step="any" class="form-control" name="swiftbank_withdrawalAmount" value="<?php echo number_format($swiftbank_alltimeint); ?>" max="<?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?>" placeholder="Amount" required>
				<input hidden type="number" step="any" class="form-control" name="swiftbank_with_int" value="<?php echo $swiftbank_alltimeint; ?>" placeholder="Amount" required>
				<br>
				<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_posting_date" >
				<br>
				<input type="text" class="form-control lg" name="swiftbank_comment" placeholder="Comment (Optional)">
				<br>
				<input hidden type="text" name="swiftbank_user" value="<?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_user_id" value="<?php echo $swiftbank_bioid; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_email" value="<?php echo $swiftbank_bioaccno; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_file" value="<?php echo $swiftbank_biopic; ?>" class="form-control">
				<input hidden type="text" name="swiftbank_method" value="Cash" checked="" class="custom-control-input" placeholder="method">
				<input hidden type="text" class="form-control" name="swiftbank_type" value="Interest" required>
				<input hidden type="text" class="form-control" name="swiftbank_statuse" value="Withdrawn" required>
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_withdrawint" type="submit"><i class="fas fa-check-circle"></i> Confirm Withdrawal</button>
				</form>
				
				</div>
              </div>
            </div>
          </div>
		  <!---- end interest withdrawal ---->
		<?php else: ?>
		<?php endif; ?>
		  <!---- fund transfer ---->
          <div class="modal fade" id="fundTransfer" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">FUND TRANSFER TO</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
                <div class="input-group mb-3">
                <div class="input-group-prepend"><span class="input-group-text">  </span></div>
				<input type="number" class="form-control" name="swiftbank_email" placeholder="Acc No." required>
				<input type="number" class="form-control" name="swiftbank_depositRequest" min="<?php echo $swiftbank_minwit; ?>" max="<?php echo $swiftbank_accbalance-$swiftbank_minbal; ?>" min="500" placeholder="Amount" required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_etransfer" type="submit"><i class="fas fa-check-circle"></i> Send</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end fund transfer ---->
        <!---Container Fluid-->
		</div>
	<script src='https://js.paystack.co/v1/inline.js'></script>
<!--- paystack js --->
	<script>
  function payWithPaystack(){
    var handler = PaystackPop.setup({
      key: 'pk_live_0913bc41bb4871bb73000d1dcf752ff71e492825',
      email: 'info@topsecret.com.ng',
      amount: <?php echo $depositeAmounts*100; ?>,
      currency: "UGX",
      ref: ''+Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
      firstname: 'Francis',
      lastname: 'Onuoha',
      // label: "Optional string that replaces customer email"
      metadata: {
         custom_fields: [
            {
                display_name: "Mobile Number",
                variable_name: "mobile_number",
                value: "+2568012345678"
            }
         ]
      },
      callback: function(response){
  window.location = "sah?reference=" + response.reference;
},
      onClose: function(){
          alert('window closed');
      }
    });
    handler.openIframe();
  }
</script>
<!---- end paystadck js ---->
     <?php include('footer.php'); ?>