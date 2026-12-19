<?php 
include('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1' || ($_SESSION['swiftbank_addcus'] ?? '') == 'Yes');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_lupdateddate ??= null;
date_default_timezone_set('Africa/Nairobi');

// 1. GENERATE NEXT ACCOUNT NUMBER (Sequential Format)

$prefix = 102000108;
$accnoss = $prefix + 1;

$result = mysqli_query($swiftbank_con, "SELECT acc_no FROM account_numbers ORDER BY id DESC LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    $accnoss = intval($row['acc_no']) + 1;
}


// 2. USER WHO IS ADDING THIS RECORD

$sfname = $_SESSION['swiftbank_fname'] ?? '';
$slname = $_SESSION['swiftbank_lname'] ?? '';
$added_by = trim("$sfname $slname");


// 3. FORM SUBMISSION HANDLER

$swiftbank_dog_ = false;
$swiftbank_alert_ = "";

if (isset($_POST['swiftbank_submit'])) {

    $p = function ($key) { return swift_esc(isset($_POST[$key]) ? strip_tags($_POST[$key]) : ''); };

    $fname      = $p('swiftbank_fname');
    $lname      = $p('swiftbank_lname');
    $birthdate  = $p('swiftbank_birthdate');
    $gender     = $p('swiftbank_gender');
    $occupation = $p('swiftbank_occupation');
    $address    = $p('swiftbank_address');
    $state      = $p('swiftbank_state');
    $contact    = $p('swiftbank_contact');

    // Optional: email and bank details may be left blank.
    $rawEmail = trim($_POST['swiftbank_email'] ?? '');
    $email    = ($rawEmail !== '' && filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) ? swift_esc($rawEmail) : '';
    $bnk      = $p('swiftbank_bnk');
    $accname  = $p('swiftbank_accname');
    $bnkno    = $p('swiftbank_bnkno');

    $nok             = $p('swiftbank_nok');
    $nokrelationship = $p('swiftbank_nokrelationship');
    $nokcontact      = $p('swiftbank_nokcontact');
    $nin             = $p('swiftbank_nin');

    $password      = md5($_POST['swiftbank_password']);
    $posting_date  = date('Y-m-d');
    $branch        = swift_esc($_SESSION['swiftbank_branch'] ?? '');
    $added_by_sql  = swift_esc($added_by);
    $uploadDir     = "../uploads/";

    // Re-read the next account number at save time so two staff saving at
    // once do not get the same number.
    $accno = $prefix + 1;
    $result = mysqli_query($swiftbank_con, "SELECT acc_no FROM account_numbers ORDER BY id DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        $accno = intval($row['acc_no']) + 1;
    }

    // Photo: images only. National ID: image, PDF or Word. Both optional.
    // A refused file is skipped (the account is still created) and reported.
    $upload_notes = array();
    $photo_file = swift_save_upload("file", $uploadDir, 'image');
    if ($photo_file === false) { $upload_notes[] = 'Photo not saved: ' . $GLOBALS['swift_upload_error']; $photo_file = null; }
    $nin_file = swift_save_upload("swiftbank_nin_file", $uploadDir, 'doc');
    if ($nin_file === false) { $upload_notes[] = 'National ID file not saved: ' . $GLOBALS['swift_upload_error']; $nin_file = null; }
    if (!$photo_file) {
        $photo_file = 'user.jpg';
    }

    $sql = "INSERT INTO users (
                fname, lname, birthdate, gender, state, email, contact,
                nin, nin_file, occupation, bnk, accname, bnkno, accno,
                nok, nokrelationship, nokcontact, password, address,
                posting_date, addedby, file, accofficer, branch
            ) VALUES (
                '$fname', '$lname', '$birthdate', '$gender', '$state', '$email', '$contact',
                " . ($nin !== '' ? "'$nin'" : "NULL") . ",
                " . ($nin_file ? "'$nin_file'" : "NULL") . ",
                '$occupation', '$bnk', '$accname', '$bnkno', '$accno',
                '$nok', '$nokrelationship', '$nokcontact', '$password', '$address',
                '$posting_date', '$added_by_sql', '$photo_file', '$added_by_sql', '$branch'
            )";

    if (mysqli_query($swiftbank_con, $sql)) {
        mysqli_query($swiftbank_con, "INSERT INTO account_numbers(acc_no) VALUES('$accno')");
        if ($upload_notes) {
            swift_flash("Account created for " . stripslashes("$fname $lname") . " - Account No. $accno. " . implode(' ', $upload_notes), 'warning');
        } else {
            swift_flash("Account created for " . stripslashes("$fname $lname") . " - Account No. $accno");
        }
        swift_redirect();   // reload: the form is cleared and shows the next account number
    } else {
        $swiftbank_dog_ = true;
        $swiftbank_alert_ = "Error adding user: " . htmlspecialchars(mysqli_error($swiftbank_con));
    }
}
?>



        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Register New Account</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
		  
		  <!--- alert info --->
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-secondary alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>

          <div class="row mb-3">
            <!-- Customer info -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-success">
                  <h6 class="m-0 font-weight-bold text-white">User Info <?php echo $swiftbank_lupdateddate; ?></h6>
                  
                </div>
                <div class="table-responsive">
				<div class="card-body border-top">
                                   <form action="" method="post" enctype="multipart/form-data"> 
                                    <div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Account #</label>
                                                <input id="inputLarge" type="number" value="<?php echo $accnoss;?>" class="form-control form-control-lg" name="swiftbank_accno" readonly>
                                    </div>
                                    
                                    <div class="form-group">
                                                <label for="inputLarge" class="col-form-label">SurName</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_fname" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Given name</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_lname" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Date of birth</label>
                                                <input id="inputLarge" type="date" class="form-control form-control-lg" name="swiftbank_birthdate" required>
                                    </div>
									
									<div class="form-group">
                                            <select name="swiftbank_gender" required class="form-control">
                                            <option disabled="disabled" selected="selected">GENDER</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Occupation</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_occupation" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Residential address</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_address" required>
                                    </div>
									
									<div class="form-group">         
									<select name="swiftbank_state" required class="form-control">
                                    <option disabled="disabled" selected="selected">DISTRICT</option>
									<?php 
									$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM states ORDER BY lineorder");
									$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
									if($swiftbank_num>0)
									{
									foreach($swiftbank_ret as $swiftbank_ret)
									{	?>
                                    <option><?php echo $swiftbank_ret['statename'];?></option>
                                    <?php $cnt=($cnt ?? 0)+1; }} ?>
                                </select>
                                    </div>
									
									<br>
									<h6 class="m-0 font-weight-bold text-primary">Next of Kin</h6>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Next of kin</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_nok">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Relationship</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_nokrelationship">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Phone number</label>
                                                <input id="inputLarge" type="number" class="form-control form-control-lg" name="swiftbank_nokcontact">
                                    </div>
                                    	<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">National ID NIN</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_nin">
                                    </div>
                                    <div>
                                    <label for="inputLarge" class="col-form-label">Attach Your National ID</label>
                                                <input id="inputLarge" type="file" class="form-control form-control-lg" name="swiftbank_nin_file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx">
                                                </div>
									<br>
									
                                    
                                    <div class="form-group" hidden>
                                                <label for="inputLarge" class="col-form-label">Added by</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_addedby" value="Admin" required>
                                    </div>
                                       
                                </div>
					<!--Row-->
				</div>
			</div>
		</div>
		<!------ end customer info ----->
		
		<!-- Borrower and bank info-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  
			  <img id="blah" src="../img/user.jpg" alt="your image" width="100%">
			  
                <div class="card-header py-4 bg-success d-flex flex-row align-items-center justify-content-between">
				<label class="btn btn-success btn-block"><i class="fas fa-folder-open"></i> Browse Photo
                  <input id="inputLarge" type="file" onchange="readURL(this);" class="form-control form-control-lg" name="file" accept=".jpg,.jpeg,.png,.gif,.webp" hidden>
				  </label>
                </div>
                <div>
				
                  <div class="card-body border-top">
                    <h6 class="m-0 font-weight-bold text-primary">Connect Bank <small class="text-muted">(optional)</small></h6>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Bank name</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_bnk" placeholder="Optional">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Account name</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_accname" placeholder="Optional">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Bank account number</label>
                                                <input id="inputLarge" type="number" class="form-control form-control-lg" name="swiftbank_bnkno" placeholder="Optional">
                                    </div>
                                    
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Phone number</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_contact" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Email address <small class="text-muted">(optional)</small></label>
                                                <input id="inputLarge" type="email" name="swiftbank_email" class="form-control form-control-lg" placeholder="Optional">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Password</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_password" required>
                                    </div>
									
									<div class="form-group" hidden>
                                            <select name="swiftbank_accofficer" class="form-control">
											<option disabled="disabled" selected="selected">ACCOUNT OFFICER</option>
											<?php 
												$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM employees");
												$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
												if($swiftbank_num>0)
												{
												foreach($swiftbank_ret as $swiftbank_ret)
												{	?>
                                            <option><?php echo $swiftbank_ret['fname']; ?> <?php echo $swiftbank_ret['lname']; ?></option>
                                            <?php $cnt=($cnt ?? 0)+1; }} ?>
                                        </select>
                                    </div>
							</div>
					   
				  
                  <div class="card-footer text-center">
                    <div class="form-group">
                     <button type="submit" name="swiftbank_submit" id="inputLarge" class="btn btn-facebook btn-block" required>Finish & Create</button>
                      </div>
                  </div>
				  </form>
                </div>
              </div>
            </div>
			<!----- end borrower and bank info ----->
		</div>
		  
        <!---Container Fluid-->
		
		<!---- page script ----->
		<script  src="js/script.js"></script>
     <?php include('footer.php'); ?>