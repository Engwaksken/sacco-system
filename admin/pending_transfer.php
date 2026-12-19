<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/

include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_accbalance ??= null;
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_uptrans'])){//succeeded?...
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_pending'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
	$transref = filter_var($_POST['swiftbank_transref'], FILTER_SANITIZE_STRING);
	$swiftbank_ab = filter_var($_POST['swiftbank_ab'], FILTER_SANITIZE_STRING);
	$sfname = $_SESSION['swiftbank_fname'];
	$slname = $_SESSION['swiftbank_lname'];
	$transby = "$sfname ' '$slname";
	$tbranch = $_SESSION['swiftbank_branch'];
	$transconf = mysqli_query($swiftbank_con,"UPDATE transactions SET pending='$pending', statuse='$statuse', transby='$transby', transref='$transref', tbranch='$tbranch' WHERE id='$id'");
	if($transconf){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Transfer succeeded';
	}
}
if(isset($_POST['swiftbank_failedtrans'])){//failed!...
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$depositeAmount = filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_pending'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
	$tbranch = $_SESSION['swiftbank_branch'];
	$transfailed = mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$depositeAmount', pending='$pending', statuse='$statuse', tbranch='$tbranch' WHERE id='$id'");
	if($transfailed){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Bank Transfer Process Aborted';
	}
}
?>
        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Pending Bank Transfer Log</h1>
            <ol class="breadcrumb">
			 <li class="breadcrumb-item"><a onclick="exportTableToCSV('PendingTransfer.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                  <li class="breadcrumb-item"><a href="bank_transfers" class="btn btn-warning btn-sm"><i class="fas fa-check"></i> Processed</a></li>
            </ol>
          </div>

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
						<th hidden>Sn</th>
                        <th>Sender</th>
                        <th>Amount</th>
                        <th>Receiver</th>
                        <th>Acc No.</th>
                        <th>Bank/Swift Code</th>
                        <th>Status</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th hidden>Sn</th>
                        <th>Sender</th>
                        <th>Amount</th>
                        <th>Receiver</th>
                        <th>Acc No.</th>
                        <th>Bank/Swift Code</th>
                        <th>Status</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_query = "SELECT * FROM transactions WHERE pending='Processing' ORDER BY id DESC";
					$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
					while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
						$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_user = htmlspecialchars($swiftbank_row['user'], ENT_QUOTES, 'UTF-8');
						$swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_email = htmlspecialchars($swiftbank_row['email'], ENT_QUOTES, 'UTF-8');
						$swiftbank_depositRequest = htmlspecialchars($swiftbank_row['depositRequest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_depositeAmount = htmlspecialchars($swiftbank_row['depositeAmount'], ENT_QUOTES, 'UTF-8');
						$swiftbank_withdrawalRequest = htmlspecialchars($swiftbank_row['withdrawalRequest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_type = htmlspecialchars($swiftbank_row['type'], ENT_QUOTES, 'UTF-8');
						$swiftbank_method = htmlspecialchars($swiftbank_row['method'], ENT_QUOTES, 'UTF-8');
						$swiftbank_euser = htmlspecialchars($swiftbank_row['euser'], ENT_QUOTES, 'UTF-8');
						$swiftbank_comment = htmlspecialchars($swiftbank_row['comment'], ENT_QUOTES, 'UTF-8');
						$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_pending = htmlspecialchars($swiftbank_row['pending'], ENT_QUOTES, 'UTF-8');
						$swiftbank_statuse = htmlspecialchars($swiftbank_row['statuse'], ENT_QUOTES, 'UTF-8');
						$swiftbank_bank = htmlspecialchars($swiftbank_row['bnk_name'], ENT_QUOTES, 'UTF-8');
						$swiftbank_bankno = htmlspecialchars($swiftbank_row['bankno'], ENT_QUOTES, 'UTF-8');
						$swiftbank_swiftcode = htmlspecialchars($swiftbank_row['swiftcode'], ENT_QUOTES, 'UTF-8');
						$swiftbank_tid = htmlspecialchars($swiftbank_row['tid'], ENT_QUOTES, 'UTF-8');
						$swifbank_banned = '';
						if($swiftbank_depositeAmount==$swiftbank_depositRequest){
							$swifbank_banned = 'disabled';
						}
						  echo "<tr>";
							echo "<td hidden>".$swiftbank_id."</td>";
							echo "<td>".$swiftbank_user."</td>";
							echo "<td>".$swiftbank_depositRequest."<br>".$swiftbank_accbalance."</td>";
							echo "<td>".$swiftbank_euser."</td>";
							echo "<td>".$swiftbank_bankno."</td>";
							echo "<td>".$swiftbank_bank." - ".$swiftbank_swiftcode."</td>";
							echo "<td><span class='badge badge-success'>".$swiftbank_statuse."</span><span class='badge badge-danger'>".$swiftbank_pending."</span></td>";
							echo "<td>
							<div class='btn-group mb-1'>
								<button type='button' class='btn btn-info btn-sm dropdown-toggle' data-toggle='dropdown'
								  aria-haspopup='true' aria-expanded='false'>
								  Action
								</button>
								<div class='dropdown-menu'>
								  <a class='dropdown-item' href='' data-toggle='modal' data-target='#m".$swiftbank_tid."' id='#modalLong'>Mark Successful</a>
								  <a class='dropdown-item' href='' data-toggle='modal' data-target='#d".$swiftbank_tid."' id='#modalLong'>Mark Failed</a>
							  </div>
							  <!-- succeeded -->
							  <div class='modal fade' id='m".$swiftbank_tid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-info text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Confirm Transfer</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									 <form action='' method='post'>
									 <h5>Are you sure to mark transfer of <span class='text-success'>".$swiftbank_depositRequest."</span> to ".$swiftbank_euser." (".$swiftbank_bank." account) <span class='text-success'>successful</span>?</h5>
									 <br>
									 <input type='text' name='swiftbank_transref' class='form-control' autocomplete='off' placeholder='Transaction Reference...'>
									<input type='text' name='swiftbank_id' value='".$swiftbank_id."' class='form-control' hidden>
									<input type='text' name='swiftbank_pending' value='' class='form-control' hidden>
									<input type='text' name='swiftbank_statuse' value='Successful' class='form-control' hidden><br>
									<input type='text' name='swiftbank_ab' value='".$swiftbank_accbalance."' class='form-control' hidden>
									<div class='modal-footer'>
									<button class='btn btn-dark btn-sm' name='swiftbank_uptrans' type='submit' ".$swifbank_banned."><i class='fas fa-check'></i> Yes, Continue</button>
									<button type='button' class='btn btn-sm btn-danger' data-dismiss='modal'>Close</button>
									</div>
									</form>
									</div>
								  </div>
								</div>
							  </div>
							  							  <!-- failed -->
							  <div class='modal fade' id='d".$swiftbank_tid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-info text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Abort Process</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									 <form action='' method='post'>
									 <h5>This means transfer of <span class='text-danger'>".$swiftbank_depositRequest."</span> to ".$swiftbank_euser." (".$swiftbank_bank." account) <span class='text-danger'>failed</span> and should be reversed!</h5>
									<input type='text' name='swiftbank_id' value='".$swiftbank_id."' class='form-control' hidden>
									<input type='text' name='swiftbank_depositeAmount' value='".$swiftbank_depositRequest."' class='form-control' hidden>
									<input type='text' name='swiftbank_pending' value='Reversed' class='form-control' hidden>
									<input type='text' name='swiftbank_statuse' value='' class='form-control' hidden>
									<div class='modal-footer'>
									<button class='btn btn-dark btn-sm' name='swiftbank_failedtrans' type='submit' ".$swifbank_banned."><i class='fas fa-check'></i> Yes, Reverse</button>
									<button type='button' class='btn btn-sm btn-danger' data-dismiss='modal'>Close</button>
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
              </div>
            </div>
			<!---- transaction table ends ----->
          </div>
          <!--Row-->
        </div>
        <!---Container Fluid-->
      </div>

      <?php include('footer.php'); ?>