<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$disabled ??= null;
$swiftbank_dog_ ??= null;
date_default_timezone_set('Africa/Nairobi');
if(isset($_POST['swiftbank_alright'])){//verify loan repayment.......
	$payment_id = filter_var($_POST['swiftbank_payment_id'], FILTER_SANITIZE_STRING);
	$status = filter_var($_POST['swiftbank_status'], FILTER_SANITIZE_STRING);
	$unverified = filter_var($_POST['swiftbank_unverified'], FILTER_SANITIZE_STRING);
	$sefname = $_SESSION['swiftbank_fname'];
	$selname = $_SESSION['swiftbank_lname'];
	$transby = "$sefname ' '$selname";
	$lbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE payment SET status='$status', unverified='$unverified', transby='$transby', lbranch='$lbranch' WHERE payment_id='$payment_id'");
	if($swiftbank_msg)
{	$swiftbank_application_id = filter_var($_POST['swiftbank_application_id'], FILTER_SANITIZE_STRING);
	$swiftbank_pay = filter_var($_POST['swiftbank_pay'], FILTER_SANITIZE_STRING);
	$swiftbank_ms=mysqli_query($swiftbank_con,"UPDATE borrowers SET amountPaid = amountPaid+$swiftbank_pay, paymentRequest=$swiftbank_pay , paytimes=paytimes+1 WHERE application_id = '$swiftbank_application_id'");
	////////////////////////////////////////////////////
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = "Payment successfully approved!";
	}
}
if(isset($_POST['swiftbank_decline'])){//decline payment
	$payment_id = filter_var($_POST['swiftbank_payment_id'], FILTER_SANITIZE_STRING);
	$status = filter_var($_POST['swiftbank_unverifiedstatus'], FILTER_SANITIZE_STRING);
	$unverified = filter_var($_POST['swiftbank_unverifiedpay'], FILTER_SANITIZE_STRING);
	$sefname = $_SESSION['swiftbank_fname'];
	$selname = $_SESSION['swiftbank_lname'];
	$transby = "$sefname ' '$selname";
	$lbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msgs=mysqli_query($swiftbank_con,"UPDATE payment SET status='$status', unverified='$unverified', transby='$transby', lbranch='$lbranch' WHERE payment_id='$payment_id'");
if($swiftbank_msgs)
{////////////////////////////////////////////////////
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = "Unverified payment declined successfully!";
	}
}
if(isset($_GET['url'])){
$swift_msg = $_GET['url'];
$swiftbank_useralert = mysqli_query($swiftbank_con,"UPDATE otification SET status='0' WHERE type='Lp'");//Updatng status as read...
if($swiftbank_useralert){
	echo '<script>window.location="loanPayment"</script>';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="btn bg-gradient-light btn-lg">PENDING PAYMENT REQUESTS</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('PaymentRequests.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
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
            <!-- Customers DataTable starts -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
				<form action='' method='post'>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
						<th>Profile</th>
						<th>Borrower</th>
						<th>Date</th>
						<th>Monthly</th>
						<th>Paid</th>
						<th>Status</th>
						<th>Action</th>
                   
					</tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th>Profile</th>
						<th>Borrower</th>
						<th>Date</th>
						<th>Monthly</th>
						<th>Paid</th>
						<th>Status</th>
						<th>Action</th>
                   
					</tr>
                    </tfoot>
                    <tbody>
					<?php 
						$query = "SELECT * FROM payment WHERE unverified='Pending' ORDER BY id DESC";
										
						$result = mysqli_query($swiftbank_con,$query);
						while($row = mysqli_fetch_array($result)){
							$swiftbank_id = $row['id'];
							$swiftbank_payment_id = $row['payment_id'];
							$swiftbank_application_id = $row['application_id'];
							$swiftbank_borrower = $row['borrower'];
							$swiftbank_paymentRequest = $row['paymentRequest'];
							$swiftbank_totalPay = $row['totalPay'];
							$swiftbank_monthlyPay = $row['monthlyPay'];
							$swiftbank_email = $row['email'];
							$swiftbank_file = $row['file'];
							$swiftbank_status = $row['status'];
							$swiftbank_posting_date = $row['posting_date'];
							$swiftbank_unverified = $row['unverified'];
							$swiftbank_disabled = '';
							$swiftbank_btn = 'red';
							$swiftbank_action = '';
							
							if ($swiftbank_unverified>='Unverified'){
							  $swiftbank_disabled='disabled';
							  $swiftbank_btn='lightgray';
							}
							if($_SESSION['swiftbank_recrep']!='Yes'){
								$swiftbank_action = 'disabled';
							}
							echo "<form action='' method='post'>";
							echo "<tr>";
							echo "<td><img id='table-img' src='../uploads/".$swiftbank_file."'></td>";
							echo "<td>".$swiftbank_borrower."</td>";
							echo "<td>".$swiftbank_posting_date."</td>";
							echo "<td>".$swiftbank_monthlyPay."</td>";
							echo "<td>".$swiftbank_paymentRequest."</td>";
							echo "<td><span class='text-success'>".$swiftbank_status."</span> <span class='text-danger'>".$swiftbank_unverified." </span>
							<input hidden value='".$swiftbank_payment_id."' name='swiftbank_payment_id'>
							<input hidden name='swiftbank_pay' value='".$swiftbank_paymentRequest."'>
							<input hidden name='swiftbank_application_id' value='".$swiftbank_application_id."'>
							<input hidden value='Verified!' name='swiftbank_status'> 
							<input hidden value='' name='swiftbank_unverified'> 
							<input hidden value='' name='swiftbank_unverifiedstatus'> 
							<input hidden value='Unverified' name='swiftbank_unverifiedpay'></td>";
							echo "<td>
							<a href='#' class='btn btn-success btn-sm' data-toggle='modal' data-target='#Conf".$swiftbank_id."' id='#modalLong'><i class='fas fa-check'></i></a>
							<a href='#' class='btn btn-danger btn-sm' data-toggle='modal' data-target='#Dec".$swiftbank_id."' id='#modalLong'><i class='fas fa-times'></i></a>

							<div class='modal fade' id='Conf".$swiftbank_id."' tabindex='-1' role='dialog'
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
											<p>Confirm payment of <span class='text-danger'>".$swiftbank_paymentRequest."</span> by ".$swiftbank_borrower."?</p>
											<div class='modal-footer'>
											<button ".$swiftbank_action." type='submit' name='swiftbank_alright' class='btn btn-success btn-sm' data-toggle='tooltip' data-placement='top' title='Approve Payment'><i class='fas fa-check'></i> Confirm</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class='modal fade' id='Dec".$swiftbank_id."' tabindex='-1' role='dialog'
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
											<p>Decline unverified payment of <span class='text-danger'>".$swiftbank_paymentRequest."</span> by ".$swiftbank_borrower."?</p>
											<div class='modal-footer'>
											<button ".$swiftbank_action." type='submit' class='btn btn-danger btn-sm' name='swiftbank_decline' data-toggle='tooltip' data-placement='top' title='Decline' ".$disabled."><i class='fas fa-times'></i> Decline</button>
											</div>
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
          <!--Row-->

        </div>
        <!---Container Fluid ends-->
     
<?php include('footer.php'); ?>