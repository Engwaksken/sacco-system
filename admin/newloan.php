<?php 
include ('header.php');
date_default_timezone_set('Africa/Nairobi');

if($_SESSION['swiftbank_addloan']!='Yes'){
    echo '<script>window.location="dashboard";</script>';
}

// Initialize variables to avoid notices
$swiftbank_informant = false;
$cnt = 0;
$swiftbank_row = null;

if(isset($_GET['nl'])){
    $userid = intval($_GET['nl']); // ensure it's an integer
    $swiftbank_result = mysqli_query($swiftbank_con, "SELECT * FROM users WHERE id=$userid") or die(mysqli_error($swiftbank_con));
    if(mysqli_num_rows($swiftbank_result) == 0) swift_not_found('This customer');
    if(mysqli_num_rows($swiftbank_result) > 0){
        $swiftbank_row = mysqli_fetch_array($swiftbank_result);
        $id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
        $file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
        $fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
        $lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
        $accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
        $accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
        $phoneno = htmlspecialchars($swiftbank_row['contact'], ENT_QUOTES, 'UTF-8');
        $appid = md5(time());
    }
}

if(isset($_POST['swiftbank_lpdsinfo'])){
    $id = intval($_POST['swiftbank_lpdsid']);
    $swiftbank_lpdresult = mysqli_query($swiftbank_con, "SELECT * FROM loanpds WHERE id=$id") or die(mysqli_error($swiftbank_con));
    if(mysqli_num_rows($swiftbank_lpdresult) > 0){
        $swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdresult);
        $swiftbank_lpdsname = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsname'], ENT_QUOTES, 'UTF-8');
        $swiftbank_lpdsint = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsint'], ENT_QUOTES, 'UTF-8');
        $swiftbank_lpdslimit = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdslimit'], ENT_QUOTES, 'UTF-8');
        $swiftbank_lpdsmethod = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsmethod'], ENT_QUOTES, 'UTF-8');

        if($swiftbank_lpdsmethod == 'Declining'){
            $swiftbank_lpdsinterest = $swiftbank_lpdsint / 12;
        } else {
            $swiftbank_lpdsinterest = $swiftbank_lpdsint / 17.826;
        }

        $swiftbank_informant = true;
    }
}

