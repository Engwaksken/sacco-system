<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
$swiftbank_transcode = mt_rand();
$swiftbank_confwithdraw = false;
$swiftbank_conftrans = false;
$swiftbank_cardconf = false;
$swiftbank_conf_ = false;
$swiftbank_diff = 0;
$swiftbank_user_id = 0;
$cnt = 0; // For counters if used later

// Initialize transaction-related arrays
$swiftbank_row = [];
$swiftbank_biorow = [];
$swiftbank_deprows = [];
$swiftbank_withrows = [];
$swiftbank_transfrows = [];
$swiftbank_totintrow = [];
$swiftbank_admrow = [];

if (isset($_GET['sah'])) {
    $swiftbank_transactions = intval($_GET['sah']); 
    $swiftbank_result = mysqli_query($swiftbank_con, "SELECT * FROM transactions WHERE user_id=$swiftbank_transactions");
}

if ($swiftbank_result && mysqli_num_rows($swiftbank_result) > 0) {
    $swiftbank_row = mysqli_fetch_assoc($swiftbank_result);

    $swiftbank_id = htmlspecialchars($swiftbank_row['id'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_user = htmlspecialchars($swiftbank_row['user'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_depositRequest = htmlspecialchars($swiftbank_row['depositRequest'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_method = htmlspecialchars($swiftbank_row['method'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_type = htmlspecialchars($swiftbank_row['type'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_euser = htmlspecialchars($swiftbank_row['euser'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_pending = htmlspecialchars($swiftbank_row['pending'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_accno = htmlspecialchars($swiftbank_row['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_withdrawalRequest = htmlspecialchars($swiftbank_row['withdrawalRequest'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_depositeAmount = htmlspecialchars($swiftbank_row['depositeAmount'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_withdrawalAmount = htmlspecialchars($swiftbank_row['withdrawalAmount'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_sent = htmlspecialchars($swiftbank_row['sent'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_statuse = htmlspecialchars($swiftbank_row['statuse'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_sender = htmlspecialchars($swiftbank_row['sender'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_file = htmlspecialchars($swiftbank_row['file'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_comment = htmlspecialchars($swiftbank_row['comment'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_cum_int = htmlspecialchars($swiftbank_row['cum_int'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_with_int = htmlspecialchars($swiftbank_row['with_int'] ?? '', ENT_QUOTES, 'UTF-8');
    $swiftbank_debit = htmlspecialchars($swiftbank_row['debit'] ?? '', ENT_QUOTES, 'UTF-8');
}

// Getting bio data
$swiftbank_biodata = mysqli_query($swiftbank_con, "SELECT * FROM users WHERE id='$swiftbank_transactions'");
$swiftbank_biorow = mysqli_fetch_assoc($swiftbank_biodata) ?? [];

$swiftbank_bioid = htmlspecialchars($swiftbank_biorow['id'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_biofname = htmlspecialchars($swiftbank_biorow['fname'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_biolname = htmlspecialchars($swiftbank_biorow['lname'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_bioaccno = htmlspecialchars($swiftbank_biorow['accno'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_bioemail = htmlspecialchars($swiftbank_biorow['email'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_bioaccofficer = htmlspecialchars($swiftbank_biorow['accofficer'] ?? '', ENT_QUOTES, 'UTF-8');
$swiftbank_biopic = htmlspecialchars($swiftbank_biorow['file'] ?? '', ENT_QUOTES, 'UTF-8');

	//getting money deposited so far...
		$swiftbank_dep= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno' AND savingspkgtype<='1'");
		$swiftbank_deprows = mysqli_fetch_assoc($swiftbank_dep); 
		$swiftbank_depsums = $swiftbank_deprows['totalsum'];
	//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
		$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno' AND savingspkgtype<='1' AND pending='Reversed'");
		$revrow = mysqli_fetch_assoc($revbalresult); 
		$reversedsum = $revrow['totalsum'];
	//so total deposit..
		$totdeposit = $swiftbank_depsums-$reversedsum;
	//getting money withdrawn so far...
		$swiftbank_with= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE user_id='$swiftbank_bioid' AND savingspkgtype<='1' AND statuse='Completed'");
		$swiftbank_withrows = mysqli_fetch_assoc($swiftbank_with); 
		$swiftbank_withsums = htmlspecialchars($swiftbank_withrows['totalsum'], ENT_QUOTES, 'UTF-8');
	//getting money transfered so far...
		$swiftbank_transf= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE email='$swiftbank_bioaccno'");
		$swiftbank_transfrows = mysqli_fetch_assoc($swiftbank_transf); 
		$swiftbank_transfsums = htmlspecialchars($swiftbank_transfrows['totalsum'], ENT_QUOTES, 'UTF-8');
	//getting other transaction fees...
		$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$swiftbank_bioaccno' AND savingspkgtype<='1'");
		$transactrow = mysqli_fetch_assoc($transactresult); 
		$transactsum = $transactrow['totalsum'];
	//Account balance//
		$swiftbank_exps = (float)$swiftbank_withsums+(float)$swiftbank_transfsums+(float)$transactsum;
		$swiftbank_accbalance = (float)$swiftbank_depsums-$swiftbank_exps;
	/////Savings interest////////////////////////
	//annual savings interest rate from admin settings...
		$swiftbank_yrlyint= mysqli_query($swiftbank_con,"SELECT savingsInterest FROM settings LIMIT 1");
		$swiftbank_yrlyintrow = mysqli_fetch_assoc($swiftbank_yrlyint);
		$swiftbank_yearlyinte = (float)$swiftbank_yrlyintrow['savingsInterest'];
	//interest earned day by day on the running balance, minus interest already withdrawn
		$swiftbank_int = swift_primary_interest($swiftbank_bioaccno, $swiftbank_bioid, $swiftbank_yearlyinte);
		$swiftbank_inttoday = $swiftbank_int['since_last']; //accrued since the last balance change (stored as cum_int)
		$swiftbank_alltimeint = $swiftbank_int['available']; //interest the customer can withdraw now
		$swiftbank_totalwith = $swiftbank_int['withdrawn'];
		$swiftbank_depinterest = max(0, $swiftbank_accbalance)*$swiftbank_yearlyinte/100; //projected yearly interest
	///////////////// savings interest ends ///////////////
	// Latest (new) deposit on the primary account: real money in only.
	// Transfers from other customers and old FD liquidations still count in Total Deposit and the balance.
		$swiftbank_lastdep = mysqli_fetch_assoc(mysqli_query($swiftbank_con,"SELECT depositeAmount, posting_date FROM transactions WHERE email='$swiftbank_bioaccno' AND savingspkgtype<='1' AND depositeAmount>0 AND statuse='Completed' AND pending<>'Reversed' AND type NOT LIKE 'Transfer from%' AND type<>'FD Liquidation' ORDER BY posting_date DESC, id DESC LIMIT 1"));
	// Latest (new) withdrawal: money that actually left the SACCO -
	// completed cash withdrawals, and bank transfers that staff marked Successful.
	// Transfers to other customers still count in Total Withdrawal and the balance.
		$swiftbank_lastwit = mysqli_fetch_assoc(mysqli_query($swiftbank_con,"SELECT posting_date, CASE WHEN sent>0 THEN sent ELSE withdrawalAmount END AS amt FROM transactions WHERE (user_id='$swiftbank_bioid' AND savingspkgtype<='1' AND statuse='Completed' AND withdrawalAmount>0) OR (email='$swiftbank_bioaccno' AND tid<>'' AND sent>0 AND statuse='Successful') ORDER BY posting_date DESC, id DESC LIMIT 1"));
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
		$savingspkg=filter_var($_POST['swiftbank_accpkg'], FILTER_SANITIZE_STRING);
		if($methods=='Card (PayStack)'){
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
		$savingspkgtype = $savingspkg;
		$posting_date = date('Y-m-d');
		$cum_int = $swiftbank_inttoday;
		$accofficer = $swiftbank_bioaccofficer;
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_cardmsg=mysqli_query($swiftbank_con,"INSERT INTO transactions(user,depositRequest,method,type,pending,file,user_id,email,comment,posting_date,cum_int,accofficer,transby,transcode,tbranch,savingspkgtype) VALUES('$user','$depositRequest','$method','$type','$pending','$file','$user_id','$email','$comment','$posting_date','$cum_int','$accofficer','$transby','$transcode','$tbranch','$savingspkgtype')");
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
		$method=filter_var($_POST['swiftbank_methods'], FILTER_SANITIZE_STRING);
		$comment=filter_var($_POST['swiftbank_comments'], FILTER_SANITIZE_STRING);
		$type='Deposit (Desk)';
		$statuse='Completed';
		$file=$swiftbank_biopic;
		$user_id=$swiftbank_bioid;
		$email=$swiftbank_bioaccno;
		$savingsInterest=$swiftbank_savingsInterest;
		$posting_date=date('Y-m-d');
		$cum_int = $swiftbank_inttoday;
		$savingspkgtype = filter_var($_POST['swiftbank_savingspkgtype'], FILTER_SANITIZE_STRING);
		if($savingspkgtype!='1'){
			$cum_int = '0';
		} 
		$interest=$depositeAmount*$swiftbank_savingsInterest/100;
		$accofficer = $swiftbank_bioaccofficer;
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "DR-$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO transactions(user,email,comment,depositeAmount,depositRequest,type,method,statuse,posting_date,cum_int,interest,file,user_id,accofficer,transby,transcode,tbranch,savingspkgtype) VALUES('$user','$email','$comment','$depositeAmount','$depositRequest','$type','$method','$statuse','$posting_date','$cum_int','$interest','$file','$user_id','$accofficer','$transby','$transcode','$tbranch','$savingspkgtype')");
		if($swiftbank_msg)
		{
			swift_flash("Deposit of ".$swiftbank_syscurrency.number_format((float)$depositeAmount, 2)." to ".$user." completed");
			swift_redirect('sah?sah='.$swiftbank_transactions);
		}
		}
		if(isset($_GET['reference'])){//confirming payment..
		$swiftbank_ref = $_GET['reference'];
		$swiftbank_reference = "CDP$swiftbank_ref";
		$pending = '';
		$statuse = 'Completed';
		$swiftbank_payquery = mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE transcode='$swiftbank_reference'");
		$swiftbank_querynum=mysqli_fetch_array($swiftbank_payquery);
		if($swiftbank_querynum>0){
		$swiftbank_conf_payrequest=$swiftbank_querynum['depositRequest'];
		$swiftbank_conf_userid=$swiftbank_querynum['user_id'];
		}
		$swiftbank_finalresult = mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$swiftbank_conf_payrequest', pending='$pending', statuse='$statuse' WHERE transcode='$swiftbank_reference'");
		if($swiftbank_finalresult){
		swift_flash("Card deposit confirmed");
		swift_redirect('sah?sah='.(int)$swiftbank_conf_userid);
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
		$savingspkgtype = filter_var($_POST['swiftbank_savingspkgtype'], FILTER_SANITIZE_STRING);
		$cum_int = filter_var($_POST['swiftbank_cum_int'], FILTER_SANITIZE_STRING);
		$sfname = $_SESSION['swiftbank_fname'];
		$slname = $_SESSION['swiftbank_lname'];
		$transby = "$sfname ' '$slname";
		$transcode = "WTR-$swiftbank_transcode";
		$tbranch = $_SESSION['swiftbank_branch'];
		$swiftbank_wamt = (float)$withdrawalAmount;
		if(swift_is_fixed_pkg($savingspkgtype)){
			swift_flash("Fixed savings are withdrawn from Fixed Deposit > Manage Savings", 'danger');
			swift_redirect('sah?sah='.$swiftbank_transactions);
		}
		if($savingspkgtype <= '1'){
			$swiftbank_wmax = $swiftbank_accbalance - (float)$swiftbank_minbal;
		}else{
			$swiftbank_wmax = swift_pkg_balance($swiftbank_bioaccno, $swiftbank_bioid, $savingspkgtype) - (float)$swiftbank_minbal;
		}
		if($swiftbank_wamt <= 0 || $swiftbank_wamt > $swiftbank_wmax){
			swift_flash("Withdrawal refused: the most that can be withdrawn is ".$swiftbank_syscurrency.number_format(max(0,$swiftbank_wmax), 2), 'danger');
			swift_redirect('sah?sah='.$swiftbank_transactions);
		}
		$user = swift_esc($user); $comment = swift_esc($comment); $savingspkgtype = swift_esc($savingspkgtype);
		$swiftbank_msg_=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,comment,withdrawalAmount,withdrawalRequest,type,method,posting_date,savingspkgtype,cum_int,statuse,user,file,user_id,transby,transcode,tbranch) VALUES('$email','$comment','$withdrawalAmount','$withdrawalRequest','$type','$method','$posting_date','$savingspkgtype','$cum_int','$statuse','$user','$file','$user_id','$transby','$transcode','$tbranch')");
		if($swiftbank_msg_)
		{
			swift_flash("Withdrawal of ".$swiftbank_syscurrency.number_format($swiftbank_wamt, 2)." completed");
			swift_redirect('sah?sah='.$swiftbank_transactions);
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
		$withdrawalAmount = round((float)str_replace(',', '', $withdrawalAmount), 2);
		$withdrawalRequest = $withdrawalAmount;
		$with_int = $withdrawalAmount;
		if($withdrawalAmount <= 0 || $withdrawalAmount > $swiftbank_alltimeint){
			swift_flash("Interest withdrawal refused: available interest is ".$swiftbank_syscurrency.number_format($swiftbank_alltimeint, 2), 'danger');
			swift_redirect('sah?sah='.$swiftbank_transactions);
		}
		$user = swift_esc($user); $comment = swift_esc($comment);
		$swiftbankmsg=mysqli_query($swiftbank_con,"INSERT INTO  transactions(email,comment,withdrawalAmount,with_int,withdrawalRequest,type,method,posting_date,statuse,user,file,user_id,transby,transcode,tbranch) VALUES('$email','$comment','$withdrawalAmount','$with_int','$withdrawalRequest','$type','$method','$posting_date','$statuse','$user','$file','$user_id','$transby','$transcode','$tbranch')");
		if($swiftbankmsg)
		{
			swift_flash("Interest withdrawal of ".$swiftbank_syscurrency.number_format($withdrawalAmount, 2)." completed");
			swift_redirect('sah?sah='.$swiftbank_transactions);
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
			swift_flash("Transfer succeeded!");
			swift_redirect('sah?sah='.$swiftbank_transactions);
		}}}}
		else{
			swift_flash("Transaction failed due to invalid account number", 'danger');
			swift_redirect();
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
		swift_flash('Deposit approved');
		swift_redirect();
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
		swift_flash('Deposit declined', 'warning');
		swift_redirect();
		}
	}
	//deleting account...
	if(isset($_POST['swiftbank_deletuacc'])){
		$ids = filter_var($_POST['sawiftbank_aids'], FILTER_SANITIZE_STRING);
		$swiftbank_uaids=mysqli_query($swiftbank_con,"DELETE FROM sacco WHERE id='$ids'");
	if($swiftbank_uaids)
	{
		swift_flash('Savings package deleted', 'warning');
		swift_redirect();
		}
	}
?>
<style>
	/* this style points to the collapsible edit button */
	.collapsible {
	  background-color: gray;
	  color: white;
	  cursor: pointer;
	  padding: 7px;
	  border-radius:5px;
	  border: none;
	  text-align: left;
	  outline: none;
	  font-size: 15px;
	}

	.collapsible:after {
	  content: '\002B';
	  color: white;
	  font-weight: bold;
	}

	.content {
	margin-top: 5px;
	  padding: 0;
	  max-height: 0;
	  overflow: hidden;
	  transition: max-height 0.2s ease-out;
	}
</style>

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
				<a href="#" data-toggle="modal" data-target="#fundTransfer" id="#modalLong">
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
                <div class="card-header py-3 bg-gradient-secondary d-flex flex-row align-items-center justify-content-between">
				<h4 class="mb-0 text-light">Primary Savings</h4>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-danger text-light">
                        <div class="card-body">
                          New Deposit :
                          <?php if($swiftbank_lastdep): ?>
                          <h3 class="mb-1"><?php echo $swiftbank_currency; ?><?php echo number_format((float)$swiftbank_lastdep['depositeAmount']); ?></h3>
                          <div class="small text-white-50">
                            <?php echo $swiftbank_lastdep['posting_date'] == date('Y-m-d') ? '<span class="badge badge-light">Today</span>' : htmlspecialchars(date('jS M, Y', strtotime($swiftbank_lastdep['posting_date']))); ?>
                          </div>
                          <?php else: ?>
                          <h3 class="mb-1">-</h3>
                          <div class="small text-white-50">No deposits yet</div>
                          <?php endif; ?>
                          <div class="small mt-2 pt-2" style="border-top:1px solid rgba(255,255,255,.3);">Total Deposit: <strong><?php echo $swiftbank_currency; ?><?php echo number_format($totdeposit); ?></strong></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-success text-light">
                        <div class="card-body">
                          New Withdrawal :
                          <?php if($swiftbank_lastwit): ?>
                          <h3 class="mb-1"><?php echo $swiftbank_currency; ?><?php echo number_format((float)$swiftbank_lastwit['amt']); ?></h3>
                          <div class="small text-white-50">
                            <?php echo $swiftbank_lastwit['posting_date'] == date('Y-m-d') ? '<span class="badge badge-light">Today</span>' : htmlspecialchars(date('jS M, Y', strtotime($swiftbank_lastwit['posting_date']))); ?>
                          </div>
                          <?php else: ?>
                          <h3 class="mb-1">-</h3>
                          <div class="small text-white-50">No withdrawals yet</div>
                          <?php endif; ?>
                          <div class="small mt-2 pt-2" style="border-top:1px solid rgba(255,255,255,.3);">Total Withdrawal: <strong><?php echo $swiftbank_currency; ?><?php echo number_format((int)$swiftbank_withsums+(int)$swiftbank_transfsums-(int)$reversedsum); ?></strong></div>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-primary text-light">
                        <div class="card-body">
                          Account Balance :
                         <!-- <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_accbalance, 2, '.', ','); ?></h2></div>-->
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
                          <div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_alltimeint, 2); ?></h2>
                          <div class="text-white-50 small">Rate <?php echo $swiftbank_yearlyinte; ?>% p.a. &middot; earned <?php echo number_format($swiftbank_int['earned'], 2); ?> &middot; withdrawn <?php echo number_format($swiftbank_totalwith, 2); ?></div></div>
                           <!--<div class="text-white-50 small"><h2><?php echo $swiftbank_currency; ?><?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?></h2></div>-->
						  <?php if($_SESSION['swiftbank_addwit']=='Yes'): ?>
						  <a href="#" class="btn bg-gradient-success text-white" data-toggle="modal" data-target="#interestWit" id="#modalLong">Withdraw Now</a>
                        <?php else: ?>
						<?php endif; ?>
						</div>
                      </div>
                    </div>
					
					<div class="col-lg-12 mb-4">
					  <button class="collapsible" style="width:120px;">View more...</button>
						<div class="content mt-10 mb-10">
						<!--- savings products begin --->
						<table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Savings Package</th>
                        <th>Balance</th>
						<th>Annual Int.</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
					$sawiftbank_useraccount = $swiftbank_bioaccno;
					$sawiftbank_userno = $swiftbank_bioid;
					$sawiftbank_query = "SELECT * FROM sacco WHERE accno='$sawiftbank_useraccount' AND user_no='$sawiftbank_userno' AND ".swift_not_fixed_sql('pkg')." ORDER BY id DESC";
					$sawiftbank_result = mysqli_query($swiftbank_con,$sawiftbank_query);
					while($sawiftbank_row = mysqli_fetch_array($sawiftbank_result)){
						$sawiftbank_id = htmlspecialchars($sawiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_pkg = htmlspecialchars($sawiftbank_row['pkg'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_swift_user = htmlspecialchars($sawiftbank_row['swift_user'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_swift_accno = htmlspecialchars($sawiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_user_idno = htmlspecialchars($sawiftbank_row['user_no'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_regby = htmlspecialchars($sawiftbank_row['regby'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_atbranch = htmlspecialchars($sawiftbank_row['atbranch'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_postdate = htmlspecialchars($sawiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
						//getting money deposited so far...
						$sawiftbank_dep= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg'");
						$sawiftbank_deprows = mysqli_fetch_assoc($sawiftbank_dep); 
						$sawiftbank_depsums = $sawiftbank_deprows['totalsum'];
						//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
						$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$sawiftbank_useraccount' AND pending='Reversed'");
						$revrow = mysqli_fetch_assoc($revbalresult); 
						$reversedsum = $revrow['totalsum'];
						//so total deposit..
						$totdeposit = $sawiftbank_depsums-$reversedsum;
						//getting money withdrawn so far...
						$sawiftbank_with= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE user_id='$sawiftbank_userno' AND savingspkgtype='$sawiftbank_pkg' AND statuse='Completed'");
						$sawiftbank_withrows = mysqli_fetch_assoc($sawiftbank_with); 
						$sawiftbank_withsums = htmlspecialchars($sawiftbank_withrows['totalsum'], ENT_QUOTES, 'UTF-8');
						//getting money transfered so far...
						$sawiftbank_transf= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE email='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg'");
						$sawiftbank_transfrows = mysqli_fetch_assoc($sawiftbank_transf); 
						$sawiftbank_transfsums = htmlspecialchars($sawiftbank_transfrows['totalsum'], ENT_QUOTES, 'UTF-8');
						//getting other transaction fees...
						$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg'");
						$transactrow = mysqli_fetch_assoc($transactresult); 
						$transactsum = $transactrow['totalsum'];
						//minimum balance...not yet added to sawiftbank_exps...
						$minresult= mysqli_query($swiftbank_con,"SELECT SUM(minbal) AS totalsum FROM settings");
						$minrow = mysqli_fetch_assoc($minresult); 
						$minsum = $minrow['totalsum'];
						//Account balance//
						$sawiftbank_exps = (int)$sawiftbank_withsums+(int)$sawiftbank_transfsums+(int)$transactsum;
						$sawiftbanks_accbalance = $sawiftbank_depsums-$sawiftbank_exps;
						//****** max withdrawal ******///
						$swift_max = (int)$sawiftbanks_accbalance-(int)$swiftbank_minbal;
						/////Savings interest////////////////////////
						//Getting total interest withdrawn so far...
							$sawiftbanks_wit_int= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE email='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg'");
							$sawiftbanks_wit_introws = mysqli_fetch_assoc($sawiftbanks_wit_int); 
							$sawiftbanks_totalwith = htmlspecialchars($sawiftbanks_wit_introws['totalsum'], ENT_QUOTES, 'UTF-8');
						//bringing interest rate from admin settings...
						//calculating interest yearly for acc balance
							$sawiftbanks_yrlyint= mysqli_query($swiftbank_con,"SELECT SUM(pinterest) AS totalsum FROM savingspro WHERE packagen='$sawiftbank_pkg'");
							$sawiftbanks_yrlyintrow = mysqli_fetch_assoc($sawiftbanks_yrlyint); 
							$sawiftbanks_yearlyinte = htmlspecialchars($sawiftbanks_yrlyintrow['totalsum'], ENT_QUOTES, 'UTF-8');
						//GET TODAY'S DATE AND FETCH USER LAST TRANSACTION DATE IN ORDER TO GENERATE INTEREST TODAY
							$sawiftbanks_currentDate = date('Y-m-d');
							$sawiftbanks_dt = $sawiftbanks_currentDate;
							$sawiftbanks_query = "SELECT * FROM transactions WHERE email='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg' AND statuse='Completed' ORDER BY id DESC LIMIT 1";
							$sawiftbanks_result_ = mysqli_query($swiftbank_con,$sawiftbanks_query);
							while($sawiftbanks_row_ = mysqli_fetch_array($sawiftbanks_result_)){
							$sawiftbanks_id = htmlspecialchars($sawiftbanks_row_['id'], ENT_QUOTES, 'UTF-8');
							$sawiftbanks_posting_date = $sawiftbanks_row_['posting_date'];
							$sawiftbanks_start = strtotime($sawiftbanks_posting_date);
							$sawiftbanks_end = strtotime($sawiftbanks_dt);
						//getting the number of days since the last transaction...
							$sawiftbanks_diff = ($sawiftbanks_end-$sawiftbanks_start)/60/60/24;
							}
						//getting current interest this day...
							$sawiftbanks_depinterest = $sawiftbanks_accbalance*$sawiftbanks_yearlyinte/100; //this is exact yearly interest
							$sawiftbanks_dailyinterest = $sawiftbanks_depinterest/365; //this is exact daily interest
						//////// the commented blocks below is suspended for daily interest counts //////////
						// getting total cumulative interest so far...
						//	$sawiftbanks_totint= mysqli_query($swiftbank_con,"SELECT SUM(cum_int) AS totalsum FROM transactions WHERE email='$sawiftbank_useraccount' AND savingspkgtype='$sawiftbank_pkg' AND statuse='Completed'");
						//	$sawiftbanks_totintrow = mysqli_fetch_assoc($sawiftbanks_totint); 
						//	$sawiftbanks_totalcumint = htmlspecialchars($sawiftbanks_totintrow['totalsum'], ENT_QUOTES, 'UTF-8');
						//therefore account balance is this:
						//	$sawiftbanks_inttoday = $sawiftbanks_dailyinterest*$sawiftbanks_diff;
						//	$sawiftbanks_alltimeints = (int)$sawiftbanks_totalcumint+(int)$sawiftbanks_inttoday-(int)$sawiftbanks_totalwith;
						///////////////// savings interest ends ///////////////
						  echo "<tr>";
							echo "<td class='bg-gradient-light'>".$sawiftbank_pkg."</td>";
							echo "<td>".$sawiftbank_syscurrency."".number_format($sawiftbanks_accbalance, 2, '.', ',')."</td>";
							echo "<td>".number_format($sawiftbanks_depinterest, 2, '.', ',')." </td>";
							echo "<td><a href='' class='btn btn-info btn-sm' data-toggle='modal' data-target='#cashWithdrawal".$sawiftbank_id."' id='#modalLong'><i class='fas fa-minus'></i></a>
							<a href='' class='btn btn-info btn-sm' data-toggle='modal' data-target='#view".$sawiftbank_id."' id='#modalLong'><i class='fas fa-eye'></i></a>
							<!---- cash withdrawal ---->
						  <div class='modal fade' id='cashWithdrawal".$sawiftbank_id."' tabindex='-1' role='dialog'
							aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
							<div class='modal-dialog' role='document'>
							  <div class='modal-content'>
								<div class='modal-header bg-gradient-danger text-white'>
								  <h5 class='modal-title' id='exampleModalLongTitle'>CASH WITHDRAWAL</h5>
								  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
									<span aria-hidden='true'>&times;</span>
								  </button>
								</div>
								<div class='modal-body'>
								<p>Withdrawing from <span class='text-danger'>".$sawiftbank_pkg."</span></p>
								<form action='' method='post'>
								<input type='number' step='any' class='form-control lg' name='swiftbank_withdrawalAmount' min='".$swiftbank_minbal."' max='".$swift_max."' placeholder='Amount' required>
								<br>
								<input type='date' class='form-control' value='".date('Y-m-d')."' name='swiftbank_posting_date' >
								<br>
								<input type='text' class='form-control lg' name='swiftbank_comment' placeholder='Comment (Optional)'>
								<br>
								<input type='text' class='form-control lg' name='swiftbank_savingspkgtype' value='".$sawiftbank_pkg."' hidden>
								<br>
								<button class='btn btn-danger  btn-space btn-block' name='swiftbank_withdraw' type='submit'><i class='fas fa-check-circle'></i> Confirm Withdrawal</button>
								</form>
								</div>
							  </div>
							</div>
						  </div>
						<!---- end withdrawal ---->
						<!---- view info ---->
						  <div class='modal fade' id='view".$sawiftbank_id."' tabindex='-1' role='dialog'
							aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
							<div class='modal-dialog' role='document'>
							  <div class='modal-content'>
								<div class='modal-header bg-gradient-secondary text-white'>
								  <h5 class='modal-title' id='exampleModalLongTitle'>Account Info</h5>
								  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
									<span aria-hidden='true'>&times;</span>
								  </button>
								</div>
								<div class='modal-body'>
								<p>Created: <span class='text-danger'>".$sawiftbank_postdate."</span></p>
								<p>Branch: <span class='text-danger'>".$sawiftbank_atbranch."</span></p>
								<p>Personnel: <span class='text-danger'>".$sawiftbank_regby."</span></p>
								<a href='#' class='btn bg-gradient-danger text-white btn-sm' data-toggle='modal' data-target='#de".$sawiftbank_id."' id='#modalLong'><i class='fas fa-trash'></i> Delete Account</a>
								</div>
							  </div>
							</div>
						  </div>
						  <!---- Confirm del ---->
						  <div class='modal fade' id='de".$sawiftbank_id."' tabindex='-1' role='dialog'
							aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
							<div class='modal-dialog' role='document'>
							  <div class='modal-content'>
								<div class='modal-header bg-gradient-secondary text-white'>
								  <h5 class='modal-title' id='exampleModalLongTitle'>Confirm delete</h5>
								  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
									<span aria-hidden='true'>&times;</span>
								  </button>
								</div>
								<div class='modal-body'>
								<form action='' method='post'>
								<input type='text' name='sawiftbank_aids' value='".$sawiftbank_id."' required hidden>
								<p>This action will permanently delete this savings account and it's associated data. Are you sure to delete <span class='text-danger'>'".$sawiftbank_pkg."'</span> for ".$swiftbank_biofname." ".$swiftbank_biolname."?</p>
								<button type='submit' name='swiftbank_deletuacc' class='btn btn-danger btn-sm float-right'>Delete</button>
								</form>
								</div>
							  </div>
							</div>
						  </div>
							</td>";
						  echo "</tr>";
						 }
					?>
                    </tbody>
                  </table>
						</div>
                    <!--- end collapsible ---->  
					</div>
				
                  <div class="table-responsive">
				  <div class="card-body border-top">
				  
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
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE email='$swiftbank_accnum' AND statuse!='' AND savingspkgtype<>'".SWIFT_FD_PKG."' AND ".swift_not_fixed_sql('savingspkgtype')." ORDER BY id DESC");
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
							$swiftbank_depositerequest = number_format($swiftbank_depositerequest);
							//	$swiftbank_depositerequest = number_format($swiftbank_depositerequest, 2, '.', ',');
						}
						if($swiftbank_wthdrawalrequest<='0'){
							$swiftbank_wthdrawalrequest = '';
						}else{
						//	$swiftbank_wthdrawalrequest = number_format($swiftbank_wthdrawalrequest, 2, '.', ',');
								$swiftbank_wthdrawalrequest = number_format($swiftbank_wthdrawalrequest);
						}
						$savingstype = $swiftbank_ret['savingspkgtype'];
						if($savingstype<='1'){
							$savingstype = 'Primary Account';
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
									<p class='form-control'>Acc/No: <strong><?php echo $swiftbank_ret['email'];?></strong></p>
									<p class='form-control'>Amount: <strong><?php echo $swiftbank_syscurrency; ?><?php echo $swiftbank_depositerequest; ?><?php echo $swiftbank_wthdrawalrequest; ?></strong></p>
									</div>
									
									<div class='input-group mb-3'>
									<p class='form-control'>Account: <strong><?php echo $savingstype; ?></strong></p>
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
				<input hidden type="text" class="form-control" value="<?php echo $savingspkg; ?>" name="swiftbank_savingspkgtype" >
				<input type="number" step="any" class="form-control" name="swiftbank_depositeAmount" value="<?php echo $_POST['swiftbank_depositeAmount']; ?>" required hidden>
				<input type="text" class="form-control" name="swiftbank_methods" value="<?php echo $_POST['swiftbank_method']; ?>" required hidden>
				<input type="text" class="form-control" name="swiftbank_comments" value="<?php echo $_POST['swiftbank_comment']; ?>" hidden>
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
				echo number_format($swiftbank_inttoday, 2, '.', '');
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
                  <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Withrawal</h6>
                </div><br>
				<h2 class="text-center">Withdraw <?php echo $swiftbank_syscurrency; ?><?php echo $_POST['swiftbank_withdrawalAmount']; ?>?</h2>
				<form action="" method="post">
				<input hidden type="number" step="any" class="form-control" value="<?php echo $swiftbank_inttoday; ?>" name="swiftbank_cum_int" >
				<input hidden type="number" step="any" class="form-control lg" name="swiftbank_withdrawalAmount" value="<?php echo $_POST['swiftbank_withdrawalAmount']; ?>" placeholder="Amount" required>
				<br>
				<input hidden type="date" class="form-control" value="<?php echo $_POST['swiftbank_posting_date']; ?>" name="swiftbank_posting_date" >
				<input type='text' class='form-control lg' name='swiftbank_savingspkgtype' value='<?php echo $_POST['swiftbank_savingspkgtype']; ?>' hidden>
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
				<?php 
				$swiftbank_gateret= mysqli_query($swiftbank_con,"SELECT * FROM gatesways WHERE status='1'");
				$swiftbank_gatenum=mysqli_fetch_array($swiftbank_gateret);
				if($swiftbank_gatenum>0)
				{
				foreach($swiftbank_gateret as $swiftbank_gateret)
				{	?>
					<option><?php echo $swiftbank_gateret['gway']; ?></option>
				<?php $cnt=$cnt+1; }} ?>
				</select>
				<br>
				<select class="form-control" name="swiftbank_accpkg" required>
				<option selected disabled>Select Account</option>
				<option value='1'>Primary Account</option>
				<?php 
				$suseracc = $swiftbank_bioaccno;
				$swiftbank_saveret= mysqli_query($swiftbank_con,"SELECT * FROM sacco WHERE accno='$swiftbank_bioaccno' AND ".swift_not_fixed_sql('pkg'));
				$swiftbank_savenum=mysqli_fetch_array($swiftbank_saveret);
				if($swiftbank_savenum>0)
				{
				foreach($swiftbank_saveret as $swiftbank_saveret)
				{	?>
					<option value='<?php echo $swiftbank_saveret['pkg']; ?>'><?php echo $swiftbank_saveret['pkg']; ?></option>
				<?php $cnt=$cnt+1; }} ?>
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
				<input type="number" step="any" class="form-control lg" name="swiftbank_withdrawalAmount" min="<?php echo $swiftbank_minbal; ?>" max="<?php echo max(0,$swiftbank_accbalance-(float)$swiftbank_minbal);?>" placeholder="Amount" required>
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
				<!--<input type="number" step="any" class="form-control" name="swiftbank_withdrawalAmount" value="<?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?>" max="<?php echo number_format($swiftbank_alltimeint, 2, '.', ','); ?>" placeholder="Amount" required>-->
			
				<input type="number" step="0.01" min="0.01" class="form-control" name="swiftbank_withdrawalAmount" value="<?php echo number_format($swiftbank_alltimeint, 2, '.', ''); ?>" max="<?php echo number_format($swiftbank_alltimeint, 2, '.', ''); ?>" placeholder="Amount" required>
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
		<!--- collapsible edit button --->
		<script>
		var coll = document.getElementsByClassName("collapsible");
		var i;

		for (i = 0; i < coll.length; i++) {
		  coll[i].addEventListener("click", function() {
			this.classList.toggle("active");
			var content = this.nextElementSibling;
			if (content.style.maxHeight){
			  content.style.maxHeight = null;
			} else {
			  content.style.maxHeight = content.scrollHeight + "px";
			} 
		  });
		}
		</script>
		<!--- end collapsible edit --->
<?php if($swiftbank_gatesstatus == '1'): ?>
<?php include('app_api.php'); ?>
<?php else: ?>
<?php endif; ?>
<?php include('footer.php'); ?>