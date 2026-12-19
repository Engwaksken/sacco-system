<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_response ??= null;
$swiftbank_dog_ ??= null;
include ('sidebar.php');
if(isset($_POST['swiftbank_ldoc']))
{	//uploading loan docs...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$doc_name=filter_var($_POST['swiftbank_docname'], FILTER_SANITIZE_STRING);
	$borrower_id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', 'ldocs/', 'doc');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_ld=mysqli_query($swiftbank_con,"INSERT INTO loandoccs (doc_name,borrower_id,file) values ('$doc_name','$borrower_id','$file')");
	if($swiftbank_ld)
	{////////////////////////////////////////////////////////////
	echo '<script>window.location="loanHistory";</script>';
	$swiftbank_dog_ = true;
	$swiftbank_alert_="Passport update successful!";
		}
	}
///////////////////////////////////////////////////////
if(isset($_GET['reference'])){//validating payment...
		$swiftbank_payref = swift_esc($_GET['reference']);
		$swiftbank_payreference = "CL$swiftbank_payref";
		$email = swift_esc($_SESSION['login']);
		$swiftbank_conf_status = $swiftbank_conf_unverified = null;
		$transby = ''; // was never set here, so it has always been saved blank
		$unverified = '';
		$status = 'Verified!';
		$swiftbank_lpayquery = mysqli_query($swiftbank_con,"SELECT * FROM payment WHERE email='$email' AND payment_id='$swiftbank_payreference'");
		$swiftbank_queryref=mysqli_fetch_array($swiftbank_lpayquery);
		if($swiftbank_queryref){
		$swiftbank_conf_ref=$swiftbank_queryref['paymentRequest'];
		$swiftbank_conf_status=$swiftbank_queryref['status'];
		$swiftbank_conf_unverified=$swiftbank_queryref['unverified'];
		$swiftbank_application_id = $swiftbank_queryref['application_id'];
		}///////////////////////////////////////////////////////////
		if($swiftbank_conf_status == '' AND $swiftbank_conf_unverified == 'Aborted'){
		$swiftbank_finalpayresult = mysqli_query($swiftbank_con,"UPDATE payment SET status='$status', unverified='$unverified', transby='$transby' WHERE payment_id='$swiftbank_payreference' AND email='$email'");
		$swiftbank_ms=mysqli_query($swiftbank_con,"UPDATE borrowers SET amountPaid = amountPaid+".(float)$swiftbank_conf_ref.", paymentRequest=".(float)$swiftbank_conf_ref." WHERE application_id = '$swiftbank_application_id'");
		if($swiftbank_finalpayresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Payment successful';
		}}else{
			//failure alert...
		}
	} 
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- app features -->
        <h1>My Loan History</h1>
        <hr>
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-success alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>
		<div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Status</th>
					<th>Start Date</th>
					<th>Principal</th>
					<th>Total</th>
					<th>Monthly</th>
                    <th>Returned</th>
                    <th>Fine</th>
					<th>Balance</th>
					<th>Action</th>
                  </tr>
                </thead>
                <tfoot>
                  <tr>
                    <th>Status</th>
					<th>Start Date</th>
					<th>Principal</th>
					<th>Total Pay</th>
					<th>Monthly Payment</th>
                    <th>Returned</th>
                    <th>Fine</th>
					<th>Balance</th>
					<th>Action</th>
                  </tr>
                </tfoot>
                <tbody>
				<?php //getting the history...
				$accno=$_SESSION['login'];
                $ret = mysqli_query($swiftbank_con,"SELECT * FROM borrowers WHERE accno='$accno'");
				$num=mysqli_fetch_array($ret);
				if($num>0)
				{
				foreach($ret as $ret)
				{ 
				$amt_total = $ret['totalPay'];
				$amt_ret = $ret['amountPaid'];
				$amt_fine = $ret['fine'];
				$amt_stand = (int)$amt_total+(int)$amt_fine;
				$amt_bal = (int)$amt_stand-(int)$amt_ret;
				if($amt_ret==''){
					$amt_ret = '0';
				}
				$swift_answer ='';
				if($ret['declined']=='Declined'){
					$swift_answer = 'disabled';
				}
				if($amt_ret >= $amt_stand){
					$swift_answer = 'disabled';
				}
				?>
                  <tr>
                    <td><span class='text-success'><?php echo $ret['status']; ?></span><span class='text-danger'><?php echo $ret['declined']; ?></span></td>
                    <td><?php echo $ret['posting_date']; ?></td>
                    //removed ,2,'.',','
                    <td><?php echo number_format((float)$ret['loanRequest']); ?></td>
                    <td><?php echo number_format((float)$ret['totalPay']); ?></td>
                    <td><?php echo number_format((float)$ret['monthlyPay']); ?> (<?php echo $ret['loanMonth']; ?> mts)</td>
					<td><?php echo number_format((float)$amt_ret); ?></td>
					<td><?php echo $ret['fine']; ?></td>
					<td><?php echo number_format((float)$amt_bal); ?></td>
                    <td>
					<div class='dropdown no-arrow'>
                    <button <?php echo $swift_answer; ?> class='dropdown-toggle btn btn-info btn-sm' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown'
                      aria-haspopup='true' aria-expanded='false'>
                      <i class='fas fa-ellipsis-v fa-sm fa-fw text-gray-400'></i>
                    </button>
                    <div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
                      aria-labelledby='dropdownMenuLink'>
					  <?php if($ret['declined']!='Pending'): ?>
                      <a class='dropdown-item' href='swiftLoan?pay=<?php echo $ret['id']; ?>'>Make Payment</a>
                      <a class='dropdown-item' href='swiftLoan?pay_=<?php echo $ret['application_id']; ?>'>Payment History</a>
                      <div class='dropdown-divider'></div>
					  <?php else: ?>
					  <?php endif; ?>
                      <a class='dropdown-item' href='#' data-toggle="modal" data-target="#loanDoccs" id="#modalLong">Loan Documents</a>
                    </div>
                  </div>
				  
				   <!---- loan docs ---->
          <div class="modal fade" id="loanDoccs" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Loan Documents</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post" enctype="multipart/form-data">
				<div class='input-group mb-3'>
				<input type="number" class="form-control" name="swiftbank_id" value="<?php echo $ret['id']; ?>" required hidden>
				<input type="text" class="form-control" name="swiftbank_docname" placeholder="Document Name" required>
				<label class="btn btn-light"><i class="fas fa-folder-open"></i> Browse
				<input type="file" class="form-control" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" required hidden>
				</label>
				</div>
				<button type="submit" class="btn btn-light btn-block" name="swiftbank_ldoc"><i class="fas fa-upload"></i> Upload</button>
				</form>
				<br>
				<table class="table table-bordered">
				<?php 
						$swiftbank_borrowerid = $ret['id'];
						$swiftbank_retts= mysqli_query($swiftbank_con,"SELECT * FROM loandoccs WHERE borrower_id='$swiftbank_borrowerid'");
						$swiftbank_numss=mysqli_fetch_array($swiftbank_retts);
						if($swiftbank_numss>0)
						{
						foreach($swiftbank_retts as $swiftbank_retts)
						{	?>
					<tr class="border-0">
					<td><a href="ldocs/<?php echo $swiftbank_retts['file'];?>" download><i class="fas fa-download"></i> <?php echo $swiftbank_retts['doc_name'];?></a></td>
					</tr>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
				</table>
				</div>
              </div>
            </div>
          </div>
		  <!---- end loan docs ---->
					</td>
                  </tr>
                <?php $cnt=($cnt ?? 0)+1; }}else{$swiftbank_response = 'You have no active loan yet';} ?> 
                </tbody>
              </table>
			  <p class="text-center"><?php echo $swiftbank_response; ?></p>
            </div>
	  </div>
	  	
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>