<?php
include ('header.php');
include ('sidebar.php');
$swift_alert = false;
$swiftbank_transcode = mt_rand();
if (isset($_POST['swiftbank_signupu'])) {
		$id = $_POST['id'];
		$pkg = $_POST['swiftbank_pkgn'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_user = "$fn ' '$ln";
		$accno=$_SESSION['login'];
		$user_no = $swiftbank_userrow['id'];
		$a=date('Y-m-d');
		$swiftbank_pkgsign = mysqli_query($swiftbank_con,"INSERT INTO sacco(pkg,swift_user,accno,user_no,posting_date) values('$pkg','$swift_user','$accno','$user_no','$a')");
		if($swiftbank_pkgsign){
			echo '<script>window.location="mySavings";</script>';
		}
}	
?>
    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
		  <a href="dashboard" class="btn btn-danger btn-sm float-right"><i class="fas fa-home"></i> Home</a>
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
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center">MY SAVINGS PACKAGES</div>
      <div class="card-body">
		<!--- savings begin --->
			<table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Savings Package</th>
                        <th><span class='float-right'>Deposit</span></th>
						<th><span class='float-right'>Withdrawal</span></th>
                        <th><span class='float-right'>Balance</span></th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
					$sawiftbank_useraccount = $_SESSION['login'];
					$sawiftbank_userno = $swiftbank_userrow['id'];
					$sawiftbank_query = "SELECT * FROM sacco WHERE accno='$sawiftbank_useraccount' AND user_no='$sawiftbank_userno' ORDER BY id DESC";
					$sawiftbank_result = mysqli_query($swiftbank_con,$sawiftbank_query);
					while($sawiftbank_row = mysqli_fetch_array($sawiftbank_result)){
						$sawiftbank_id = htmlspecialchars($sawiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_pkg = htmlspecialchars($sawiftbank_row['pkg'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_swift_user = htmlspecialchars($sawiftbank_row['swift_user'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_swift_accno = htmlspecialchars($sawiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
						$sawiftbank_user_idno = htmlspecialchars($sawiftbank_row['user_no'], ENT_QUOTES, 'UTF-8');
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
						if($totdeposit<='0'){
							$totdeposit = '0.00';
						}
						if($sawiftbank_withsums<='0'){
							$sawiftbank_withsums = '0.00';
						}
						  echo "<tr>";
							echo "<td class='bg-gradient-light'>".$sawiftbank_pkg."</td>";
							echo "<td><span class='float-right'>".$sawiftbank_syscurrency."".number_format($totdeposit, 2, '.', ',')."</span></td>";
							echo "<td><span class='float-right'>".number_format($sawiftbank_withsums, 2, '.', ',')."</span></td>";
							echo "<td><span class='text-danger float-right'>".number_format($sawiftbanks_accbalance, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						 }
					?>
                    </tbody>
                  </table>
		</div>
	</div>
	<br>
	<button class="btn bg-danger text-white"><i class="fa fa-pen"></i> Signup New Package</button>
	<div class="card mx-auto">
	<div class="card-header bg-dark text-white text-center">SAVINGS PACKAGES</div>
      <div class="card-body">
		<!--- Packages begin --->
		<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr>
                        <th>Package Name</th>
                        <th>Description/Benefits</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
				  <?php 
					$swiftbank_lpdsquery = "SELECT * FROM savingspro";
					$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
					while($swiftbank_prorow = mysqli_fetch_array($swiftbank_lpdsresults)){
						$swiftbank_proid = htmlspecialchars($swiftbank_prorow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_propackagen = htmlspecialchars($swiftbank_prorow['packagen'], ENT_QUOTES, 'UTF-8');
						$swiftbank_propdescription = htmlspecialchars($swiftbank_prorow['pdescription'], ENT_QUOTES, 'UTF-8');
						$swiftbank_propinterest = htmlspecialchars($swiftbank_prorow['pinterest'], ENT_QUOTES, 'UTF-8');
						
						 echo "<tr>";
							echo "<td>".$swiftbank_propackagen."</td>";
							echo "<td><p id='dic'>".$swiftbank_propdescription."</p></td>";
							echo "<td>
								<form action='' method='post' class='text-center'>
								<input class='form-control' type='text' name='swiftbank_pkgn' value='".$swiftbank_propackagen."' hidden>
								  <a href='#' class='btn btn-info btn-space btn-block float-right ml-2' data-toggle='modal' data-target='#spkg".$swiftbank_proid."' id='#modalLong'>Activate</a>
								<!-- confirmaton -->
							  <div class='modal fade' id='spkg".$swiftbank_proid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-info text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Confirm Signup</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<p>Sure to activate account for <span class='text-info'>".$swiftbank_propackagen."</span>?</p>
									<button class='btn btn-info btn-space float-right ml-2' name='swiftbank_signupu' type='submit'><i class='fas fa-check'></i> Activate</button>
									</div>
								  </div>
								</div>
							  </div>
							  </form>
							</td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
			</div>
		</div>
	</div>
</div>
<br>
    <!-- /.container-fluid -->
<!--- collapsible js --->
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
<?php include('footer.php'); ?>