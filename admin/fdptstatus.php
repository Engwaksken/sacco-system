<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/
?><?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_liquid ??= null;
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swift_liquor'])){
	$swiftbank_liquid = true;
}
if(isset($_POST['swift_on'])){
	$swiftbank_liquid = false;
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
		  <?php if($swiftbank_liquid == false): ?>
            <h1 class="h3 mb-0 text-gray-800">Active Fixed Deposits</h1>
			<?php else: ?>
			<h1 class="h3 mb-0 text-gray-800">Withdrawn / Liquidated</h1>
			<?php endif; ?>
            <div class="breadcrumb">
              <a class="btn bg-gradient-danger text-white" href="fdpt" ><i class="fas fa-plus-circle"></i> New Deposit</a> <span class="text-white">_</span>
			  <?php if($swiftbank_liquid == false): ?>
			  <form action="" method="post"><button class="btn bg-gradient-danger text-white" name="swift_liquor" type="submit" ><i class="fas fa-circle-notch"></i> Withdrawn</button></form>
			  <?php else: ?>
			  <form action="" method="post"><button class="btn bg-gradient-danger text-white" name="swift_on" type="submit" ><i class="fas fa-circle-notch fa-spin"></i> See Active</button></form>
			  <?php endif; ?>
			</div>
          </div>
		<?php if($swiftbank_liquid == false): ?>
          <!-- Row -->
            <div class="row">
            <!-- Manage staff -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover" data-order='[[0,"desc"]]'>
                    <thead class="thead-light">
                      <tr>
						<th>Date</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Interest</th>
						<th>Status</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th>Date</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Interest</th>
						<th>Status</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_fdptquery = "SELECT * FROM fixedd WHERE status='Completed' ORDER BY posting_date DESC, id DESC";
					$swiftbank_fdptresults = mysqli_query($swiftbank_con,$swiftbank_fdptquery);
					while($swiftbank_fdptrow = mysqli_fetch_array($swiftbank_fdptresults)){
						$swiftbank_fdptid = htmlspecialchars($swiftbank_fdptrow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptuser = htmlspecialchars($swiftbank_fdptrow['user'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptdepositeAmount = htmlspecialchars($swiftbank_fdptrow['depositeAmount'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptperiod = htmlspecialchars($swiftbank_fdptrow['period'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptpreturn = htmlspecialchars($swiftbank_fdptrow['preturn'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptinterest = htmlspecialchars($swiftbank_fdptrow['interest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptcomment = htmlspecialchars($swiftbank_fdptrow['comment'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptstatus = htmlspecialchars($swiftbank_fdptrow['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptdate = htmlspecialchars($swiftbank_fdptrow['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdDate = date('jS F, Y', strtotime("$swiftbank_fdptdate"));
						$swiftbank_fdc = swift_fd_calc($swiftbank_fdptrow);
						$swiftbank_fduid = (int)$swiftbank_fdptrow['userid'];
						//counting the days...
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate;
						$swiftbank_start = strtotime($swiftbank_fdptdate);
						$swiftbank_end = strtotime($swiftbank_dt);
						//getting the number of days since the last transaction...
						$swiftbank_diff = ($swiftbank_end-$swiftbank_start)/60/60/24;
						///vars...
						$swiftbank_spinner = 'fa-spin';
						$swiftbank_cindicator = 'danger';
						$swiftbank_spindicator = '';
						$swiftbank_comments = "<i class='fas fa-exclamation-triangle'></i> <span class='text-danger'>Premature withdrawal?</span><br><small>Available now: ".number_format((float)$swiftbank_fdc['available'], 2)."</small>";
						$swiftbank_btname = 'Continue >>';
						$swiftbank_keyindicator = 'fa-lock';
						if($swiftbank_diff >= $swiftbank_fdptperiod){
							$swiftbank_spinner = '';
							$swiftbank_spindicator = 'success';
							$swiftbank_cindicator = 'success';
							$swiftbank_comments = "<span class='text-success'>Matured!</span><br><small>Available: ".number_format((float)$swiftbank_fdc['available'], 2)."</small>";
							$swiftbank_btname = "Withdraw <i class='fas fa-lock-open'></i>";
							$swiftbank_keyindicator = 'fa-key';
						}
						 echo "<tr>";
							echo "<td data-order='".date('Y-m-d', strtotime($swiftbank_fdptdate)).sprintf('-%09d', $swiftbank_fdptid)."'>".$swiftbank_fdDate."</td>";
							echo "<td><a href='fdaccount?id=".$swiftbank_fduid."'>".$swiftbank_fdptuser."</a></td>";
							echo "<td>".number_format((float)$swiftbank_fdc['principal'], 2)."</td>";
							echo "<td>".number_format((float)$swiftbank_fdc['accrued'], 2)." <small class='text-muted'>of ".number_format((float)$swiftbank_fdc['interest'], 2)."</small></td>";
							echo "<td><span class='text-".$swiftbank_spindicator."'><i class='fas fa-circle-notch ".$swiftbank_spinner."'></i> ".min($swiftbank_fdc['days'],$swiftbank_fdc['period'])."/".$swiftbank_fdptperiod." days</span></td>";
							echo "<td>
								  <a class='btn bg-gradient-secondary text-white btn-sm' href='editfdpt?edfdpt=".$swiftbank_fdptid."'>Edit</a>
								  <a class='btn bg-gradient-".$swiftbank_cindicator." text-white btn-sm' href='#' data-toggle='modal' data-target='#Det".$swiftbank_fdptid."' id='#modalLong'><i class='fas ".$swiftbank_keyindicator."'></i></a>
								  <div class='modal fade' id='Det".$swiftbank_fdptid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-secondary text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Alert</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<h3 class='text-center'><strong>".$swiftbank_comments."</strong></h3>
									<br>
										<div class='modal-footer'>
										<a href='liquidate?lfdpt=".$swiftbank_fdptid."' class='btn btn-primary'>".$swiftbank_btname."</a>
										<button class='btn btn-danger' type='button' data-dismiss='modal'>Close</button>
										</div>
									</div>
								  </div>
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
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->
		<?php else: ?>
		<!-- Row -->
            <div class="row">
            <!-- Manage staff -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover" data-order='[[0,"desc"]]'>
                    <thead class="thead-light">
                      <tr>
						<th>Date</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Interest</th>
						<th>Status</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th>Date</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Interest</th>
						<th>Status</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_fdptquery = "SELECT * FROM fixedd WHERE status='Withdrawn' ORDER BY posting_date DESC, id DESC";
					$swiftbank_fdptresults = mysqli_query($swiftbank_con,$swiftbank_fdptquery);
					while($swiftbank_fdptrow = mysqli_fetch_array($swiftbank_fdptresults)){
						$swiftbank_fdptid = htmlspecialchars($swiftbank_fdptrow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptuser = htmlspecialchars($swiftbank_fdptrow['user'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptdepositeAmount = htmlspecialchars($swiftbank_fdptrow['depositeAmount'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptperiod = htmlspecialchars($swiftbank_fdptrow['period'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptpreturn = htmlspecialchars($swiftbank_fdptrow['preturn'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptinterest = htmlspecialchars($swiftbank_fdptrow['interest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptcomment = htmlspecialchars($swiftbank_fdptrow['comment'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptstatus = htmlspecialchars($swiftbank_fdptrow['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdptdate = htmlspecialchars($swiftbank_fdptrow['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fdDate = date('jS F, Y', strtotime("$swiftbank_fdptdate"));
						$swiftbank_fdc = swift_fd_calc($swiftbank_fdptrow);
						$swiftbank_fduid = (int)$swiftbank_fdptrow['userid'];
						//counting the days...
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate;
						$swiftbank_start = strtotime($swiftbank_fdptdate);
						$swiftbank_end = strtotime($swiftbank_dt);
						//getting the number of days since the last transaction...
						$swiftbank_diff = ($swiftbank_end-$swiftbank_start)/60/60/24;
						///vars...
						$swiftbank_spinner = 'fa-spin';
						$swiftbank_cindicator = 'danger';
						$swiftbank_spindicator = '';
						$swiftbank_comments = "<i class='fas fa-exclamation-triangle'></i> <span class='text-danger'>PREMATURE LIQUIDATION?</span>";
						$swiftbank_btname = 'Continue >>';
						$swiftbank_keyindicator = 'fa-lock';
						if($swiftbank_diff >= $swiftbank_fdptperiod){
							$swiftbank_spinner = '';
							$swiftbank_spindicator = 'success';
							$swiftbank_cindicator = 'success';
							$swiftbank_comments = "<span class='text-success'>Matured!</span><br><small>Available: ".number_format((float)$swiftbank_fdc['available'], 2)."</small>";
							$swiftbank_btname = "Withdraw <i class='fas fa-lock-open'></i>";
							$swiftbank_keyindicator = 'fa-key';
						}
						 echo "<tr>";
							echo "<td data-order='".date('Y-m-d', strtotime($swiftbank_fdptdate)).sprintf('-%09d', $swiftbank_fdptid)."'>".$swiftbank_fdDate."</td>";
							echo "<td><a href='fdaccount?id=".$swiftbank_fduid."'>".$swiftbank_fdptuser."</a></td>";
							echo "<td>".number_format((float)$swiftbank_fdc['principal'], 2)."</td>";
							echo "<td>".number_format((float)$swiftbank_fdc['accrued'], 2)." <small class='text-muted'>of ".number_format((float)$swiftbank_fdc['interest'], 2)."</small></td>";
							echo "<td><span class='text-".$swiftbank_spindicator."'><i class='fas fa-circle-notch ".$swiftbank_spinner."'></i> ".min($swiftbank_fdc['days'],$swiftbank_fdc['period'])."/".$swiftbank_fdptperiod." days</span></td>";
							echo "<td>
								  <button disabled class='btn bg-gradient-primary text-white btn-sm'>Edit</button>
								  <button disabled class='btn bg-gradient-success text-white btn-sm' ><i class='fas fa-lock-open'></i></button>
								  <div class='modal fade' id='Det".$swiftbank_fdptid."' tabindex='-1' role='dialog'
									aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
									<div class='modal-dialog' role='document'>
									  <div class='modal-content'>
										<div class='modal-header bg-gradient-primary text-white'>
										  <h5 class='modal-title' id='exampleModalLongTitle'>Alert</h5>
										  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
											<span aria-hidden='true'>&times;</span>
										  </button>
										</div>
										<div class='modal-body'>
										<h3 class='text-center'><strong>".$swiftbank_comments."</strong></h3>
										<br>
											<div class='modal-footer'>
											<a href='liquidate?lfdpt=".$swiftbank_fdptid."' class='btn btn-primary'>".$swiftbank_btname."</a>
											<button class='btn btn-danger' type='button' data-dismiss='modal'>Close</button>
											</div>
										</div>
									  </div>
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
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->
		  <?php endif; ?>
        </div>
		
		 <!-- Adding expenses... -->
          <div class="modal fade" id="addExpense" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Expense</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
					<div class="form-group">
                    <select name="swiftbank_category" required class="form-control">
                        <option disabled="disabled" selected="selected">Select Category</option>
                         <option>Office Supplies</option>
                        <option>Insurance</option>
						<option>Maintenance</option>
						<option>Depreciation</option>
						<option>Rent</option>
						<option>Advertising</option>
						<option>Salaries & Wages</option>
						<option>Utilities</option>
						<option>Travel</option>
                       </select>
                    </div>
					<br>
                        <input type="text" name="swiftbank_description" class="form-control" id="validationCustom03" placeholder="Description" required>
                    <br>
					    <input type="number" step="any" name="swiftbank_amt" class="form-control" id="validationCustom03" placeholder="Amount" required>
                    <br>
					<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_expense_date" >
					<br>
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_expense" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end expenses form --->
		  
		  <!--- adding monthly income tax... --->
          <div class="modal fade" id="incomeTax" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Income Tax</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
					<div class="form-group">
                    <select name="swiftbank_category" required class="form-control">
                        <option selected="selected">Income Tax</option>
                       </select>
                    </div>
					<br>
                        <input type="text" name="swiftbank_description" class="form-control" id="validationCustom03" placeholder="Description" required>
						<br>
						<div class="input-group mb-3">
						<div class="input-group-prepend"><span class="input-group-text">  </span></div>
						<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_expense_date" >
						<input type="number" step="any" name="swiftbank_amt" class="form-control" id="validationCustom03" placeholder="Rate" required>
						<div class="input-group-append"><span class="input-group-text">%</span></div>
						</div>
					
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_expense" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>