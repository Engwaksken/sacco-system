<?php
ob_start();
session_start();
include ('dbconnect.php');
include_once(__DIR__.'/admin/swift_helpers.php');
date_default_timezone_set('Africa/Nairobi');
include("checklogin.php");
check_login();
	$email=$_SESSION['login'];
	$accountno=$_SESSION['accno'];
	$sender=$_SESSION['id'];
	//user profile...
	$swiftbank_userresult=mysqli_query($swiftbank_con, "SELECT * FROM users WHERE accno='".swift_esc($email)."'");
	$swiftbank_userrow = $swiftbank_userresult ? $swiftbank_userresult->fetch_array() : null;
	if(!$swiftbank_userrow){ // account removed while logged in
		session_unset();
		echo '<script>window.location="./";</script>';
		exit;
	}
	if($swiftbank_userresult){
	$id = $swiftbank_userrow['id'];
	$swiftbank_userphoto = htmlspecialchars($swiftbank_userrow['file'], ENT_QUOTES, 'UTF-8');
	$swiftbank_useraccofficer = htmlspecialchars($swiftbank_userrow['accofficer'], ENT_QUOTES, 'UTF-8');
	$swiftbank_userveriphone = htmlspecialchars($swiftbank_userrow['veriphone'], ENT_QUOTES, 'UTF-8');
	$swiftbank_usermob = htmlspecialchars($swiftbank_userrow['contact'], ENT_QUOTES, 'UTF-8');
	$swiftbank_val = '';
	if($swiftbank_usermob<='0'){
		$swiftbank_val = 'void';
	}
	if($swiftbank_userveriphone!=''){
		$swiftbak_verified = '- Verified';
	}
	}//////////////////////////////////////////
	///loan counts...