// Fetch all loan types for dropdown
$loan_types = [];
$swiftbank_ret = mysqli_query($swiftbank_con, "SELECT * FROM loanpds");
while($row = mysqli_fetch_assoc($swiftbank_ret)){
    $loan_types[] = $row;
}
?>

        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">New Loan</h1>
            <ol class="breadcrumb">
			<div class="btn-group mb-1">
                    <button class="btn bg-gradient-danger mt-auto text-white dropdown-toggle" type="button" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-sun"></i> Select Loan Type
                    </button>
                    <div class="dropdown-menu bg-gradient-danger">
					<?php
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM loanpds");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ret as $swiftbank_ret)
						{	?>
					  <form action="" method="post">
					  <input type="number" value="<?php echo $swiftbank_ret['id']; ?>" name="swiftbank_lpdsid" hidden>
					  <button type="submit" class="dropdown-item" name="swiftbank_lpdsinfo"><?php echo $swiftbank_ret['swiftbank_lpdsname']; ?></button>
					  </form>
					  <?php $cnt=($cnt ?? 0)+1; }} ?>
                    </div>
            </div>
			</ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Customers DataTable starts -->
            <div class="col-lg-12">
              

 <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-body">
				
			<?php if($swiftbank_informant == true): ?>
				<form action="addloan.php" method="post">
				<div class='container' width='100%'><div id='Result'></div></div><br>
				<div class="table-responsive p-3">
				<div class="card-body border-top">
				<div class="card-header bg-gradient-success card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">Loan Info</h6>
                </div>
					<table class="table align-items-center table-flush table-bordered">
						<tr class="border-0" hidden>
							<td> <img id='loan-img' src="../uploads/<?php echo $swiftbank_row['file']; ?>"><br><?php echo $swiftbank_row['lname']; ?> <?php echo $swiftbank_row['fname']; ?></td><td><td></td>
							</tr>
							<tr class="border-0" hidden>
							<td>Borrower</td><td><input type='text' name='swiftbank_borrower' value="<?php echo $swiftbank_row['fname']; ?> <?php echo $swiftbank_row['lname']; ?>"></td>
							</tr>
							<tr class="border-0" hidden>
							<td>Phone</td><td><input type='number' name='swiftbank_phoneno' value="<?php echo $phoneno; ?>"></td>
							</tr>
							
							<tr hidden class="border-0">
							<td>Application ID</td><td><input type='text' name='swiftbank_application_id' value="<?php echo md5(time()); ?>" required></td>
							</tr>
							<tr hidden class="border-0">
							<td>User ID</td><td><input type='text' name='swiftbank_user_id' value="<?php echo $swiftbank_row['id']; ?>" required></td>
							</tr>
							<tr  hidden class="border-0">
							<td>Account No.</td><td><input type="text" name="swiftbank_accno" value="<?php echo $swiftbank_row['accno']; ?>" class="form-control"></td>
							</tr>
							
							<tr hidden class="border-0">
							<td>Account Officer</td><td><td><input type='text' name='swiftbank_accofficer' value="<?php echo $swiftbank_row['accofficer']; ?>"></td>
							</tr>
							
							<tr hidden class="border-0">
							<td>Borrower's Photo</td><td><input type='text' name='file' value="<?php echo $swiftbank_row['file']; ?>" required></td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Type:</td><td>
							<select class='form-control' name='swiftbank_loantype' required='required' readonly>
							<option selected='selected'><?php echo $swiftbank_lpdsname; ?></option>
							</select>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Interest:</td><td>
							<select class='form-control' id='interest' name='swiftbank_loanInterest' required='required' readonly>
							<option selected='selected' value="<?php echo $swiftbank_lpdsint; ?>"><?php echo $swiftbank_lpdsinterest; ?>%</option>
							</select>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Amount:</td><td><input type='number' id='principal' class='form-control' name='swiftbank_loanRequest' placeholder='Loan amount' required></td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Period (months):</td><td><input type='number' id='terms' class='form-control' name='swiftbank_loanMonth' placeholder='Monthly terms' onclick="enableCalculate();" required></td>
							</tr>
							
							<tr class="border-0">
							<td></td><td><input type='button' id="Calculate" value='Calculate' onclick="getValues();" class='btn bg-gradient-info text-white' required /></td>
							</tr>
							
							<tr class="border-0">
							<td>Reason for this loan:</td><td><input type='text' name='swiftbank_loanReason' class='form-control' placeholder="Optional" required></td>
							</tr>
							
							<tr class="border-0">
							<td>Monthly Recurrence:</td><td>
							<div class='input-group mb-3'>
									<input type='text' name='swiftbank_firstpay' onfocus="(this.type='date')" onblur="(this.type='text')" id="date" class='form-control' placeholder="First Payment Date" required>
									<select class='form-control' name='swiftbank_duedate' required>
									<option value="1" selected='selected'>1st</option>
									<option value="1">1st</option>
									<option value="2">2nd</option>
									<option value="3">3rd</option>
									<option value="4">4th</option>
									<option value="5">5th</option>
									<option value="6">6th</option>
									<option value="7">7th</option>
									<option value="8">8th</option>
									<option value="9">9th</option>
									<option value="10">10th</option>
									<option value="11">11th</option>
									<option value="12">12th</option>
									<option value="13">13th</option>
									<option value="14">14th</option>
									<option value="15">15th</option>
									<option value="16">16th</option>
									<option value="17">17th</option>
									<option value="18">18th</option>
									<option value="19">19th</option>
									<option value="20">20th</option>
									<option value="21">21th</option>
									<option value="22">22th</option>
									<option value="23">23th</option>
									<option value="24">24th</option>
									<option value="25">25th</option>
									<option value="26">26th</option>
									<option value="27">27th</option>
									<option value="28">28th</option>
									<option value="29">29th</option>
									<option value="30">30th</option>
									</select>
									</div>
							</td>
							</tr>
							
							<tr class="border-0" hidden>
							<td>Monthly Salary:</td><td><input type='text' name='swiftbank_salary' class='form-control'></td>
							</tr>
							
							<tr class="bg-gradient-success text-white">
							<td>Guarantors:</td><td></td>
							</tr>
							
							<tr class="border-0">
							<td>Primary Guarantor:</td><td><input type='text' name='swiftbank_guarantor' class='form-control' required></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Address:</td><td><input type='text' name='swiftbank_gaddress' class='form-control' required></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Phone:</td><td><input type='text' name='swiftbank_gphone' class='form-control' required></td>
							</tr>
							
							<tr hidden class="border-0">
							<td>Status:</td><td><input type='text' name='swiftbank_status' value='Approved!' required></td>
							</tr>
							
							<tr class="border-0">
							<td></td><td><input type="submit" value="Save Draft" id="Calculate" onclick="getValues();" name="swiftbank_saveborrower" class="btn bg-gradient-info text-white"> <input type="submit" value="Approve Now" id="Calculate" onclick="getValues();" name="swiftbank_addborrower" class="btn bg-gradient-success text-white"></td>
							</tr>
						</table>
						</div>
						</div>
					</form> 
					<?php else: ?>
				<form action="" method="post">
				<div class="table-responsive p-3">
				<div class="card-body border-top">
				<div class="card-header bg-gradient-success card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">Loan Info</h6>
                </div>
					<table class="table align-items-center table-flush table-bordered">
						<tr class="border-0" hidden>
							<td> <img id='loan-img' src="../uploads/<?php echo $swiftbank_row['file']; ?>"><br><?php echo $swiftbank_row['lname']; ?> <?php echo $swiftbank_row['fname']; ?></td><td><td></td>
							</tr>
							<tr class="border-0">
							<td>Loan Type</td><td>
							<select class='form-control' name='swiftbank_loantype' required='required' disabled>
							<option selected='selected'>Not Selected</option>
							</select>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Interest</td><td>
							<select class='form-control' id='interest' name='swiftbank_loanInterest' required='required' disabled>
							<option selected='selected'>0.00%</option>
							</select>
							</td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Amount</td><td><input type='number' id='principal' class='form-control' placeholder='Loan amount' required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td>Loan Period (months)</td><td><input type='number' id='terms' class='form-control' placeholder='Monthly terms' disabled required></td>
							</tr>
							
							<tr class="border-0">
							<td></td><td><input type='button' value='Calculate'  class='btn bg-gradient-info text-white' required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td>Reason for this loan</td><td><input type='text' class='form-control' placeholder="Optional" required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td>Monthly Recurrence</td><td>
							<div class='input-group mb-3'>
									<input type='text' name='swiftbank_firstpay' onfocus="(this.type='date')" onblur="(this.type='text')" id="date" class='form-control' placeholder="First Payment Date" required disabled>
									<select class='form-control' name='swiftbank_duedate' required='required' disabled>
									<option selected='selected'>Monthly Recurrence</option>
									</select>
									</div>
							</td>
							</tr>
							
							<tr class="bg-gradient-success text-white">
							<td>Guarantor</td><td></td>
							</tr>
							
							<tr class="border-0">
							<td>Primary Guarantor</td><td><input type='text' class='form-control' required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Address</td><td><input type='text' class='form-control' required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td>Guarantor's Phone</td><td><input type='text' name='swiftbank_gphone' class='form-control' required disabled></td>
							</tr>
							
							<tr class="border-0">
							<td></td><td><input type="submit" value="Save Draft" class="btn bg-gradient-info text-white" disabled> <input type="submit" value="Approve Now" class="btn bg-gradient-success text-white" disabled></td>
							</tr>
						</table>
						</div>
						</div>
					</form> 
					<?php endif; ?>
                </div>
              </div>
			  <!---- end form---->
          </div>
          <!--Row-->

        </div>
    <!---Container Fluid ends-->
<?php include('footer.php'); ?>