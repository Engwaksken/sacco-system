<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
//deleting transactions...
if(isset($_POST['swiftbank_deletsave'])){
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM transactions WHERE id>='0'") or die($mysqli->error);
$swiftbank_msgos=mysqli_query($swiftbank_con, "DELETE FROM otification WHERE id>='0'") or die($mysqli->error);
if($swiftbank_msg){
	 echo '<script>window.location="savings";</script>';
	}
}
?>
        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Savings Transactions Log</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('Savings.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-sm" data-toggle='modal' data-target='#delsav' id='#modalLong'><i class="fas fa-trash"></i> Delete All</a></li>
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
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover" data-order='[[5,"desc"]]'>
                    <thead class="thead-light">
                      <tr>
						<th hidden>Sn</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
						<th></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
						<th hidden>Sn</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
						<th></th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_query = "SELECT * FROM transactions WHERE pending!='Pending' AND pending!='Processing' ORDER BY posting_date DESC, id DESC";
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
						//	$swiftbank_depositRequest = number_format((float)$swiftbank_depositRequest, 2, '.', ',');
							$swiftbank_depositRequest = number_format((float)$swiftbank_depositRequest);
						}
						if($swiftbank_withdrawalRequest<='0'){
							$swiftbank_withdrawalRequest = '';
						}else{
						//	$swiftbank_withdrawalRequest = number_format((float)$swiftbank_withdrawalRequest, 2, '.', ',');
							$swiftbank_withdrawalRequest = number_format((float)$swiftbank_withdrawalRequest);
						}
						if($swiftbank_savingstype<='1'){
							$swiftbank_savingstype = 'Primary Account';
						}
						  echo "<tr>";
							echo "<td hidden>".$swiftbank_id."</td>";
							echo "<td>".$swiftbank_user."</td>";
							echo "<td>".$swiftbank_depositRequest." ".$swiftbank_withdrawalRequest."</td>";
							echo "<td>".$swiftbank_type." ".$swiftbank_euser."</td>";
							echo "<td>".$swiftbank_method."</td>";
							echo "<td data-order='".$swiftbank_posting_date.sprintf('-%09d', $swiftbank_id)."'>".$swiftbank_posting_date."</td>";
							echo "<td><span class='badge badge-success'>".$swiftbank_statuse."</span><span class='badge badge-danger'>".$swiftbank_pending."</span></td>
							<td>
							<a href='#' class='btn btn-info btn-sm' data-toggle='modal' data-target='#Det".$swiftbank_id."' id='#modalLong'><i class='fas fa-eye'></i></a>
							
							<div class='modal fade' id='Det".$swiftbank_id."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-dark text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Details</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<form action='' method='post'>
									<div class='input-group mb-3'>
									<p class='form-control'>Acc/No: <strong>".$swiftbank_email."</strong></p>
									<p class='form-control'>Amount: <strong>".$swiftbank_syscurrency.$swiftbank_depositRequest." ".$swiftbank_withdrawalRequest."</strong></p>
									</div>
									<div class='input-group mb-3'>
									<p class='form-control'>Account: <strong>".$swiftbank_savingstype."</strong></p>
									</div>
									<div class='input-group mb-3'>
									<p class='form-control'>Ref. No: <strong>".$swiftbank_transref."".$swiftbank_transcode."</strong></p>
									<p class='form-control'>".$swiftbank_statuse."".$swiftbank_pending.": by <strong>".$swiftbank_transby."</strong></p>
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
              </div>
            </div>
			<!---- transaction table ends ----->
          </div>
          <!--Row-->
        </div>
        <!---Container Fluid-->
      </div>
		<!---- Confirm del ---->
		<div class='modal fade' id='delsav' tabindex='-1' role='dialog'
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
							<p>This action will delete all savings transactions from the begining of time. <span class='text-danger'>Sure to continue?</span></p>
							<button type='submit' name='swiftbank_deletsave' class='btn btn-danger btn-sm float-right'>Delete</button>
						</form>
					</div>
				</div>
			</div>
		</div>
      <?php include('footer.php'); ?>