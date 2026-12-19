<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
//deleting borrowers...
if(isset($_POST['swiftbank_deletbo'])){
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM borrowers WHERE id>='0'") or die($mysqli->error);
if($swiftbank_msg){
	 echo '<script>window.location="bl";</script>';
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="btn bg-gradient-light btn-lg">BORROWERS LOG</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('BorrowersLog.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
            <li class="breadcrumb-item">  <a href="addloan" class="btn bg-gradient-warning text-white btn-sm"><i class="fas fa-plus-circle"></i> New Loan</a></li>
            <li class="breadcrumb-item">  <a href="#" class="btn bg-gradient-danger text-white btn-sm ml-2" data-toggle='modal' data-target='#dello' id='#modalLong'><i class="fas fa-trash"></i> Delete All</a></li>
			</ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Customers DataTable starts -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Photo</th>
                        <th>Borrower</th>
                        <th>Acc. No.</th>
                        <th>Amount</th>
						<th>Type</th>
						<th>Guarantor</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Photo</th>
                        <th>Borrower</th>
                        <th>Acc. No.</th>
                        <th>Amount</th>
						<th>Type</th>
						<th>Guarantor</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
                      
					<?php 
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					$ufname = $_SESSION['swiftbank_fname'];
					$ulname = $_SESSION['swiftbank_lname'];
					$swiftbank_accuser = "$ufname ' '$ulname";
					if($swiftbank_auth == '1'){
					$swiftbank_query = "SELECT * FROM borrowers ORDER BY id DESC";
					}else{
					$swiftbank_query = "SELECT * FROM borrowers WHERE accofficer='$swiftbank_accuser' ORDER BY id DESC";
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
						$swiftbank_totalInterest = (float)$swiftbank_row['totalPay']-(float)$swiftbank_row['loanRequest'];
						$swiftbank_fine0 = (int)$swiftbank_row['monthlyPay']-(int)$swiftbank_row['paymentRequest'];
						$swiftbank_fine2 = (float)$swiftbank_row['loanInterest']/100;
						$swiftbank_fine3 = 12;
						$swiftbank_balance = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine']-(int)$swiftbank_row['amountPaid'];
						$swiftbank_penalty = number_format((float)$swiftbank_fine0 * $swiftbank_fine2 /$swiftbank_fine3, 2, '.', '');
						$swiftbank_grandcomplete = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine'];
						
						
						$swiftbank_buttondie = '';
						$swiftbank_progress='Ongoing';
						$swiftbank_hidecompleted = '';
						$swiftbank_trashdie = 'borrow.php?delete=".$id."';
						if ($swiftbank_amountPaid>=$swiftbank_grandcomplete){
						  $swiftbank_progress='Completed';
						}
						
						if ($swiftbank_status='Approved!'){
						  $swiftbank_trashdie='';
						}
						if ($swiftbank_declined=='Declined'){
						  $swiftbank_progress='Declined';
						}
						if ($swiftbank_declined=='Pending'){
						  $swiftbank_progress='Pending';
						}
						$swiftbank_due = "<br>Paid";//supposed due date
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate; //today
						$swiftbank_start = strtotime($swiftbank_posting_date);
						$swiftbank_end = strtotime($swiftbank_dt);
						//getting the number of days since the last transaction...
						$swiftbank_diff = ($swiftbank_end-$swiftbank_start)/60/60/24;
						//indicating Upcoming, Due and Overdue loans...
						
						//color change
						$swiftbank_comingcolor = '';
						if($swiftbank_progress=="Completed"){
							$swiftbank_comingcolor = 'lime';
						}
						if($swiftbank_progress=="Ongoing"){
							$swiftbank_comingcolor = 'blue';
						}
						if($swiftbank_progress=="Pending"){
							$swiftbank_comingcolor = 'red';
						}
						if($swiftbank_progress=="Declined"){
							$swiftbank_comingcolor = 'red';
						}
							  
						echo "<tr>";
						echo "<form action='borrowers.php' method='post hidden'> 
						<input type='text' name='application_id' value='".$swiftbank_application_id."' hidden>";
						echo "<td><img id='table-img' src='../uploads/".$swiftbank_file."'></td>";
						echo "<td>".$swiftbank_borrower."</td>";
						echo "<td>".$swiftbank_accno."</td>";
						echo "<td>".$swiftbank_loanRequest." <br><span style='color:".$swiftbank_comingcolor.";'>".$swiftbank_progress."</span></td>";
						echo "<td>".$swiftbank_loantype."</td>";
						  echo "<td style='width:10px; font-size:8pt;'><span>".$swiftbank_guarantor."</span></span>
						  <input hidden value='Approved!' name='status'> 
						  <input hidden value='' name='declinenot'> 
						  <input hidden value='Declined' name='declined'>
						  <input hidden value='' name='declinestatus'>
						  <input hidden value='".$swiftbank_loanRequest."' name='approvedAmount'>
						  </form>
						  </td>";
						echo "<td>
						 <div class='btn-group mb-1'>
								<button type='button' class='btn btn-danger dropdown-toggle' data-toggle='dropdown'
								  aria-haspopup='true' aria-expanded='false'>
								  Action
								</button>
								<div class='dropdown-menu'>
								  <a class='dropdown-item' href='borrower?b=".$swiftbank_id."'>Borrower Info</a>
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
          <!--Row-->
        </div>
        <!---Container Fluid ends-->
		<!---- Confirm del ---->
		<div class='modal fade' id='dello' tabindex='-1' role='dialog'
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
							<p>This action will delete all borrowers' info from the begining of time. <span class='text-danger'>Sure to continue?</span></p>
							<button type='submit' name='swiftbank_deletbo' class='btn btn-danger btn-sm float-right'>Delete</button>
						</form>
					</div>
				</div>
			</div>
		</div>
<?php include('footer.php'); ?>