$swiftbank_cresultlc = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE accno='$email'");
	$swiftbank_loanc = $swiftbank_cresultlc->fetch_row();
	$swiftbank_lc = $swiftbank_loanc[0];
	///////////////////////////////////////////
	//system settings...
	$swiftbank_sysset=mysqli_query($swiftbank_con, "SELECT * FROM settings");
	if($swiftbank_sysset){
	$swiftbank_sysrow = $swiftbank_sysset->fetch_array();	
	$id = $swiftbank_sysrow['id'];
	$swiftbank_gform = htmlspecialchars($swiftbank_sysrow['gform'], ENT_QUOTES, 'UTF-8');
	$swiftbank_title = htmlspecialchars($swiftbank_sysrow['title'], ENT_QUOTES, 'UTF-8');
	$swiftbank_syslogo = htmlspecialchars($swiftbank_sysrow['file'], ENT_QUOTES, 'UTF-8');
	$swiftbank_footer = htmlspecialchars($swiftbank_sysrow['footer'], ENT_QUOTES, 'UTF-8');
	$swiftbank_syscurrency = htmlspecialchars($swiftbank_sysrow['currency'], ENT_QUOTES, 'UTF-8');
	$swiftbank_sysloanfee = $swiftbank_sysrow['loanfee'];
	$swiftbank_syssusername = htmlspecialchars($swiftbank_sysrow['susername'], ENT_QUOTES, 'UTF-8');
	$swiftbank_syssapi = htmlspecialchars($swiftbank_sysrow['sapi'], ENT_QUOTES, 'UTF-8');
	}
	$swiftbank_sysgates=mysqli_query($swiftbank_con, "SELECT * FROM gatesways WHERE gway='Card (PayStack)'");
	if($swiftbank_sysgates){
	$swiftbank_gatesrow = $swiftbank_sysgates->fetch_array();	
	$swiftbank_gatesid = $swiftbank_gatesrow['id'];
	$swiftbank_gatesname = $swiftbank_gatesrow['gway'];
	$swiftbank_gatesstatus = $swiftbank_gatesrow['status'];
	$swiftbank_gateskey = $swiftbank_gatesrow['pub_key'];
	$swiftbank_gatesemail = $swiftbank_gatesrow['reg_email'];
	}
	//total deposit...
	$accbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$email' AND savingspkgtype<='1'");
	$accbalrow = mysqli_fetch_assoc($accbalresult); 
	$accbalsum = $accbalrow['totalsum'];
	//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
	$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$email' AND savingspkgtype<='1' AND pending='Reversed'");
	$revrow = mysqli_fetch_assoc($revbalresult); 
	$reversedsum = $revrow['totalsum'];
	//so total deposit..
	$totdeposit = $accbalsum-$reversedsum;
	//fixed deposit...
	$fixedresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM fixedd WHERE accno='$email' ");
	$fixedrow = mysqli_fetch_assoc($fixedresult); 
	$fixedsum = $fixedrow['totalsum'];
	//total withdrawn...
	$withdrawnresult= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE email='$email' AND savingspkgtype<='1' AND statuse='Completed'");
	$withdrawnrow = mysqli_fetch_assoc($withdrawnresult); 
	$withdrawnsum = $withdrawnrow['totalsum'];
	//total fund transfered...
	$transferresult= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE sender='$sender'");
	$transferrow = mysqli_fetch_assoc($transferresult); 
	$transfersent = $transferrow['totalsum'];
	//getting other transaction fees...
	$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$email' AND savingspkgtype<='1'");
	$transactrow = mysqli_fetch_assoc($transactresult); 
	$transactsum = $transactrow['totalsum'];
	//outgone total...
	$swiftgone = $withdrawnsum+$transfersent+$transactsum;
	//account balance...
	$accountbalance = $accbalsum-$swiftgone;
	//getting minimum ledger balance...
	$swiftledger= mysqli_query($swiftbank_con,"SELECT SUM(minbal) AS totalsum FROM settings");
	$ledgerrow = mysqli_fetch_assoc($swiftledger); 
	$ledgersum = $ledgerrow['totalsum'];
	///////////// savings interest /////////////
	$currentDate = date('Y-m-d');
	$dt = $currentDate;
	$query = "SELECT * FROM transactions WHERE email='$email' AND savingspkgtype<='1' AND statuse='Completed' ORDER BY id DESC LIMIT 1";
	$result = mysqli_query($swiftbank_con,$query);
	while($row = mysqli_fetch_array($result)){
	$id = $row['id'];
	$posting_date = $row['posting_date'];
	$start = strtotime($posting_date);
	$end = strtotime($dt);
	//getting the number of days since the last transaction...
	$diff = ($end-$start)/60/60/24;
	}
	//yearly interest...
	$yearlyresult= mysqli_query($swiftbank_con,"SELECT SUM(savingsInterest) AS totalsum FROM settings");
	$yearlyrow = mysqli_fetch_assoc($yearlyresult); 
	$yearlyinte = $yearlyrow['totalsum'];
	//actual daily interest...
	$depinterest = $accountbalance*$yearlyinte/100; //this is exact daily interest
	$dailyinterest = $depinterest/365;
	//getting acrued iterest...
	$acruedresult= mysqli_query($swiftbank_con,"SELECT SUM(cum_int) AS totalsum FROM transactions WHERE email='$email' AND savingspkgtype<='1' AND statuse='Completed'");
	$acruedrow = mysqli_fetch_assoc($acruedresult); 
	$total_cum_int = $acruedrow['totalsum'];
	//getting withdrawn interest so far...
	$withmsg= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE email='$email' AND savingspkgtype<='1' AND statuse='Withdrawn'");
	$withrow = mysqli_fetch_assoc($withmsg); 
	$totalwith = $withrow['totalsum'];
	//interest today..
	$inttoday = $dailyinterest*$diff;
	//current savings interest: earned day by day on the running balance, minus interest withdrawn
	$swift_int = swift_primary_interest($email, $swiftbank_userrow['id'], (float)$yearlyinte);
	$savingsinterest = $swift_int['available'];
	$inttoday = $swift_int['since_last'];
	if(isset($_POST['swiftbank_subref'])){
		$id = $_POST['id'];
		$transref = $_POST['swiftbank_transref'];
		$swiftbank_confref = mysqli_query($swiftbank_con,"UPDATE transactions SET transref='$transref' WHERE id='$id'");
		if($swiftbank_confref){
			$swiftbank_alert = 'Thank you';
		}
	}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>User Panel</title>
  <script>var SWIFT_CURRENCY = <?php echo json_encode(html_entity_decode(isset($swiftbank_syscurrency) ? $swiftbank_syscurrency : '', ENT_QUOTES, 'UTF-8')); ?>;</script>
  <link href="uploads/<?php echo $swiftbank_syslogo; ?>" rel="icon">
  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Page level plugin CSS-->
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">
  
  <!-- Ajax modal script -->
        <script src='jquery-3.1.1.min.js' type='text/javascript'></script>
