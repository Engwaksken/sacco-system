<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/

include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_twelvem ??= null;
$swiftbank_sixm ??= null;
$swiftbank_threem ??= null;
date_default_timezone_set('Africa/Lagos');
if($_SESSION['swiftbank_genrep']!='Yes'){
	echo '<script>window.location="dashboard";</script>';
}
include ('onfcod.php');
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Income Statement</h1>
            <ol class="breadcrumb">
			<div class="btn-group mb-1">
                    <button class="btn bg-gradient-danger text-white dropdown-toggle" type="button" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-history"></i> Browse Archive
                    </button>
                    <div class="dropdown-menu bg-gradient-danger">
					<form action="" method="post">
					<button type="submit" class="dropdown-item btn btn-block bg-gradient-danger text-white text-center" name="fdn">This month</button>
					  <a href="#" class="btn btn-block bg-gradient-danger text-white text-center" data-toggle="modal" data-target="#browseArchive" id="#modalLong">Browse months</a>
                      
					  <button type="submit" class="dropdown-item btn btn-block bg-gradient-danger text-white text-center" name="swiftbank_lthreem">Last 3 months</button>
					  <button type="submit" class="dropdown-item text-center" name="swiftbank_lsixm">Last 6 months</button>
					  <button type="submit" class="dropdown-item text-center" name="swiftbank_ltwelvem">Last 12 months</button>
					  </form>
                    </div>
            </div>
            </ol>

          </div>
          <!-- Row -->
            <div class="row">
            <!-- Income statement -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
				  <div class="card-body border-top">
				  <?php if($swiftbank_twelvem == false): ?>
				  <?php if($swiftbank_sixm == false): ?>
				  <?php if($swiftbank_threem == false): ?>
				  <?php if($swiftbank_thisday == false): ?>
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">THIS MONTH</h6>
                </div>
				<br>
					<!-- Area Chart -->
					<div class="col-xl-12 col-lg-7">
					  <div class="card mb-4">
						<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
						  <h6 class="m-0 font-weight-regular">Income Flow</h6>
						</div>
						<div class="card-body">
						  <div class="chart-area">
							<canvas id="myAreaChartflow"></canvas>
						  </div>
						</div>
					  </div>
					</div>
				<!--- revenue stream --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>REVENUE STREAM</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th class="text-dark">Net Revenue</th>
                        <th><span class="float-right text-dark"><?php echo number_format((float)$swiftbank_netrevenue); ?></span></th>
                       <!--  <th><span class="float-right text-dark"><?php echo number_format((float)$swiftbank_netrevenue, 2, '.', ','); ?></span></th>-->
                      </tr>
					  <tr>
                        <th class="text-danger">Cost of Products</th>
                        <!--<th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan, 2, '.', ','); ?></span></th>-->
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-success">Gross Profit</th>
                      <!--  <th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan, 2, '.', ','); ?></span></th>-->
                          <th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan); ?></span></th>
                      </tr>
                    </tfoot>
					
                    <tbody>
						<tr>
						<td>Loan Products</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan, 2, '.', ','); ?></span></td> -->
							<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan); ?></span></td>
						 </tr>
						 <tr>
						<td>Repayments</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal, 2, '.', ','); ?></span></td>-->
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal); ?></span></td>
						 </tr>
						 <tr>
						<td>Transaction Fees</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal); ?></span></td>
						 </tr>
					 </tbody>
                  </table>
				  <!--- end revenue stream --->
				  <br>
				  <!--- expenses --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>EXPENSES</th>
                        <th>Description</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      <tr>
                        <th>Total Expenses</th>
                        <th></th>
                       <!-- <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp, 2, '.', ','); ?></span></th>-->
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  /// the rules begin...
					$swiftbank_currentDate = date('Y-m-d');
					$swiftbank_dt = $swiftbank_currentDate;
					$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
					$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
					//fetching report...
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >'$swiftbank_fdate' AND category!='Income Tax'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expcategory."</td>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt)."</span></td>";
						//	echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
				  <!--- end expenses --->
				  <br>
				  <!--- earnings before interest & taxes --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th></th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-success">Earnings Before Interest & Taxes</td>
					<!--	<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp); ?></span></td>
					
						</tr>
					 </tbody>
                  </table>
				  <!--- end earnings before interests and taxes --->
				  <br>
				  <!--- deposit interest --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>INTERESTS & TAXES</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-danger">Deposit Interest</td>
					<!--	<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal); ?></span></td>
						</tr>
						<tr>
						<td class="text-success">Taxable Income</td>
					<!--	<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome); ?></span></td>
						</tr>
						<tr>
						<td class="text-danger">Income Taxes (<?php echo $swiftbank_inctaxtotal; ?>%)</td>
					<!--	<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <br>
				  <table class="table align-items-center table-flush table-bordered">
					<tfoot class="card-header bg-gradient-success text-white card-block align-items-center justify-content-between">
                      <tr>
                        <th>NET PROFIT/LOSS</th>
                        <th>-</th>
                        <th>-</th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit); ?></span></th>
                       <!--  <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit, 2, '.', ','); ?></span></th>-->
                      </tr>
                    </tfoot>
					</table>
				  <!--- statistics --->
				<br>
				<br>
				<div class="col-sm-12">
				<h5 class="mb-3">Miscellenous</h5>
				<div class="card">
					<div class="card-body">
						<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Loan Products</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Branch</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Ledger</a>
							</li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">PRODUCT STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>PRODUCT</th>
									<th><span class="float-right">FREQUENCY</span></th>
									<th><span class="float-right">DISBURSED</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									$swiftbank_currentDate = date('Y-m-d');
									$swiftbank_dt = $swiftbank_currentDate;
									$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
									$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
									//fetching report...
									$swiftbank_lpdsquery = "SELECT * FROM loanpds";
									$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
									while($swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdsresults)){
										$swiftbank_lpdsid = $swiftbank_lpdsrow['id'];
										$swiftbank_lpdsname = $swiftbank_lpdsrow['swiftbank_lpdsname'];
										//product count...
										$swiftbank_lpcountresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_lpcountusers = $swiftbank_lpcountresult->fetch_row();
										//disbursed...
										$swiftbank_principaldisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_principaldisbrow = mysqli_fetch_assoc($swiftbank_principaldisb); 
										$swiftbank_principalloandisb = $swiftbank_principaldisbrow['totalsum'];
										if($swiftbank_principalloandisb <= '0'){
											$swiftbank_principalloandisb = '0';
										}
										//payments...
										$swiftbank_principalpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE loantype='$swiftbank_lpdsname' AND posting_date >= '$swiftbank_fdate' AND status='Verified!'");
										$swiftbank_principalpaidrow = mysqli_fetch_assoc($swiftbank_principalpaid); 
										$swiftbank_principalloanpaid = $swiftbank_principalpaidrow['totalsum'];
										if($swiftbank_principalloanpaid <= '0'){
											$swiftbank_principalloanpaid = '0';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_lpdsname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_lpcountusers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
								<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">BRANCH STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>BRANCH</th>
									<th><span class="float-right">CUSTOMERS</span></th>
									<th><span class="float-right">LOAN</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									$swiftbank_currentDate = date('Y-m-d');
									$swiftbank_dt = $swiftbank_currentDate;
									$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
									$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
									//fetching report...
									$swiftbank_bquery = "SELECT * FROM brancches";
									$swiftbank_combranch = mysqli_query($swiftbank_con,$swiftbank_bquery);
									while($swiftbank_brow = mysqli_fetch_array($swiftbank_combranch)){
										$swiftbank_branchid = $swiftbank_brow['id'];
										$swiftbank_branchname = $swiftbank_brow['branchname'];
										$swiftbank_branchcode = $swiftbank_brow['branchcode'];
										//user count...
										$swiftbank_userbra = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE posting_date >= '$swiftbank_fdate' AND branch='$swiftbank_branchname'");
										$swiftbank_brausers = $swiftbank_userbra->fetch_row();
										//disbursed...
										$swiftbank_branchdisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE branch='$swiftbank_branchname' AND startdate >= '$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_branchdisbrow = mysqli_fetch_assoc($swiftbank_branchdisb); 
										$swiftbank_branchloandisb = $swiftbank_branchdisbrow['totalsum'];
										if($swiftbank_branchloandisb <= '0'){
											$swiftbank_branchloandisb = '-';
										}
										//payments...
										$swiftbank_branchpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE lbranch='$swiftbank_branchname' AND posting_date >= '$swiftbank_fdate' AND status='Verified!'");
										$swiftbank_branchpaidrow = mysqli_fetch_assoc($swiftbank_branchpaid); 
										$swiftbank_branchloanpaid = $swiftbank_branchpaidrow['totalsum'];
										if($swiftbank_branchloanpaid <= '0'){
											$swiftbank_branchloanpaid = '-';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_branchname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_brausers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
								<table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>CUSTOMER SAVINGS</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
						<tbody>
						<tr>
						<td class="text-danger">Deposits/Interests</td>
						<!--<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums, 2, '.', ','); ?></span></td>-->
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums); ?></span></td>
						
						</tr>
						<tr>
						<td class="text-success">Withdrawals/Transfers</td>
						<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal); ?></span></td>
						<!--	<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal, 2, '.', ','); ?></span></td>-->
					
						</tr>
						<tr>
						<td class="text-danger">Ledger Balance</td>
					<!--	<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance, 2, '.', ','); ?></span></td> -->
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance); ?></span></td>
						</tr>
						</tbody>
						</table>
							</div>
						</div>
					</div>
				</div>
			</div>
					<?php else: ?>
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">FOR THE PERIOD OF <?php echo $swift_from; ?> TO <?php echo $swift_to; ?></h6>
                </div>
				<!--- revenue stream --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>REVENUE STREAM</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th class="text-success">Net Revenue</th>
                       <!-- <th><span class="float-right text-success"><?php echo number_format((float)$swiftbank_netrevenue, 2, '.', ','); ?></span></th>-->
                          <th><span class="float-right text-success"><?php echo number_format((float)$swiftbank_netrevenue); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-danger">Less Cost of Products</th>
                           <!--<th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan, 2, '.', ','); ?></span></th>-->
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan, 2, '.', ','); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-success">Gross Profit</th>
                        <!--<th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan, 2, '.', ','); ?></span></th>-->
                          <th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan); ?></span></th>
                      </tr>
                    </tfoot>
					
                    <tbody>
						<tr>
						<td>Loan Products</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan); ?></span></td>
						 </tr>
						 <tr>
						<td>Repayments</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal); ?></span></td>
						 </tr>
						 <tr>
						<td>Transaction Fees</td>
					<!--	<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal); ?></span></td>
						 </tr>
					 </tbody>
                  </table>
				  <!--- end revenue stream --->
				  <br>
				  <!--- expenses --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>EXPENSES</th>
                        <th>Description</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      <tr>
                        <th>Less Total Expenses</th>
                        <th></th>
                        <!--<th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp, 2, '.', ','); ?></span></th>-->
                          <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					//fetching report...
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category!='Income Tax'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expcategory."</td>";
							echo "<td>".$swiftbank_expdescription."</td>";
						//	echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
								echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt)."</span></td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
				  <!--- end expenses --->
				  <br>
				  <!--- earnings before interest & taxes --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th></th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-success">Earnings Before Interest & Taxes</td>
							<!--<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp, 2, '.', ','); ?></span></td>-->
					
						<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <!--- end earnings before interests and taxes --->
				  <br>
				  <!--- deposit interest --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>INTERESTS & TAXES</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-danger">Less Deposit Interest</td>
						<!--<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal); ?></span></td>
					
						</tr>
						<tr>
						<td class="text-success">Taxable Income</td>
						<!--<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome, 2, '.', ','); ?></span></td>-->
						<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome); ?></span></td>
						
						</tr>
						<tr>
						<td class="text-danger">Less Income Taxes (<?php echo $swiftbank_inctaxtotal; ?>%)</td>
						<!--<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax, 2, '.', ','); ?></span></td>-->
							<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <br>
				  <table class="table align-items-center table-flush table-bordered">
					<tfoot class="card-header bg-gradient-success text-white card-block align-items-center justify-content-between">
                      <tr>
                        <th>NET PROFIT/LOSS</th>
                        <th>-</th>
                        <th>-</th>
                      <!--  <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit, 2, '.', ','); ?></span></th>-->
                          <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit); ?></span></th>
                      </tr>
                    </tfoot>
					</table>
					<br>
				<br>
				<div class="col-sm-12">
				<h5 class="mb-3">Miscellenous</h5>
				<div class="card">
					<div class="card-body">
						<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Loan Products</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Branch</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Ledger</a>
							</li>
						</ul>
						<!-- monthly stats -->
						<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">PRODUCT STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>PRODUCT</th>
									<th><span class="float-right">FREQUENCY</span></th>
									<th><span class="float-right">DISBURSED</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
									//fetching report...
									$swiftbank_lpdsquery = "SELECT * FROM loanpds";
									$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
									while($swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdsresults)){
										$swiftbank_lpdsid = $swiftbank_lpdsrow['id'];
										$swiftbank_lpdsname = $swiftbank_lpdsrow['swiftbank_lpdsname'];
										//product count...
										$swiftbank_lpcountresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_lpcountusers = $swiftbank_lpcountresult->fetch_row();
										//disbursed...
										$swiftbank_principaldisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_principaldisbrow = mysqli_fetch_assoc($swiftbank_principaldisb); 
										$swiftbank_principalloandisb = $swiftbank_principaldisbrow['totalsum'];
										if($swiftbank_principalloandisb <= '0'){
											$swiftbank_principalloandisb = '0';
										}
										//payments...
										$swiftbank_principalpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE loantype='$swiftbank_lpdsname' AND posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND status='Verified!'");
										$swiftbank_principalpaidrow = mysqli_fetch_assoc($swiftbank_principalpaid); 
										$swiftbank_principalloanpaid = $swiftbank_principalpaidrow['totalsum'];
										if($swiftbank_principalloanpaid <= '0'){
											$swiftbank_principalloanpaid = '0';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_lpdsname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_lpcountusers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
								<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">BRANCH STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>BRANCH</th>
									<th><span class="float-right">CUSTOMERS</span></th>
									<th><span class="float-right">LOAN</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									//fetching report...
									$swiftbank_bquery = "SELECT * FROM brancches";
									$swiftbank_combranch = mysqli_query($swiftbank_con,$swiftbank_bquery);
									while($swiftbank_brow = mysqli_fetch_array($swiftbank_combranch)){
										$swiftbank_branchid = $swiftbank_brow['id'];
										$swiftbank_branchname = $swiftbank_brow['branchname'];
										$swiftbank_branchcode = $swiftbank_brow['branchcode'];
										//user count...
										$swiftbank_userbra = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND branch='$swiftbank_branchname'");
										$swiftbank_brausers = $swiftbank_userbra->fetch_row();
										//disbursed...
										$swiftbank_branchdisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE branch='$swiftbank_branchname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_branchdisbrow = mysqli_fetch_assoc($swiftbank_branchdisb); 
										$swiftbank_branchloandisb = $swiftbank_branchdisbrow['totalsum'];
										if($swiftbank_branchloandisb <= '0'){
											$swiftbank_branchloandisb = '-';
										}
										//payments...
										$swiftbank_branchpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE lbranch='$swiftbank_branchname' AND posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND status='Verified!'");
										$swiftbank_branchpaidrow = mysqli_fetch_assoc($swiftbank_branchpaid); 
										$swiftbank_branchloanpaid = $swiftbank_branchpaidrow['totalsum'];
										if($swiftbank_branchloanpaid <= '0'){
											$swiftbank_branchloanpaid = '-';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_branchname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_brausers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
								<table class="table align-items-center table-flush table-bordered">
							<thead class="thead-light">
							  <tr>
								<th>CUSTOMER SAVINGS</th>
								<th><span class="float-right">Amount</span></th>
							  </tr>
							</thead>
							<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
							  
							</tfoot>
								<tbody>
								<tr>
								<td class="text-danger">Deposits/Interests</td>
							<!--	<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums1, 2, '.', ','); ?></span></td>-->
								<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums1); ?></span></td>
								</tr>
								<tr>
								<td class="text-success">Withdrawals/Transfers</td>
							<!--	<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal1, 2, '.', ','); ?></span></td>-->
									<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal1); ?></span></td>
							
								</tr>
								<tr>
								<td class="text-danger">Ledger Balance</td>
							
							<!--	<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance1, 2, '.', ','); ?></span></td>-->
								<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance1); ?></span></td>
								</tr>
								</tbody>
								</table>
								</div>
								</div>
							</div>
						</div>
					</div>
				  <?php endif; ?>
				  <?php else: ?>
				  <!---- three months int begins---->
				  <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">LAST THREE (3) MONTHS</h6>
                </div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
					<!--	<td class='text-left bg-dark text-white'>Loan</td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3, 2, '.', ','); ?></td>-->
	                    
	                     <td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
	                    
					</tr>
					<tr class='text-right'>
					<!--	<td class='text-left bg-dark text-white'>Repayment</td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3, 2, '.', ','); ?></td> -->
	                    
	                     <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left bg-dark text-white'>T/Fees</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandtcharge1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3, 2, '.', ','); ?></td>-->
	                    
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left bg-dark text-white'>Net Revenue</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_net1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_net1, 2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2, 2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3, 2); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Products Cost</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_procost1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Profit</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_gross1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Expenses</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_grandexp1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Earnings</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_earningsbit1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Deposit Interests</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_granddepint1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Taxable Income</td>
	                    <!-- <td><?php echo number_format((float)$swiftbank_taxable1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3, 2, '.', ','); ?></td> -->
						
						 <td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Income Tax</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandincomet1, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1, 2, '.', ','); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3, 2, '.', ','); ?>)</td>-->
						
						<td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
			
					</tr>
					<tr class="bg-dark text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_annualprolos1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
					</tr>
					</tbody>
					</table>
					<?php endif; ?>
					<?php else: ?>
					<!---- last sm begins --->
					<div class="card-header bg-secondary card-block align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-light">LAST SIX (6) MONTHS</h6>
					</div>
					<br>
					<!-- Area Chart -->
					<div class="col-xl-12 col-lg-7">
					  <div class="card mb-4">
						<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
						  <h6 class="m-0 font-weight-regular"><?php echo $swiftbank_coreMonth6; ?> to <?php echo $swiftbank_coreMonth1; ?></h6>
						</div>
						<div class="card-body">
						  <div class="chart-area">
							<canvas id="myAreaChart"></canvas>
						  </div>
						</div>
					  </div>
					</div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
						<td class='text-left bg-dark text-white'>Loan</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandloan1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6, 2, '.', ','); ?></td> -->
						
						 <td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6); ?></td>
					</tr>
					<tr class='text-right '>
						<td class='text-left bg-dark text-white'>Repayment</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandlpay1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6, 2, '.', ','); ?></td> -->
						
						  <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left bg-dark text-white'>T/Fees</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandtcharge1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6, 2, '.', ','); ?></td> -->
						
						<td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left bg-dark text-white'>Net Revenue</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_net1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6, 2, '.', ','); ?></td>-->
						
						  <td><?php echo number_format((float)$swiftbank_net1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Products Cost</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_procost1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6,); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Profit</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_gross1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Expenses</td>
	                    <!--<td><?php echo number_format((float)$swiftbank_grandexp1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Earnings</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_earningsbit1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Deposit Interests</td>
	                    <!-- <td><?php echo number_format((float)$swiftbank_granddepint1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6, 2, '.', ','); ?></td>-->
						
						  <td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Taxable Income</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_taxable1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Income Tax</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_grandincomet1, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1, 2, '.', ','); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6, 2, '.', ','); ?>)</td>-->
						
						
						
						 <td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6); ?>)</td>
					</tr>
					<tr class="bg-dark text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_annualprolos1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6); ?></td>
					</tr>
					</tbody>
					</table>
					<?php endif; ?>
					<?php else: ?>
					<!---- last tm begins ---->
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">LAST ONE (1) YEAR</h6>
                </div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
						<th><?php echo $swiftbank_coreMonth7; ?></th>
                        <th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth10; ?></th>
                        <th><?php echo $swiftbank_coreMonth11; ?></th>
						<th><?php echo $swiftbank_coreMonth12; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
						<th><?php echo $swiftbank_coreMonth7; ?></th>
                        <th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth10; ?></th>
                        <th><?php echo $swiftbank_coreMonth11; ?></th>
						<th><?php echo $swiftbank_coreMonth12; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
						<td class='text-left bg-dark text-white'>Loan</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandloan1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan8, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan10, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan12, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan12); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left bg-dark text-white'>Repayment</td>
	                 <!--   <td><?php echo number_format((float)$swiftbank_grandlpay1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay8, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay10, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay12, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay12); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left bg-dark text-white'>T/Fees</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_grandtcharge1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge8, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge10, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge12, 2, '.', ','); ?></td>-->
						
						
						<td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge12); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left bg-dark text-white'>Net Revenue</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_net1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_net12, 2, '.', ','); ?></td>-->
						
						 <td><?php echo number_format((float)$swiftbank_net1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6); ?></td>
						<td><?php echo number_format((float)$swiftbank_net7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net8); ?></td>
						<td><?php echo number_format((float)$swiftbank_net9); ?></td>
						<td><?php echo number_format((float)$swiftbank_net10); ?></td>
						<td><?php echo number_format((float)$swiftbank_net11); ?></td>
						<td><?php echo number_format((float)$swiftbank_net12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Products Cost</td>
	                <!--    <td><?php echo number_format((float)$swiftbank_procost1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost12, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost8); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost9); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost10); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost11); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Profit</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_gross1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross12, 2, '.', ','); ?></td>-->
						
						
						<td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross8); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross9); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross10); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross11); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Expenses</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandexp1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp12, 2, '.', ','); ?></td>-->
						
						<td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp8); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp10); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Gross Earnings</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_earningsbit1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit12, 2, '.', ','); ?></td>-->
						
						
						<td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit8); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit9); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit10,); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit11); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Deposit Interests</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_granddepint1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint12, 2, '.', ','); ?></td>-->
						
						
						 <td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint8); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint9); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint10); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint11); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left bg-dark text-white'>Taxable Income</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_taxable1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable12, 2, '.', ','); ?></td>-->
						
						
						<td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable8); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable9); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable10); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable11); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left bg-dark text-white'>Income Tax</td>
	                   <!-- <td><?php echo number_format((float)$swiftbank_grandincomet1, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1, 2, '.', ','); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet7, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax7, 2, '.', ','); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet8, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax8, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet9, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax9, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet10, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax10, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet11, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax11, 2, '.', ','); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet12, 2, '.', ','); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax12, 2, '.', ','); ?>)</td>-->
						
						 <td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet7); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax7); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet8); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax8); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet9); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax9); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet10); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax10); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet11); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax11); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet12); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax12); ?>)</td>
					</tr>
					<tr class="bg-dark text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                  <!--  <td><?php echo number_format((float)$swiftbank_annualprolos1, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos7, 2, '.', ','); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos8, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos9, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos10, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos11, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos12, 2, '.', ','); ?></td>-->
						
						
				    	<td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos8); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos9); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos10); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos11); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos12); ?></td>
					</tr>
					</tbody>
					</table>
					<?php endif; ?>
				  </div>
                </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->
		  
		  

        </div>
		
		<!---- archive form ---->
          <div class="modal fade" id="browseArchive" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">BROWSE BY DATE</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
                <div class="input-group mb-3">
                <div class="input-group-prepend"><span class="input-group-text">  </span></div>
				<input type="text" class="form-control" name="swiftbank_from" placeholder="From" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" required>
				<input type="text" class="form-control" name="swiftbank_to" placeholder="To" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_searcharchive" type="submit"><i class="fas fa-check-circle"></i> Generate</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end archive form ---->
        <!---Container Fluid ends-->
      </div>
<script src="vendor/chart.js/Chart.min.js"></script>
<?php include('inflow.php'); ?>
<?php include('aybc.php'); ?>
<?php include('footer.php'); ?>