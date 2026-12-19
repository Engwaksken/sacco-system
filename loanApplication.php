<?php
include ('header.php');
include ('sidebar.php');
$swiftbank_conf_ = false;
$swiftbank_confalert = false;
$swiftbank_uprofile = false;
$user_accno= $_SESSION['login'];
$swiftbank_result=mysqli_query($swiftbank_con, "SELECT * FROM users WHERE accno=$user_accno");
if($swiftbank_result){//fetching user info...
		$swiftbank_row = $swiftbank_result->fetch_array();	
		$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
        $swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
        $swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_birthdate = htmlspecialchars($swiftbank_row['birthdate'], ENT_QUOTES, 'UTF-8');
		$swiftbank_gender = htmlspecialchars($swiftbank_row['gender'], ENT_QUOTES, 'UTF-8');
		$swiftbank_address = htmlspecialchars($swiftbank_row['address'], ENT_QUOTES, 'UTF-8');
		$swiftbank_occupation = htmlspecialchars($swiftbank_row['occupation'], ENT_QUOTES, 'UTF-8');
		$swiftbank_contact = htmlspecialchars($swiftbank_row['contact'], ENT_QUOTES, 'UTF-8');
		$swiftbank_state = htmlspecialchars($swiftbank_row['state'], ENT_QUOTES, 'UTF-8');
		$swiftbank_email = htmlspecialchars($swiftbank_row['email'], ENT_QUOTES, 'UTF-8');
		$swiftbank_nok = htmlspecialchars($swiftbank_row['nok'], ENT_QUOTES, 'UTF-8');
		$swiftbank_nokrelationship = htmlspecialchars($swiftbank_row['nokrelationship'], ENT_QUOTES, 'UTF-8');
		$file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
		$swiftbank_nokcontact = htmlspecialchars($swiftbank_row['nokcontact'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bnk = htmlspecialchars($swiftbank_row['bnk'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bnkno = htmlspecialchars($swiftbank_row['bnkno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_accname = htmlspecialchars($swiftbank_row['accname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
		$swiftbank_addedby = htmlspecialchars($swiftbank_row['addedby'], ENT_QUOTES, 'UTF-8');
		$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lupdated = htmlspecialchars($swiftbank_row['lupdated'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lupdateddate = htmlspecialchars($swiftbank_row['lupdateddate'], ENT_QUOTES, 'UTF-8');
		$swiftbank_sign = htmlspecialchars($swiftbank_row['sign'], ENT_QUOTES, 'UTF-8');
		//ui validations begin...
		if($file==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_occupation==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_contact==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_state==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_birthdate==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_gender==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert ='Please complete your profile first';
		}
		if($swiftbank_nok==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_nokrelationship==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		if($swiftbank_nokcontact==''){
			$swiftbank_uprofile = true;
			$swiftbank_olert = 'Please complete your profile first';
		}
		
	}
if(isset($_GET['ud'])){//fetching product info...
$swift_loan= $_GET['ud'];
$swiftbank_expresult=mysqli_query($swiftbank_con, "SELECT * FROM loanpds WHERE id=$swift_loan");
}
if($swiftbank_expresult){
	$swiftbank_lprows = $swiftbank_expresult->fetch_array();	
	$swiftbank_lp_id = htmlspecialchars($swiftbank_lprows['id'], ENT_QUOTES, 'UTF-8');
	$swiftbank_lp_name = htmlspecialchars($swiftbank_lprows['swiftbank_lpdsname'], ENT_QUOTES, 'UTF-8');
	$swiftbank_lp_sdescription = htmlspecialchars($swiftbank_lprows['swiftbank_sdescription'], ENT_QUOTES, 'UTF-8');
	$swiftbank_lp_limit = htmlspecialchars($swiftbank_lprows['swiftbank_limit'], ENT_QUOTES, 'UTF-8');
	$swiftbank_lp_int = htmlspecialchars($swiftbank_lprows['swiftbank_lpdsint'], ENT_QUOTES, 'UTF-8');
	}
	//applying for loan...
if(isset($_POST['swiftbank_apply']))
{///////////////////////////////////////////////////////////
		$swiftbank_ab = $accountbalance;
		$swiftbank_loanfee = $swiftbank_sysloanfee;
		////////////////verifying balance.....
	if($swiftbank_loanfee<=$swiftbank_ab){
	///////////////////////
	$id=swift_clean($_POST['id']);
	$loanRequest=swift_clean($_POST['swiftbank_loanRequest']);
	$loanMonth=swift_clean($_POST['swiftbank_loanMonth']);
	$loanInterest=swift_clean($_POST['swiftbank_loanInterest']);
	$monthlyPay=swift_clean($_POST['swiftbank_monthlyPay']);
	$totalPay=swift_clean($_POST['swiftbank_totalPay']);
	$accno=swift_clean($_POST['swiftbank_accno']);
	$accofficer=swift_clean($_POST['swiftbank_accofficer']);
	$borrower=swift_clean($_POST['swiftbank_borrower']);
	$loanReason=swift_clean($_POST['swiftbank_loanReason']);
	$salary=swift_clean($_POST['swiftbank_salary']);
	$guarantor=swift_clean($_POST['swiftbank_guarantor']);
	$gaddress=swift_clean($_POST['swiftbank_gaddress']);
	$gphone=swift_clean($_POST['swiftbank_gphone']);
	$a=date('Y-m-d');
	$file=swift_clean($_POST['swiftbank_file']);
	$user_id=swift_clean($_POST['swiftbank_user_id']);
	$application_id=swift_clean($_POST['swiftbank_application_id']);
	$declined=swift_clean($_POST['swiftbank_declined']);
	$loantype=swift_clean($_POST['swiftbank_loantype']);
	$phoneno = $swiftbank_contact;
	$msg=mysqli_query($swiftbank_con,"insert into borrowers(loanRequest,loanMonth,loanInterest,monthlyPay,totalPay,accno,accofficer,borrower,loanReason,salary,guarantor,gaddress,gphone,application_id,declined,loantype,posting_date,file,user_id,phoneno) values('$loanRequest','$loanMonth','$loanInterest','$monthlyPay','$totalPay','$accno','$accofficer','$borrower','$loanReason','$salary','$guarantor','$gaddress','$gphone','$application_id','$declined','$loantype','$a','$file','$user_id','$phoneno')");
if($msg)
{
		$id = $_POST['id'];
		$fn = $_SESSION['name'];
		$ln = $_SESSION['name2'];
		$swift_note = 'New Loan Request';
		$swift_amt = $swiftbank_loanfee;
		$status = '1';
		$user = "$fn ' '$ln";
		$type = 'Loan';
		$accno = $_SESSION['login'];
		$a=date('Y-m-d');
		$msgss = mysqli_query($swiftbank_con,"INSERT INTO otification(swift_note,swift_amt,status,user,type,accno,posting_date) values('$swift_note','$swift_amt','$status','$user','$type','$accno','$a')");
		if($msgss){
			echo '<script>window.location="loanHistory";</script>';
		}
}
}
else{
	$swiftbank_confalert = true;
}
}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
	  
	<div class="container">
    <div class="card card-register mx-auto mt-10">
      <div class="card-header bg-dark text-white text-center"><?php echo $swiftbank_lp_name; ?> LOAN APPLICATION</div>
      <div class="card-body">
	  <?php if($swiftbank_confalert == true): ?>
	<div class="text-center text-danger">
	  <i class="fas fa-exclamation-triangle fa-lg text-danger"></i><br>
	  Process failed due to insuffifient fund! <br>
	  <a href="n-deposit" class="btn btn-info">Add fund</a><br>
	  <br>
	  </div>
	 <?php else: ?>
	 <?php endif; ?>
	  <?php if($swiftbank_uprofile==false): ?>
        <form action="" method="post">
            <div class="input-group mb-3"> 
				<input type="number" class="form-control" id="principal" name="swiftbank_loanRequest" value="<?php echo htmlspecialchars($_POST['swiftbank_loanRequest'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" max="<?php echo $swiftbank_lp_limit; ?>" placeholder="Loan Amount" autofocus="autofocus" required><br>
				<input type="number" step="any" id="interest" class="form-control" name="swiftbank_loanInterest" value="<?php echo $swiftbank_lp_int; ?>" placeholder="Loan interest" hidden required>
				<input type="text" class="form-control" id="terms" name="swiftbank_loanMonth" value="<?php echo htmlspecialchars($_POST['swiftbank_loanMonth'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Monthly Term" required>
                </div>
				<!-- output result here -->
				<div class="table-responsive mb-3">
				<div class="container">
				<div id="Result"></div>
				</div>
				</div>
				<!-- output ends -->
				<input type="button" value="Calculate" onclick="getValues()" class="btn btn-dark btn-sm btn-block mb-3" required />
				<div hidden class="input-group mb-3">
				<!--- more account info ---->
                <div class="input-group-prepend"><span class="input-group-text"></span></div>
					<input hidden type="text" class="form-control" name="swiftbank_user_id" value="<?php echo $_SESSION['id'];?>" required>
						<input hidden type="text" class="form-control" name="swiftbank_file" value="<?php echo $swiftbank_userphoto; ?>">
						<input type="text" class="form-control" value="<?php echo $_SESSION['login']; ?>" name="swiftbank_accno" hidden required>
						<input type="text" class="form-control" value="<?php echo $swiftbank_useraccofficer; ?>" name="swiftbank_accofficer" hidden>
						<input type="text" class="form-control" value="<?php echo $swiftbank_lp_name; ?>" name="swiftbank_loantype" hidden required>
						<input hidden type="text" class="form-control" name="swiftbank_application_id" value="<?php echo md5(time());?>" required>
					<input type="text" class="form-control" value="<?php echo $_SESSION['name']; ?> <?php echo $_SESSION['name2']; ?>" name="swiftbank_borrower" hidden required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
                </div>
				
				<div class="input-group mb-3">
					<div class="input-group-prepend"><span class="input-group-text"></span></div>
                    <textarea type="text" class="form-control" name="swiftbank_loanReason" placeholder="Why do you need this loan?" required><?php echo htmlspecialchars($_POST['swiftbank_loanReason'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
					<div class="input-group-append"><span class="input-group-text"></span></div>
                </div>
				
				<div class="input-group mb-3">
                    <div class="input-group-prepend"><span class="input-group-text"></span></div>
                    <input type="number" class="form-control" name="swiftbank_salary" value="<?php echo htmlspecialchars($_POST['swiftbank_salary'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Your monthly income" required>
					<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				
				<div class="input-group mb-3">
                    <div class="input-group-prepend"><span class="input-group-text"></span></div>
                    <input type="text" class="form-control" name="swiftbank_guarantor" placeholder="Name of guarantor" required>
					<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				
				<div class="input-group mb-3">
                   <div class="input-group-prepend"><span class="input-group-text"></span></div>
					<input type="text" class="form-control" name="swiftbank_gaddress" placeholder="Guarantor's address" required>
					<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
												
				<div class="input-group mb-3">
                    <div class="input-group-prepend"><span class="input-group-text"></span></div>
                    <input type="number" class="form-control" name="swiftbank_gphone" placeholder="Guarantor's phone number" required>
					<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
												
				<div hidden class="input-group mb-3">
                    <div class="input-group-prepend"><span class="input-group-text"></span></div>
                    <input type="text" class="form-control" name="swiftbank_declined" value="Pending" required>
					<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				
			<!--	<p class='text-center text-danger'>Application fee of <?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_sysloanfee, 2, '.', ','); ?> applies.</p>-->
					<p class='text-center text-danger'>Application fee of <?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$swiftbank_sysloanfee); ?> applies.</p>
			
                <div class="modal-footer bg-dark">
                <button type="submit" name="swiftbank_apply" id="Calculate" onclick="getValues();" class="btn btn-dark btn-block">Continue>></button>
			</div>
		</form>
		 <?php else: ?>
	  <p class="text-center">
	  <i class="fas fa-exclamation-triangle fa-lg text-danger"></i><br>
	  <a href="uprofile" class="btn btn-info">Update Profile</a>
	  <h2 class="text-danger text-center"><?php echo $swiftbank_olert; ?></h2><br>
	  </p>
	<?php endif; ?>
    </div>
  </div><br>
 

      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>