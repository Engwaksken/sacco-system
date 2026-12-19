<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
date_default_timezone_set('Africa/Lagos');
//deleting transactions...
if(isset($_POST['swiftbank_deletconpay'])){
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM payment WHERE id>='0'") or die($mysqli->error);
if($swiftbank_msg){
	 echo '<script>window.location="lpayments";</script>';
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
?>
        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Loan Payment Log</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('LoanPayments.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-sm" data-toggle='modal' data-target='#delcon' id='#modalLong'><i class="fas fa-trash"></i> Delete All</a></li>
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

          <!-- Row -->
          <div class="row">
            <!-- Savings transaction table starts -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Date</th>
						<th>Borrower</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
						$swiftbank_ph= mysqli_query($swiftbank_con,"SELECT * FROM payment ORDER BY id DESC");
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
						<td><?php echo $swiftbank_ph['borrower'];?></a></td>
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
            </div>
			<!---- transaction table ends ----->
          </div>
          <!--Row-->
        </div>
        <!---Container Fluid-->
      </div>
	  <!---- Confirm del ---->
		<div class='modal fade' id='delcon' tabindex='-1' role='dialog'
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
							<p>This action will delete all LOAN payments from the begining of time. <span class='text-danger'>Sure to continue?</span></p>
							<button type='submit' name='swiftbank_deletconpay' class='btn btn-danger btn-sm float-right'>Delete</button>
						</form>
					</div>
				</div>
			</div>
		</div>

      <?php include('footer.php'); ?>