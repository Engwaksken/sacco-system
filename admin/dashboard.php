<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/

include ('header.php');
date_default_timezone_set('Africa/Nairobi');
include ('onfcod.php');
//customers var..
	$swiftbank_incrementor = 'text-danger';
	$swiftbank_arrow = 'fa-arrow-down';
//savers var..
	$swiftbank_sincrementor = 'text-danger';
	$swiftbank_sarrow = 'fa-arrow-down';
//borrower var...
	$swiftbank_bincrementor = 'text-danger';
	$swiftbank_barrow = 'fa-arrow-down';
//loan var...
	$swiftbank_lincrementor = 'text-danger';
	$swiftbank_larrow = 'fa-arrow-down';
	//customers...
	$swiftbank_uauth = $_SESSION['swiftbank_staffid'];
	$usfname = $_SESSION['swiftbank_fname'];
	$uslname = $_SESSION['swiftbank_lname'];
	$swiftbank_uaccuser = "$usfname ' '$uslname";
	$swiftbank_uaccuser2 = swift_esc(trim("$usfname $uslname"));
	if($swiftbank_uauth == '1'){
	$swiftbank_cresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE id>'0'");
	}else{
	$swiftbank_cresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE id>'0' AND accofficer IN('".swift_esc($swiftbank_uaccuser)."','$swiftbank_uaccuser2')");
	}
	$swiftbank_users = $swiftbank_cresult->fetch_row();
	$swiftbank_cusers = $swiftbank_users[0];
	//savers...
	if($swiftbank_uauth == '1'){
	$swiftbank_sresult = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(user)) AS user FROM `transactions` WHERE depositeAmount>'0'");
	}else{
	$swiftbank_sresult = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(user)) AS user FROM `transactions` WHERE depositeAmount>'0' AND accofficer='$swiftbank_uaccuser'");
	}
	$srow = $swiftbank_sresult->fetch_row();
	$swiftbank_srow = $srow[0];
	//borrowers...
	if($swiftbank_uauth == '1'){
	$swiftbank_bresult = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(borrower)) AS borrower FROM `borrowers` WHERE status='Approved!'");
	}else{
	$swiftbank_bresult = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(borrower)) AS borrower FROM `borrowers` WHERE status='Approved!' AND accofficer='$swiftbank_uaccuser'");  
	}
	$brow = $swiftbank_bresult->fetch_row();
	$swiftbank_brow = $brow[0];
	//loans...
	if($swiftbank_uauth == '1'){
	$swiftbank_lresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS borrower FROM `borrowers` WHERE status='Approved!'");
	}else{
	$swiftbank_lresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS borrower FROM `borrowers` WHERE status='Approved!' AND accofficer='$swiftbank_uaccuser'");  
	}
	$lborrowers = $swiftbank_lresult->fetch_row();
	$swiftbank_lborrowers = $lborrowers[0];
	/////////////////////////////////////////
	//statistics monthly...
	$swiftbank_average = '3';//monthly customer target...
	if($swiftbank_cusers <= 0){
	$swiftbank_cusers = 1;}
	$swiftbank_targetpecent = $swiftbank_average*100/$swiftbank_cusers;
	//savers...
	$swiftbank_saversaverage = '3';
	if($swiftbank_srow <= 0){
	$swiftbank_srow = 1;}
	$swiftbank_percentsavers = $swiftbank_saversaverage*100/$swiftbank_srow;
	//borrowers...
	$swiftbank_borroweraverage = '2';
	if($swiftbank_brow <= 0){
	$swiftbank_brow = 1;}
	$swiftbank_percentborrower = $swiftbank_borroweraverage*100/$swiftbank_brow;
	//loans...
	$swiftbank_loanaverage = '3';
	if($swiftbank_lborrowers <= 0){
	$swiftbank_lborrowers = 1;}
	$swiftbank_percentloan = $swiftbank_loanaverage*100/$swiftbank_lborrowers;
	//customers percent query actual converted...
	$swiftbank_statisresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE id>'0' AND posting_date >= '$swiftbank_fdate' AND posting_date <= '$swiftbank_ldate'");
	$swiftbank_statisusers = $swiftbank_statisresult->fetch_row();
	$swiftbank_statiscusers = $swiftbank_statisusers[0];
	$swiftbank_pcentnew = $swiftbank_statiscusers*100/$swiftbank_cusers;//actual new customers %age...
	
	$swiftbank_increase = $swiftbank_targetpecent-$swiftbank_pcentnew; //%age increase or decrease based on average target...
	if($swiftbank_increase < '0'){
		$swiftbank_increase = $swiftbank_pcentnew-$swiftbank_targetpecent;//negative return means increase and therefored converted to positive integer for viewer understanding...
		$swiftbank_incrementor = 'text-success';
		$swiftbank_arrow = 'fa-arrow-up';
	}
	if($swiftbank_increase == '0'){
		$swiftbank_incrementor = 'text-warning';
		$swiftbank_arrow = 'fa-arrow-right';
	}
	//savers percent query actual converted...
	$swiftbank_saverpercent = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(user)) AS user FROM `transactions` WHERE depositeAmount>'0' AND posting_date >= '$swiftbank_fdate' AND posting_date <= '$swiftbank_ldate'");
	$swiftbank_saverstatis = $swiftbank_saverpercent->fetch_row();
	$swiftbank_saverrealpercent = $swiftbank_saverstatis[0];
	$swiftbank_savernew = $swiftbank_saverrealpercent*100/$swiftbank_srow;//actual new savers %age...
	
	$swiftbank_saversincrease = $swiftbank_percentsavers-$swiftbank_savernew; //%age increase or decrease based on average target...
	if($swiftbank_saversincrease < '0'){
		$swiftbank_saversincrease = $swiftbank_savernew-$swiftbank_percentsavers;//negative return means increase and therefored converted to positive integer for viewer understanding...
		$swiftbank_sincrementor = 'text-success';
		$swiftbank_sarrow = 'fa-arrow-up';
	}
	if($swiftbank_saversincrease == '0'){
		$swiftbank_sincrementor = 'text-warning';
		$swiftbank_sarrow = 'fa-arrow-right';
	}
	//borrowers percent query actual converted...
	$swiftbank_bpercent = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(borrower)) AS borrower FROM `borrowers` WHERE status='Approved!' AND startdate >= '$swiftbank_fdate' AND startdate <= '$swiftbank_ldate'");
	$swiftbank_bstatis = $swiftbank_bpercent->fetch_row();
	$swiftbank_borrowerrealpercent = $swiftbank_bstatis[0];
	$swiftbank_borrowernew = $swiftbank_borrowerrealpercent*100/$swiftbank_brow;//actual new borrowers %age...
	
	$swiftbank_borrowerincrease = $swiftbank_percentborrower-$swiftbank_borrowernew; //%age increase or decrease based on average target...
	if($swiftbank_borrowerincrease < '0'){
		$swiftbank_borrowerincrease = $swiftbank_borrowernew-$swiftbank_percentborrower;//negative return means increase and therefored converted to positive integer for viewer understanding...
		$swiftbank_sincrementor = 'text-success';
		$swiftbank_sarrow = 'fa-arrow-up';
	}
	if($swiftbank_borrowerincrease == '0'){
		$swiftbank_bincrementor = 'text-warning';
		$swiftbank_barrow = 'fa-arrow-right';
	}
		//loans percent query actual converted...
	$swiftbank_loanpercent = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS borrower FROM `borrowers` WHERE status='Approved!' AND startdate >= '$swiftbank_fdate' AND startdate <= '$swiftbank_ldate'");
	$swiftbank_lstatis = $swiftbank_loanpercent->fetch_row();
	$swiftbank_loanrealpercent = $swiftbank_lstatis[0];
	$swiftbank_loannew = $swiftbank_loanrealpercent*100/$swiftbank_lborrowers;//actual new loan %age...
	
	$swiftbank_loanincrease = $swiftbank_percentloan-$swiftbank_loannew; //%age increase or decrease based on average target...
	if($swiftbank_loanincrease < '0'){
		$swiftbank_loanincrease = $swiftbank_loannew-$swiftbank_percentloan;//negative return means increase and therefored converted to positive integer for viewer understanding...
		$swiftbank_lincrementor = 'text-success';
		$swiftbank_larrow = 'fa-arrow-up';
	}
	if($swiftbank_loanincrease == '0'){
		$swiftbank_lincrementor = 'text-warning';
		$swiftbank_larrow = 'fa-arrow-right';
	}
	//////// today's figures (refreshed live by footer.php) ////////
	$swiftbank_today = date('Y-m-d');
	$swiftbank_fdtag = SWIFT_FD_PKG;
	$swift_one = function($sql) use ($swiftbank_con){ $r = mysqli_query($swiftbank_con,$sql); $x = $r ? mysqli_fetch_row($r) : array(0); return $x[0] ? $x[0] : 0; };
	$swiftbank_t_customers = (int)$swift_one("SELECT COUNT(*) FROM users WHERE posting_date='$swiftbank_today'");
	$swiftbank_t_deposits  = (float)$swift_one("SELECT SUM(depositeAmount) FROM transactions WHERE posting_date='$swiftbank_today' AND statuse='Completed' AND depositeAmount>0 AND savingspkgtype<>'$swiftbank_fdtag'");
	$swiftbank_t_depositsN = (int)$swift_one("SELECT COUNT(*) FROM transactions WHERE posting_date='$swiftbank_today' AND statuse='Completed' AND depositeAmount>0 AND savingspkgtype<>'$swiftbank_fdtag'");
	$swiftbank_t_withdraw  = (float)$swift_one("SELECT SUM(withdrawalAmount) FROM transactions WHERE posting_date='$swiftbank_today' AND statuse IN('Completed','Withdrawn') AND withdrawalAmount>0");
	$swiftbank_t_fixed     = (float)$swift_one("SELECT SUM(depositeAmount) FROM fixedd WHERE posting_date='$swiftbank_today'");
	$swiftbank_t_pendDep   = (int)$swift_one("SELECT COUNT(*) FROM transactions WHERE pending='Pending' AND depositRequest>0");
	$swiftbank_t_pendWit   = (int)$swift_one("SELECT COUNT(*) FROM transactions WHERE type='Withdrawal' AND pending='Pending' AND statuse!='Withdrawn'");
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>

          <div class="row mb-3">
            <!-- Analysis -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Customers</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
					  <?php echo $swiftbank_cusers; ?>
					  </div>
                      <div class="mt-2 mb-0 text-muted text-xs">
                        <!-- <span class="<?php echo $swiftbank_incrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_arrow; ?>"></i> <?php echo number_format($swiftbank_increase, 2, '.', ','); ?>%</span>-->
                            <span class="<?php echo $swiftbank_incrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_arrow; ?>"></i> <?php echo number_format($swiftbank_increase, 2, '.', ','); ?>%</span>
                    
                        <span>This month</span>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Analysis -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Savers</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
					  <?php echo $swiftbank_srow; ?>
					  </div>
                      <div class="mt-2 mb-0 text-muted text-xs">
                       <!--<span class="<?php echo $swiftbank_sincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_sarrow; ?>"></i> <?php echo number_format($swiftbank_saversincrease, 2, '.', ','); ?>%</span>-->
                            <span class="<?php echo $swiftbank_sincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_sarrow; ?>"></i> <?php echo number_format($swiftbank_saversincrease); ?>%</span>
                    
                        <span>This month</span>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-piggy-bank fa-2x text-success"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- New User Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Borrowers</div>
                      <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
					  <?php echo $swiftbank_brow; ?>
					  </div>
                      <div class="mt-2 mb-0 text-muted text-xs">
                             <!--<span class="<?php echo $swiftbank_bincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_barrow; ?>"></i> <?php echo number_format($swiftbank_borrowerincrease, 2, '.', ','); ?>%</span>-->
                      
                        <span class="<?php echo $swiftbank_bincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_barrow; ?>"></i> <?php echo number_format($swiftbank_borrowerincrease); ?>%</span>
                        <span>This month</span>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-money-bill-alt fa-2x text-info"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Loan counts -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Loans</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800">
					  <?php echo $swiftbank_lborrowers; ?>
					  </div>
                      <div class="mt-2 mb-0 text-muted text-xs">
                      <!-- <span class="<?php echo $swiftbank_lincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_larrow; ?>"></i> <?php echo number_format($swiftbank_loanincrease, 2, '.', ','); ?>%</span>-->
                       
                        <span class="<?php echo $swiftbank_lincrementor; ?> mr-2"><i class="fa <?php echo $swiftbank_larrow; ?>"></i> <?php echo number_format($swiftbank_loanincrease); ?>%</span>
                        <span>This month</span>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-university fa-2x text-warning"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Today (updates automatically) -->
            <div class="col-12 mb-2"><h6 class="text-gray-800 font-weight-bold"><i class="fas fa-calendar-day text-success"></i> Today, <?php echo date('jS F Y'); ?> <small class="text-muted">- updates automatically</small></h6></div>
            <?php
            $swift_cards = array(
              array('New Customers', 'customers', $swiftbank_t_customers, false, 'fa-user-plus', 'primary', 'customers.php'),
              array('Deposits', 'deposits', $swiftbank_t_deposits, true, 'fa-arrow-down', 'success', 'savings.php'),
              array('Withdrawals', 'withdrawals', $swiftbank_t_withdraw, true, 'fa-arrow-up', 'danger', 'savings.php'),
              array('Fixed Deposits', 'fixed', $swiftbank_t_fixed, true, 'fa-lock', 'info', 'fdmanage.php'),
              array('Pending Deposits', 'pendingDep', $swiftbank_t_pendDep, false, 'fa-hourglass-half', 'warning', 'depositr.php'),
              array('Pending Withdrawals', 'pendingWit', $swiftbank_t_pendWit, false, 'fa-hourglass-half', 'warning', 'withdrawalr.php'),
            );
            foreach ($swift_cards as $c): ?>
            <div class="col-xl-2 col-md-4 col-6 mb-4">
              <a href="<?php echo $c[6]; ?>" class="text-decoration-none">
              <div class="card h-100 border-left-<?php echo $c[5]; ?>">
                <div class="card-body py-3">
                  <div class="text-xs font-weight-bold text-uppercase mb-1 text-<?php echo $c[5]; ?>"><i class="fas <?php echo $c[4]; ?>"></i> <?php echo $c[0]; ?></div>
                  <div class="h6 mb-0 font-weight-bold text-gray-800">
                    <?php if ($c[3]) echo $swiftbank_syscurrency; ?><span data-live="<?php echo $c[1]; ?>"<?php echo $c[3] ? ' data-money="1"' : ''; ?>><?php echo $c[3] ? number_format($c[2], 2) : $c[2]; ?></span>
                  </div>
                  <?php if ($c[1] == 'deposits'): ?><div class="text-xs text-muted"><span data-live="depositsN"><?php echo $swiftbank_t_depositsN; ?></span> transactions</div><?php endif; ?>
                </div>
              </div>
              </a>
            </div>
            <?php endforeach; ?>

            <!-- Latest customers -->
            <div class="col-xl-6 mb-4">
              <div class="card h-100">
                <div class="card-header bg-gradient-primary py-3 d-flex justify-content-between align-items-center">
                  <h6 class="m-0 font-weight-bold text-light">Newest Customers</h6>
                  <a href="customers" class="text-light small">View all &raquo;</a>
                </div>
                <div class="table-responsive">
                  <table class="table table-sm align-items-center table-flush mb-0">
                    <thead class="thead-light"><tr><th>Customer</th><th>Acc. No.</th><th>Phone</th><th>Joined</th></tr></thead>
                    <tbody>
                    <?php
                    $swift_officer = ($swiftbank_uauth == '1') ? '' : " AND accofficer IN('".swift_esc($swiftbank_uaccuser)."','$swiftbank_uaccuser2')";
                    $swift_nc = mysqli_query($swiftbank_con, "SELECT id, fname, lname, accno, contact, posting_date FROM users WHERE spd!='susp1' $swift_officer ORDER BY id DESC LIMIT 6");
                    while ($swift_nc && $nc = mysqli_fetch_assoc($swift_nc)): ?>
                      <tr<?php echo $nc['posting_date'] == $swiftbank_today ? ' class="table-success"' : ''; ?>>
                        <td><a href="sah?sah=<?php echo (int)$nc['id']; ?>"><?php echo htmlspecialchars($nc['fname'].' '.$nc['lname']); ?></a></td>
                        <td><?php echo htmlspecialchars($nc['accno']); ?></td>
                        <td><?php echo htmlspecialchars($nc['contact']); ?></td>
                        <td><?php echo $nc['posting_date'] == $swiftbank_today ? '<span class="badge badge-success">Today</span>' : htmlspecialchars($nc['posting_date']); ?></td>
                      </tr>
                    <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Latest deposits & savings -->
            <div class="col-xl-6 mb-4">
              <div class="card h-100">
                <div class="card-header bg-gradient-success py-3 d-flex justify-content-between align-items-center">
                  <h6 class="m-0 font-weight-bold text-light">Latest Deposits &amp; Savings</h6>
                  <a href="savings" class="text-light small">View all &raquo;</a>
                </div>
                <div class="table-responsive">
                  <table class="table table-sm align-items-center table-flush mb-0">
                    <thead class="thead-light"><tr><th>Customer</th><th>Account</th><th>Amount</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php
                    $swift_ld = mysqli_query($swiftbank_con, "(SELECT user, savingspkgtype AS acct, depositeAmount AS amt, posting_date, id, 'S' AS src FROM transactions WHERE statuse='Completed' AND depositeAmount>0 ORDER BY id DESC LIMIT 6)
                        UNION ALL (SELECT user, 'Fixed Deposit' AS acct, depositeAmount AS amt, posting_date, id, 'F' AS src FROM fixedd ORDER BY id DESC LIMIT 6)
                        ORDER BY posting_date DESC, id DESC LIMIT 6");
                    while ($swift_ld && $ld = mysqli_fetch_assoc($swift_ld)):
                        $acct = $ld['acct'] <= '1' ? 'Primary (Daily)' : $ld['acct']; ?>
                      <tr<?php echo $ld['posting_date'] == $swiftbank_today ? ' class="table-success"' : ''; ?>>
                        <td><?php echo htmlspecialchars(str_replace("' '", ' ', $ld['user'])); ?></td>
                        <td><?php echo htmlspecialchars($acct); ?></td>
                        <td><?php echo $swiftbank_syscurrency . number_format((float)$ld['amt'], 2); ?></td>
                        <td><?php echo $ld['posting_date'] == $swiftbank_today ? '<span class="badge badge-success">Today</span>' : htmlspecialchars($ld['posting_date']); ?></td>
                      </tr>
                    <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- Area Chart -->
			<?php if($_SESSION['swiftbank_staffid']=='1'): ?>
            <div class="col-xl-8 col-lg-7">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-regular">Payment Recap</h6>
                  <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                      aria-labelledby="dropdownMenuLink">
                      <div class="dropdown-header">Change view:</div>
                      <a class="dropdown-item" href="#">View 12 months</a>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="chart-area">
                    <canvas id="myAreaChartd"></canvas>
                  </div>
                </div>
              </div>
            </div>
            <!-- Pie Chart -->
            <div class="col-xl-4 col-lg-5">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-regular">Monthly Disbursed</h6>
                </div>
                <div class="card-body">
				<div class="chart-pie pt-4">
                    <canvas id="myPieChart"></canvas>
                  </div>
                </div>
                <div class="card-footer text-center">
                  <br>
                </div>
              </div>
            </div>
			<?php else: ?>
			<?php endif; ?>
			<!-- upcoming -->
            <div class="col-xl-12 col-lg-7 mb-4">
              <div class="card">
			  <div class="table-responsive p-3">
			  <div class="card-header bg-gradient-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">Upcoming Payments</h6>
                </div><br>
                  <table class="table align-items-center table-flush table-bordered" >
                    <thead class="thead-light">
                      <tr>
                        <th>Borrower</th>
                        <th>Total Pay</th>
                        <th>Loan Type</th>
						<th>Monthly</th>
						<th>Next Due</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    
                    <tbody>
					<?php 
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					$ufname = $_SESSION['swiftbank_fname'];
					$ulname = $_SESSION['swiftbank_lname'];
					$swiftbank_accuser = "$ufname ' '$ulname";
					if($swiftbank_auth == '1'){
					$swiftbank_query = "SELECT * FROM borrowers WHERE status='Approved!' ORDER BY id DESC LIMIT 10";
					}else{
					$swiftbank_query = "SELECT * FROM borrowers WHERE status='Approved!' AND accofficer='$swiftbank_accuser' ORDER BY id DESC";
					}
					$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
					while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
						$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_application_id = htmlspecialchars($swiftbank_row['application_id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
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
						$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
						$swiftbank_status = htmlspecialchars($swiftbank_row['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_paytimes = htmlspecialchars($swiftbank_row['paytimes'], ENT_QUOTES, 'UTF-8');
						$swiftbank_startdate = htmlspecialchars($swiftbank_row['startdate'], ENT_QUOTES, 'UTF-8');
						$swiftbank_declined = htmlspecialchars($swiftbank_row['declined'], ENT_QUOTES, 'UTF-8');
						$swiftbank_amountPaid = htmlspecialchars($swiftbank_row['amountPaid'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fine = htmlspecialchars($swiftbank_row['fine'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
						$swiftbank_duedate = htmlspecialchars($swiftbank_row['duedate'], ENT_QUOTES, 'UTF-8');
						$swiftbank_totalInterest = $swiftbank_row['totalPay']-$swiftbank_row['loanRequest'];
						$swiftbank_fine0 = (int)$swiftbank_row['monthlyPay']-(int)$swiftbank_row['paymentRequest'];
						$swiftbank_fine2 = $swiftbank_row['loanInterest']/100;
						$swiftbank_fine3 = 12;
						$swiftbank_balance = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine']-(int)$swiftbank_row['amountPaid'];
						$swiftbank_penalty = number_format((float) (int)$swiftbank_fine0 * (int)$swiftbank_fine2 /(int)$swiftbank_fine3, 2, '.', '');
						$swiftbank_grandcomplete = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine'];
						////the rules begin...
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate;
						$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
						
						////////m-1..
						$swiftbank_nextDate = date("Y-m-d", mktime(0, 0, 0, date("m")+1, +$swiftbank_duedate));//next month's due..
						$swiftbank_thisDate = date("Y-m-$swiftbank_duedate", strtotime($swiftbank_dt));//this month's due..
						$swiftbank_nextpayDate = date('jS F', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..
						$swiftbank_nextpayDate2 = date('jS F', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..to day month string...
						$swiftbank_thisDate2 = date('jS F', strtotime("$swiftbank_thisDate"));//current month due date eg 5th May..to day month string...
						$swiftbank_nextpayDate4 = date('jS', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..
						////////////////
						$swiftbank_indicator = "$swiftbank_thisDate2";
						$swiftbank_buzz = '';
						///////////////
						$swiftbank_future = strtotime($swiftbank_nextDate);//convert to integer..
						$swiftbank_start = strtotime($swiftbank_thisDate);////....
						$swiftbank_end = strtotime($swiftbank_dt);////....
						//getting the number left this month...
						$swiftbank_diff = ($swiftbank_start-$swiftbank_end)/60/60/24;
						//getting days btw now and newxt due day...
						$swiftbank_diff2 = ($swiftbank_future-$swiftbank_end)/60/60/24;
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
							$swiftbank_indicator = "($swiftbank_thisDate2) $swiftbank_diff days left";
							$swiftbank_buzz = 'text-danger';
							$swiftbank_hd = 'upcoming';
						}
						if($swiftbank_diff == '0'){
							$swiftbank_indicator = "Due today";
							$swiftbank_buzz = 'text-danger';
							$swiftbank_caution = '';
						}
						if($swiftbank_diff == '1'){
							$swiftbank_indicator = "($swiftbank_thisDate2) $swiftbank_diff day left";
							$swiftbank_buzz = 'text-danger';
						}
						}else{
							$swiftbank_indicator = "Paid";
							$swiftbank_buzz = 'text-success';
						}
						if($swiftbank_amountPaid < $swiftbank_grandcomplete AND $swiftbank_diff >= '0' AND $swiftbank_diff <= '7' AND $swiftbank_checkpayments <= '0'){
						echo "<tr ".$swiftbank_hidecompleted.">";
						echo "<td>".$swiftbank_borrower."</td>";
					//	echo "<td>".number_format($swiftbank_totalPay, 2, '.', ',')." (".$swiftbank_loanMonth." Mts)</td>";
						echo "<td>".number_format($swiftbank_totalPay)." (".$swiftbank_loanMonth." Mts)</td>";
						echo "<td>".$swiftbank_loantype."</td>";
					//	echo "<td>".number_format($swiftbank_monthlyPay, 2, '.', ',')."</td>";
						echo "<td>".number_format($swiftbank_monthlyPay)."</td>";
						echo "<td><span class='".$swiftbank_buzz."'>".$swiftbank_indicator."</span></td>";
						echo "<td>
						 <div class='btn-group mb-1'>
							  <a class='btn btn-sm bg-gradient-secondary text-white' href='borrower?b=".$swiftbank_id."'><i class='fas fa-eye'></i></a>
							  </div>
						</td>";
						echo "</tr>";
						}
					}
					?>
					</tbody>
                  </table>
                </div>
			  </div>
			 </div>
            <!-- Recent activities -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header bg-gradient-secondary py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light">Recent Transactions</h6>
                  <a class="m-0 float-right btn btn-light btn-sm" href="savings">View All <i
                      class="fas fa-chevron-right"></i></a>
                </div>
                <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
						<th hidden>Sn</th>
						<th>Date</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
						<th>Info</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th hidden>Sn</th>
						<th>Date</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
						<th>Info</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_query = "SELECT * FROM transactions ORDER BY id DESC LIMIT 5";
					$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
					while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
						$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_user = htmlspecialchars($swiftbank_row['user'], ENT_QUOTES, 'UTF-8');
						$swiftbank_email = htmlspecialchars($swiftbank_row['email'], ENT_QUOTES, 'UTF-8');
						$swiftbank_depositRequest = htmlspecialchars($swiftbank_row['depositRequest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_withdrawalRequest = htmlspecialchars($swiftbank_row['withdrawalRequest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_type = htmlspecialchars($swiftbank_row['type'], ENT_QUOTES, 'UTF-8');
						$swiftbank_method = htmlspecialchars($swiftbank_row['method'], ENT_QUOTES, 'UTF-8');
						$swiftbank_euser = htmlspecialchars($swiftbank_row['euser'], ENT_QUOTES, 'UTF-8');
						$swiftbank_comment = htmlspecialchars($swiftbank_row['comment'], ENT_QUOTES, 'UTF-8');
						$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_pending = htmlspecialchars($swiftbank_row['pending'], ENT_QUOTES, 'UTF-8');
						$swiftbank_statuse = htmlspecialchars($swiftbank_row['statuse'], ENT_QUOTES, 'UTF-8');
						$swiftbank_transref = htmlspecialchars($swiftbank_row['transref'], ENT_QUOTES, 'UTF-8');
						$swiftbank_transcode = htmlspecialchars($swiftbank_row['transcode'], ENT_QUOTES, 'UTF-8');
						$swiftbank_transby = htmlspecialchars($swiftbank_row['transby'], ENT_QUOTES, 'UTF-8');
						$swiftbank_cmt = htmlspecialchars($swiftbank_row['cmt'], ENT_QUOTES, 'UTF-8');
						$swiftbank_tbranch = htmlspecialchars($swiftbank_row['tbranch'], ENT_QUOTES, 'UTF-8');
						$swiftbank_savingstype = htmlspecialchars($swiftbank_row['savingspkgtype'], ENT_QUOTES, 'UTF-8');
						if($swiftbank_depositRequest<='0'){
							$swiftbank_depositRequest = '';
						}else{
						//	$swiftbank_depositRequest = number_format($swiftbank_depositRequest, 2, '.', ',');
							$swiftbank_depositRequest = number_format($swiftbank_depositRequest);
						}
						if($swiftbank_withdrawalRequest<='0'){
							$swiftbank_withdrawalRequest = '';
						}else{
							//$swiftbank_withdrawalRequest = number_format($swiftbank_withdrawalRequest, 2, '.', ',');
								$swiftbank_withdrawalRequest = number_format($swiftbank_withdrawalRequest);
						}
						if($swiftbank_savingstype<='1'){
							$swiftbank_savingstype = 'Primary Account';
						}
						  echo "<tr>";
							echo "<td hidden>".$swiftbank_id."</td>";
							echo "<td>".$swiftbank_posting_date."</td>";
							echo "<td>".$swiftbank_depositRequest." ".$swiftbank_withdrawalRequest."</td>";
							echo "<td>".$swiftbank_type." ".$swiftbank_euser."</td>";
							echo "<td><span class='badge badge-success'>".$swiftbank_statuse."</span><span class='badge badge-danger'>".$swiftbank_pending."</span></td>
							<td>
							<a href='#' class='btn btn-primary btn-sm' data-toggle='modal' data-target='#Det".$swiftbank_id."' id='#modalLong'>Detail</a>
							
							<div class='modal fade' id='Det".$swiftbank_id."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-light text-secondary'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>INFO</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<form action='' method='post'>
									<div class='input-group mb-3'>
									<p class='form-control'>Account: <strong>".$swiftbank_email."</strong></p>
									<p class='form-control'>Amount: <strong>".$swiftbank_syscurrency.$swiftbank_depositRequest." ".$swiftbank_withdrawalRequest."</strong></p>
									</div>
									<div class='input-group mb-3'>
									<p class='form-control'>Account: <strong>".$swiftbank_savingstype."</strong></p>
									</div>									
									<div class='input-group mb-3'>
									<p class='form-control'>Ref. No: <strong>".$swiftbank_transref."".$swiftbank_transcode."</strong></p>
									<p class='form-control'>".$swiftbank_statuse."".$swiftbank_pending.": <strong>".$swiftbank_transby."</strong></p>
									</div>									
									<div class='input-group mb-3'>
									<p class='form-control'>Branch: <strong>".$swiftbank_tbranch."</strong></p>
									</div>									
									<div class='input-group mb-3'>
									<p class='form-control'>Comment: <strong>".$swiftbank_comment."".$swiftbank_cmt."</strong></p>
									</div>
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
                <div class="card-footer"></div>
              </div>
            </div>
            <!-- Message From Customer-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
                <div class="card-header py-4 bg-gradient-primary d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light">Messages From Customers</h6>
                </div>
                <div>
				<?php 
					$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM messages WHERE recipient='1' ORDER BY id DESC LIMIT 5");
					$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
					if($swiftbank_num>0)
					{
					foreach($swiftbank_ret as $swiftbank_ret)
					{	?>
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="msgd?ds=<?php echo $swiftbank_ret['id']; ?>">
                      <div class="text-truncate message-title"><?php echo $swiftbank_ret['subject']; ?></div>
                      <div class="small text-gray-500 message-time font-weight-bold"><?php echo $swiftbank_ret['user']; ?></div>
                    </a>
                  </div>
                  <?php $cnt=$cnt+1; }} ?>
                  <div class="card-footer text-center bg-gradient-primary">
                    <a class="m-0 small text-white card-link" href="messages">View More <i
                        class="fas fa-chevron-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--Row-->
        </div>
        <!---Container Fluid-->
      </div>
	  <script src="vendor/chart.js/Chart.min.js"></script>
	  <?php include('pybc.php'); ?>
	  <?php include('dybc.php'); ?>
	  <?php include('footer.php'); ?>
      <!-- Footer -->
 