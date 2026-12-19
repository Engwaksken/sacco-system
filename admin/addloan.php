<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');

$swiftbank_dog_ = false;
$swiftbank_alert_ = "";

// Permission check
if($_SESSION['swiftbank_addloan']!='Yes'){
    echo '<script>window.location="dashboard";</script>';
}

// Adding new loan...
if(isset($_POST['swiftbank_addborrower']))
{
    $id=swift_clean($_POST['id']);
    $loanRequest=swift_clean($_POST['swiftbank_loanRequest']);
    $loanMonth=swift_clean($_POST['swiftbank_loanMonth']);
    $loanInterest=swift_clean($_POST['swiftbank_loanInterest']);
    $loantype=swift_clean($_POST['swiftbank_loantype']);
    $monthlyPay=swift_clean($_POST['swiftbank_monthlyPay']);
    $totalPay=swift_clean($_POST['swiftbank_totalPay']);
    $accno=swift_clean($_POST['swiftbank_accno']);
    $borrower=swift_clean($_POST['swiftbank_borrower']);
    $accofficer=swift_clean($_POST['swiftbank_accofficer']);
    $loanReason=swift_clean($_POST['swiftbank_loanReason']);
    $salary=swift_clean($_POST['swiftbank_salary']);
    $guarantor=swift_clean($_POST['swiftbank_guarantor']);
    $gaddress=swift_clean($_POST['swiftbank_gaddress']);
    $gphone=swift_clean($_POST['swiftbank_gphone']);
    $file=swift_clean($_POST['file']);
    $application_id=swift_clean($_POST['swiftbank_application_id']);
    $user_id=swift_clean($_POST['swiftbank_user_id']);
    $status=swift_clean($_POST['swiftbank_status']);
    $branch = $_SESSION['swiftbank_branch'];
    $firstpay = swift_clean($_POST['swiftbank_firstpay']);
    $duedate = swift_clean($_POST['swiftbank_duedate']);
    $phoneno = swift_clean($_POST['swiftbank_phoneno']);
    $a=date('Y-m-d');

    $swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO borrowers(loanRequest,loanMonth,loanInterest,loantype,monthlyPay,totalPay,accno,borrower,accofficer,loanReason,salary,guarantor,gaddress,gphone,application_id,user_id,status,file,posting_date,branch,firstpay,duedate,phoneno) 
    VALUES('$loanRequest','$loanMonth','$loanInterest','$loantype','$monthlyPay','$totalPay','$accno','$borrower','$accofficer','$loanReason','$salary','$guarantor','$gaddress','$gphone','$application_id','$user_id','$status','$file','$a','$branch','$firstpay','$duedate','$phoneno')");

    if($swiftbank_msg)
    {
        // Email notify customer
        $swiftbank_res = mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$accno'");
        $swiftbank_num = mysqli_fetch_array($swiftbank_res);
        if($swiftbank_num){
            $useremail = swift_clean($swiftbank_num['email']);
            $to = $useremail;
            $subject = "Loan Approved";
            $msg = "Your loan request has been approved. Login to see breakdown and track history. Thank you!";
            $msg = wordwrap($msg,70);
            $headers = "From: noreply@frain.com";
            mail($to, $subject, $msg, $headers);
        }
        $swiftbank_dog_ = true;
        $swiftbank_alert_ = 'Saved successfully!';
    }
}

?>
<!-- Container Fluid begins-->
<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="btn bg-gradient-light text-white btn-lg">Select Customer</h1>
    <ol class="breadcrumb">
      <!---- alert box ---->
      <?php if($swiftbank_dog_): ?>
      <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h6><i class="fas fa-check"></i><b> Success!</b></h6>
        <?php echo $swiftbank_alert_; ?>
      </div>
      <?php endif; ?>
      <!---- end alert ---->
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
						<th>Passport</th>
						<th>Name</th>
						<th>Acc. No.</th>
						<th>Phone</th>
						<th>Joined</th>
						<th>Action</th>
					</tr>
                    </thead>
                    <tfoot>
						<tr>
							<th>Passport</th>
							<th>Name</th>
							<th>Acc. No.</th>
							<th>Phone</th>
							<th>Joined</th>
							<th>Action</th>
						</tr>
                    </tfoot>
                    <tbody>
					<?php 
									$swiftbank_query = "SELECT * FROM users WHERE spd!='susp1'";
									$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
									while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
										$swiftbank_id = $swiftbank_row['id'];
										$swiftbank_fname = $swiftbank_row['fname'];
										$swiftbank_lname = $swiftbank_row['lname'];
										$swiftbank_posting_date = $swiftbank_row['posting_date'];
										$swiftbank_accno = $swiftbank_row['accno'];
										$swiftbank_contact = $swiftbank_row['contact'];
										$swiftbank_email = $swiftbank_row['email'];
										$swiftbank_file = $swiftbank_row['file'];
										if($swiftbank_file<=0){
										$swiftbank_file = 'user.jpg';
										}
										if($swiftbank_contact<=0){
										$swiftbank_contact = '000 000 0000';
										}
										
										echo "<tr>";
										echo "<td><img id='table-img' src='../uploads/".$swiftbank_file."'></td>";
										echo "<td>".$swiftbank_fname." ".$swiftbank_lname."</td>";
										echo "<td>".$swiftbank_accno."</td>";
										echo "<td>".$swiftbank_contact."</td>";
										echo "<td>".$swiftbank_posting_date."</td>";
										echo "<td>
										<a href='newloan?nl=".$swiftbank_id."' class='btn btn-primary btn-sm' data-toggle='tooltip' data-placement='top' title='Add to borrowers'><i class='fas fa-plus'></i> Loan</a>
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
    
     
<?php include('footer.php'); ?>