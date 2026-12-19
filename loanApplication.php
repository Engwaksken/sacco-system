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
		$swiftbank_id = htmlspecialchars($swiftbank_row['id'], FILTER_SANITIZE_STRING);
        $swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], FILTER_SANITIZE_STRING);
		$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], FILTER_SANITIZE_STRING);
        $swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], FILTER_SANITIZE_STRING);
		$swiftbank_birthdate = htmlspecialchars($swiftbank_row['birthdate'], FILTER_SANITIZE_STRING);
		$swiftbank_gender = htmlspecialchars($swiftbank_row['gender'], FILTER_SANITIZE_STRING);
		$swiftbank_address = htmlspecialchars($swiftbank_row['address'], FILTER_SANITIZE_STRING);
		$swiftbank_occupation = htmlspecialchars($swiftbank_row['occupation'], FILTER_SANITIZE_STRING);
		$swiftbank_contact = htmlspecialchars($swiftbank_row['contact'], FILTER_SANITIZE_STRING);
		$swiftbank_state = htmlspecialchars($swiftbank_row['state'], FILTER_SANITIZE_STRING);
		$swiftbank_email = htmlspecialchars($swiftbank_row['email'], FILTER_SANITIZE_STRING);
		$swiftbank_nok = htmlspecialchars($swiftbank_row['nok'], FILTER_SANITIZE_STRING);
		$swiftbank_nokrelationship = htmlspecialchars($swiftbank_row['nokrelationship'], FILTER_SANITIZE_STRING);
		$file = htmlspecialchars($swiftbank_row['file'], FILTER_SANITIZE_STRING);
		$swiftbank_nokcontact = htmlspecialchars($swiftbank_row['nokcontact'], FILTER_SANITIZE_STRING);
		$swiftbank_bnk = htmlspecialchars($swiftbank_row['bnk'], FILTER_SANITIZE_STRING);
		$swiftbank_bnkno = htmlspecialchars($swiftbank_row['bnkno'], FILTER_SANITIZE_STRING);
		$swiftbank_accname = htmlspecialchars($swiftbank_row['accname'], FILTER_SANITIZE_STRING);
		$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], FILTER_SANITIZE_STRING);
		$swiftbank_addedby = htmlspecialchars($swiftbank_row['addedby'], FILTER_SANITIZE_STRING);
		$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], FILTER_SANITIZE_STRING);
		$swiftbank_lupdated = htmlspecialchars($swiftbank_row['lupdated'], FILTER_SANITIZE_STRING);
		$swiftbank_lupdateddate = htmlspecialchars($swiftbank_row['lupdateddate'], FILTER_SANITIZE_STRING);
		$swiftbank_sign = htmlspecialchars($swiftbank_row['sign'], FILTER_SANITIZE_STRING);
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
	$id=filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$loanRequest=filter_var($_POST['swiftbank_loanRequest'], FILTER_SANITIZE_STRING);
	$loanMonth=filter_var($_POST['swiftbank_loanMonth'], FILTER_SANITIZE_STRING);
	$loanInterest=filter_var($_POST['swiftbank_loanInterest'], FILTER_SANITIZE_STRING);
	$monthlyPay=filter_var($_POST['swiftbank_monthlyPay'], FILTER_SANITIZE_STRING);
	$totalPay=filter_var($_POST['swiftbank_totalPay'], FILTER_SANITIZE_STRING);
	$accno=filter_var($_POST['swiftbank_accno'], FILTER_SANITIZE_STRING);
	$accofficer=filter_var($_POST['swiftbank_accofficer'], FILTER_SANITIZE_STRING);
	$borrower=filter_var($_POST['swiftbank_borrower'], FILTER_SANITIZE_STRING);
	$loanReason=filter_var($_POST['swiftbank_loanReason'], FILTER_SANITIZE_STRING);
	$salary=filter_var($_POST['swiftbank_salary'], FILTER_SANITIZE_STRING);
	$guarantor=filter_var($_POST['swiftbank_guarantor'], FILTER_SANITIZE_STRING);
	$gaddress=filter_var($_POST['swiftbank_gaddress'], FILTER_SANITIZE_STRING);
	$gphone=filter_var($_POST['swiftbank_gphone'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$file=filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
	$user_id=filter_var($_POST['swiftbank_user_id'], FILTER_SANITIZE_STRING);
	$application_id=filter_var($_POST['swiftbank_application_id'], FILTER_SANITIZE_STRING);
	$declined=filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
	$loantype=filter_var($_POST['swiftbank_loantype'], FILTER_SANITIZE_STRING);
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