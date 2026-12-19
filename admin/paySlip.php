<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/

include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_accruedreturn ??= null;
$swiftbank_guard ??= null;
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_ps'])){
	$swiftbank_guard = true;
}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
		  <?php if($_SESSION['swiftbank_staffid']=='1'): ?>
            <h1 class="h3 mb-0 text-gray-800">Pay Slips</h1>
			<?php else: ?>
			<h1 class="h3 mb-0 text-gray-800">My Pay Slips</h1>
			<?php endif; ?>
            <ol class="breadcrumb">
			<?php if($_SESSION['swiftbank_staffid']=='1'): ?>
              <li class=""><a href="employee" class=" btn bg-gradient-success text-white btn-sm"><i class="fas fa-chevron-left"></i> Back</a></li>
            <?php else: ?>
			<li class=""><a href="dashboard" class=" btn bg-gradient-success text-white btn-sm"><i class="fas fa-home"></i> Home</a></li>
			<?php endif; ?>
			</ol>
          </div>
		<?php if($swiftbank_guard == true): ?>
		  <?php 
		 if(isset($_POST['swiftbank_ps'])){
		$id = filter_var($_POST['swift_id'], FILTER_SANITIZE_STRING);
		$swiftbank_retpay= mysqli_query($swiftbank_con,"SELECT * FROM payrolls WHERE id='$id'");
		$swiftbank_numpay=mysqli_fetch_array($swiftbank_retpay);
		if($swiftbank_numpay>0)
		{
		$swiftbank_guard = true;
		foreach($swiftbank_retpay as $swiftbank_retpay)
		{ 
		$swiftbank_month = $swiftbank_retpay['posting_date'];
		$swiftbank_payeeDate = date('F, Y', strtotime("$swiftbank_month"));//date born...
		$swiftbank_staffpay = $swiftbank_retpay['payuser'];
		$swiftbank_basic = $swiftbank_retpay['bsal'];
		$swiftbank_staffcom = $swiftbank_retpay['commissioned'];
		$swiftbank_staffded = $swiftbank_retpay['deducted'];
		$swiftbank_actsal = (float)$swiftbank_basic+(float)$swiftbank_staffcom-(float)$swiftbank_staffded;
		 
		?>
          <div class="row">
            <!-- Payslip availability -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-secondary text-white">
                PAY SLIP FOR: <?php echo $swiftbank_payeeDate; ?>
				</div>
                <div class="card-body bg-gradient-light">
                  <div class="row">
				  <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-light text-dark">
                        <div class="card-body">
						
							<!--<div class="text-light-50 small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffcom, 2, '.', ','); ?></h1></div>-->
                       <div class="text-light-50 small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffcom); ?></h1></div>
                          ___________________________<br>
						  Commission :
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-light text-success-50">
                        <div class="card-body">
                          <div class="text-success small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_actsal); ?></h1></div>
                          <!-- <div class="text-success small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_actsal, 2, '.', ','); ?></h1></div>-->
                        
                        ___________________________<br>
						Salary for : <?php echo $swiftbank_payeeDate; ?>
						</div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-transparent text-dark">
                        <div class="card-body">
                          <div class="text-dark-50 small"><h6><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffded); ?></h6></div>
                         <!-- <div class="text-dark-50 small"><h6><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffded, 2, '.', ','); ?></h6></div>-->
							___________________________<br>
							Deductions : 
						</div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-transparent text-gray-0">
                        <div class="card-body">
                          <!--<div class="text-light-50 small"><h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_accruedreturn, 2, '.', ','); ?></h2></div>-->
                            <div class="text-light-50 small"><h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_accruedreturn, 2, '.', ','); ?></h2></div>
						<?php echo $swiftbank_staffpay; ?>: PS/283736635421 
						</div>
                      </div>
                    </div>
                    
						</div>
					</div>
				</div>
            
                </div>
              </div>
		 <?php $cnt=($cnt ?? 0)+1; }}} ?>
			  <?php else: ?>
		<?php 
		$efname = $_SESSION['swiftbank_fname'];
		$elname = $_SESSION['swiftbank_lname'];
		$swiftbank_employee = "$efname ' '$elname";
		$swiftbank_currentDate = date('Y-m-d');
		$swiftbank_dt = $swiftbank_currentDate;
		$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
		$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
		$swiftbank_retpay= mysqli_query($swiftbank_con,"SELECT * FROM payrolls WHERE payuser='$swiftbank_employee' AND posting_date>='$swiftbank_fdate' AND posting_date<='$swiftbank_ldate' AND status='Unclaimed' ORDER BY id DESC LIMIT 1");
		$swiftbank_numpay=mysqli_fetch_array($swiftbank_retpay);
		if($swiftbank_numpay>0)
		{
		foreach($swiftbank_retpay as $swiftbank_retpay)
		{ 
		$swiftbank_payeeDate = date('F, Y', strtotime("$swiftbank_fdate"));//date born...
		$swiftbank_basic = $swiftbank_retpay['bsal'];
		$swiftbank_staffcom = $swiftbank_retpay['commissioned'];
		$swiftbank_staffded = $swiftbank_retpay['deducted'];
		$swiftbank_actsal = (float)$swiftbank_basic+(float)$swiftbank_staffcom-(float)$swiftbank_staffded;
		?>
          <div class="row">
            <!-- Payslip availability -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-secondary text-white">
                PAY SLIP FOR: <?php echo $swiftbank_payeeDate; ?>
				</div>
                <div class="card-body bg-gradient-light">
                  <div class="row">
				  <div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-light text-dark">
                        <div class="card-body">
				<!--	<div class="text-light-50 small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffcom, 2, '.', ','); ?></h1></div>-->
                        
						<div class="text-light-50 small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffcom); ?></h1></div>
                          ___________________________<br>
						  Commission :
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-gradient-light text-success-50">
                        <div class="card-body">
                        <!--  <div class="text-success small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_actsal, 2, '.', ','); ?></h1></div>-->
                            <div class="text-success small"><h1><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_actsal); ?></h1></div>
                        ___________________________<br>
						Salary for : <?php echo $swiftbank_payeeDate; ?>
						</div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card bg-transparent text-dark">
                        <div class="card-body">
                         <!-- <div class="text-dark-50 small"><h6><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffded, 2, '.', ','); ?></h6></div>-->
                          <div class="text-dark-50 small"><h6><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_staffded); ?></h6></div>
						
							___________________________<br>
							Deductions : 
						</div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card bg-transparent text-gray-0">
                        <div class="card-body">
                          <!--<div class="text-light-50 small"><h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_accruedreturn, 2, '.', ','); ?></h2></div>-->
                           <div class="text-light-50 small"><h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_accruedreturn); ?></h2></div>
						REF: PS/283736635421 
						</div>
                      </div>
                    </div>
                    
						</div>
					</div>
				</div>
            
                </div>
              </div>
			  <?php $cnt=($cnt ?? 0)+1; }} ?>
			  <?php endif; ?>
			  <!-- Row -->
            <div class="row">
            <!-- Manage staff -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Month</th>
                        <th>Actual</th>
						<th>Commission</th>
						<th>Deductions</th>
						<th>Reference</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Month</th>
                        <th>Actual</th>
						<th>Commission</th>
						<th>Deductions</th>
						<th>Reference</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$efname = $_SESSION['swiftbank_fname'];
					$elname = $_SESSION['swiftbank_lname'];
					$swiftbank_employee = "$efname ' '$elname";
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					if($swiftbank_auth == '1'){
					$swiftbank_empquery = "SELECT * FROM payrolls";
					}else{
					$swiftbank_empquery = "SELECT * FROM payrolls WHERE payuser='$swiftbank_employee'";
					}
					$swiftbank_empresult = mysqli_query($swiftbank_con,$swiftbank_empquery);
					while($swiftbank_emprow = mysqli_fetch_array($swiftbank_empresult)){
						$swiftbank_emppayid = htmlspecialchars($swiftbank_emprow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_emppayuser = htmlspecialchars($swiftbank_emprow['payuser'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empbsal = htmlspecialchars($swiftbank_emprow['bsal'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empposting_date = htmlspecialchars($swiftbank_emprow['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empdeducted = htmlspecialchars($swiftbank_emprow['deducted'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empcommission = htmlspecialchars($swiftbank_emprow['commissioned'], ENT_QUOTES, 'UTF-8');
						$swiftbank_emppref = htmlspecialchars($swiftbank_emprow['pref'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empstatus = htmlspecialchars($swiftbank_emprow['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_payeDate = date('F, Y', strtotime("$swiftbank_empposting_date"));//date born...
						 echo "<tr>";
							echo "<td>".$swiftbank_payeDate."</td>";
							echo "<td>".$swiftbank_empbsal."</td>";
							echo "<td>".$swiftbank_empcommission."</td>";
							echo "<td>".$swiftbank_empdeducted."</td>";
							echo "<td>PS".$swiftbank_emppref."</td>";
							echo "<td>
							<form action='' method='post'>
							<input type='number' value='".$swiftbank_emppayid."' name='swift_id' required hidden>
							<button type='submit' class='btn btn-info btn-sm' name='swiftbank_ps'><i class='fas fa-eye'></i></button>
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
          <!--Row-->
		</div>
		</div>
		</div>
        <!---Container Fluid-->
		</div>
     <?php include('footer.php'); ?>