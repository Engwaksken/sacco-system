<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
	$swiftbank_currentDates = date('Y-m-d');
	$swiftbank_dts = $swiftbank_currentDates;
	$swiftbank_fdates = date("Y-m-01", strtotime($swiftbank_dts));
	$swiftbank_ldates = date("Y-m-t", strtotime($swiftbank_dts));
//approve loan
if(isset($_POST['swiftbank_alright'])){
	$application_id = filter_var($_POST['swiftbank_application_id'], FILTER_SANITIZE_STRING);
	$status = filter_var($_POST['swiftbank_status'], FILTER_SANITIZE_STRING);
	$approvedAmount = filter_var($_POST['swiftbank_approvedAmount'], FILTER_SANITIZE_STRING);
	$declined = '';
	$lbranch = $_SESSION['swiftbank_branch'];
	$a=date('Y-m-d');
	$duedate = '25';
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE borrowers SET status='$status', declined='$declined', approvedAmount='$approvedAmount', startdate='$a', duedate='$duedate', branch='$lbranch' WHERE application_id='$application_id'");
if($swiftbank_msg)
{
	$swiftbank_message = "Loan successfully approved!";
	}
}
//decline loan...
if(isset($_POST['swiftbank_decline'])){
	$application_id = filter_var($_POST['swiftbank_application_id'], FILTER_SANITIZE_STRING);
	$declined = filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE borrowers SET status='$declinestatus', declined='$declined' WHERE application_id='$application_id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ ='Loan declined';
	}
}
//delete row...
if(isset($_GET['delete'])){
$id = $_GET['delete'];
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM borrowers WHERE id='$id'") or die($mysqli->error);
if ($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ ='Removed successfully';
	}
}
if(isset($_GET['url'])){
$swift_msg = $_GET['url'];
$swiftbank_useralert = mysqli_query($swiftbank_con,"UPDATE otification SET status='0' WHERE type='Loan'");//Updatng status as read...
if($swiftbank_useralert){
	echo '<script>window.location="pending_loans"</script>';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="btn bg-gradient-light btn-lg">PENDING LOAN REQUESTS</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('PendingLoans.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
            </ol>
          </div>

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
                        <th>Photo</th>
                        <th>Borrower</th>
                        <th>Acc. No.</th>
                        <th>Amount</th>
						<th>Type</th>
						<th>Status</th>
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
						<th>Status</th>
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
						$swiftbank_querys = "SELECT * FROM borrowers WHERE declined='Pending'";
						}else{
							$swiftbank_querys = "SELECT * FROM borrowers WHERE declined='Pending' AND accofficer='$swiftbank_accuser'";
						}
						$swiftbank_results = mysqli_query($swiftbank_con,$swiftbank_querys);
						while($swiftbank_row = mysqli_fetch_array($swiftbank_results)){
							$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
							$swiftbank_borrower = htmlspecialchars($swiftbank_row['borrower'], ENT_QUOTES, 'UTF-8');
							$swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
							$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loanRequest = htmlspecialchars($swiftbank_row['loanRequest'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loanInterest = htmlspecialchars($swiftbank_row['loanInterest'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loanMonth = htmlspecialchars($swiftbank_row['loanMonth'], ENT_QUOTES, 'UTF-8');
							$swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
							$swiftbank_guarantor = htmlspecialchars($swiftbank_row['guarantor'], ENT_QUOTES, 'UTF-8');
							$swiftbank_gaddress = htmlspecialchars($swiftbank_row['gaddress'], ENT_QUOTES, 'UTF-8');
							$swiftbank_gphone = htmlspecialchars($swiftbank_row['gphone'], ENT_QUOTES, 'UTF-8');
							$swiftbank_monthlyPay = htmlspecialchars($swiftbank_row['monthlyPay'], ENT_QUOTES, 'UTF-8');
							$swiftbank_totalPay = htmlspecialchars($swiftbank_row['totalPay'], ENT_QUOTES, 'UTF-8');
							$swiftbank_loanReason = htmlspecialchars($swiftbank_row['loanReason'], ENT_QUOTES, 'UTF-8');
							$swiftbank_salary = htmlspecialchars($swiftbank_row['salary'], ENT_QUOTES, 'UTF-8');
							$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
							$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
							$swiftbank_status = htmlspecialchars($swiftbank_row['status'], ENT_QUOTES, 'UTF-8');
							$swiftbank_declined = htmlspecialchars($swiftbank_row['declined'], ENT_QUOTES, 'UTF-8');
							$swiftbank_application_id = htmlspecialchars($swiftbank_row['application_id'], ENT_QUOTES, 'UTF-8');
							if($swiftbank_file<=0){
							$swiftbank_file = 'user.jpg';
							}
							echo "<tr>";
							echo "<input hidden type='text' name='swiftbank_application_id' value='".$swiftbank_application_id."'>";
							echo "<td><img id='table-img' src='../uploads/".$swiftbank_file."'></td>";
							echo "<td>".$swiftbank_borrower."</td>";
							echo "<td>".$swiftbank_accno."</td>";
							echo "<td>".$swiftbank_loanRequest."</td>";
							echo "<td>".$swiftbank_loantype."</td>";
							 //echo "<td>".$loanMonth." months</td>";
							  echo "<td><span class='text-success'>".$swiftbank_status."</span> <span class='text-danger'>".$swiftbank_declined." </span>
							  <input type='text' hidden value='Approved!' name='swiftbank_status'> 
							  <input type='text' hidden value='".$swiftbank_application_id."' name='swiftbank_application_id'>
							  <input hidden value='' name='swiftbank_declinenot'> 
							  <input hidden value='Declined' name='swiftbank_declined'>
							  <input hidden value='' name='swiftbank_declinestatus'>
							  <input hidden value='".$swiftbank_loanRequest."' name='swiftbank_approvedAmount'>
							  </td>";
							echo "<td>
							 <button type='submit' name='swiftbank_alright' class='btn btn-success btn-sm' data-toggle='tooltip' data-placement='top' title='Approve loan'><i class='fas fa-check'></i></button>
							<button type='submit' name='swiftbank_decline' class='btn btn-danger btn-sm' data-toggle='tooltip' data-placement='top' title='Decline loan'><i class='fas fa-times'></i></button> </form>
							
							<a href='borrower?b=".$swiftbank_id."' class='btn btn-primary btn-sm' data-toggle='tooltip' data-placement='top' title='View details'><i class='fas fa-eye'></i></a>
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