</head>

<body id="page-top">
<script src='js/submit_reset_loader.js' type='text/javascript'></script>
  <nav class="navbar navbar-expand navbar-dark bg-dark static-top">

    <a class="navbar-brand mr-1" href="dashboard"><?php echo $swiftbank_title; ?></a>

    <button class="btn btn-link btn-sm text-white order-1 order-sm-0" id="sidebarToggle" href="#">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Mobile -->
    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
    <?php if($swiftbank_userveriphone<='0'): ?>
	<a href="#" class="btn btn-danger btn-sm float-right" data-toggle="modal" data-target="#veriPhone" id="#modalLong"><i class="fas fa-mobile"></i> Verify phone number!</a>
	<?php else: ?>
	<?php endif; ?>
    </form>

    <!-- Navbar -->
    <ul class="navbar-nav ml-auto ml-md-0">
	<li class="nav-item dropdown no-arrow mx-1" hidden>
        <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span class="badge badge-danger"><strong>0</strong></span>
		  <i class="fas fa-bell fa-fw"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="messagesDropdown">
          <a class="dropdown-item" href="#"></a>
          <a class="dropdown-item" href="#"></a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#"></a>
        </div>
      </li>
      <li class="nav-item dropdown no-arrow mx-1" hidden>
        <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span class="badge badge-danger"><strong>2</strong></span>
		  <i class="fas fa-envelope fa-fw"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="messagesDropdown">
          <a class="dropdown-item" href="#"></a>
          <a class="dropdown-item" href="#"></a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#">S</a>
        </div>
      </li>
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user-circle fa-lg fa-fw"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
          <a class="dropdown-item" href="uprofile">Profile</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="logout" data-toggle="modal" data-target="#logoutModal"><i class='fas fa-power-off'></i> Logout</a>
        </div>
      </li>
    </ul>

  </nav>
  
  <div class="modal fade" id="veriPhone" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Verify Phone Number</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body"> 
				<?php if($swiftbank_val=='void'): ?> 
				<h6 class="text-center">Please update your contact phone first. Thank you!</h6>
				<?php else: ?>
				 <form action="uprofile.php" method="post">
					<input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$swiftbank_userrow['id'], ENT_QUOTES, 'UTF-8');?>" class="form-control">
					<input type="hidden" name="swiftbank_accno" value="<?php echo htmlspecialchars((string)$swiftbank_userrow['accno'], ENT_QUOTES, 'UTF-8');?>" class="form-control">
					<input type="hidden" name="swiftbank_veriphone" value="<?php echo $swiftbank_usermob ;?>" class="form-control">
					<h6 class="text-center">A verifiction code will be sent to '<?php echo $swiftbank_usermob;?>'. <br> <br>
					<button type="submit" name="swiftbank_confveriphone" class="btn btn-info">Continue</button>
					</h6>
				</form>
				<?php endif; ?>
				</div>
              </div>
            </div>
          </div>
  
  <div id="wrapper">