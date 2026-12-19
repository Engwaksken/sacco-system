<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['mp'])){
$employee_swiftid= (int)$_GET['mp'];
$swiftbank_staffresult=mysqli_query($swiftbank_con, "SELECT * FROM employees WHERE id=$employee_swiftid");
}
if(empty($swiftbank_staffresult)) swift_not_found('This staff profile');
if($swiftbank_staffresult){
		$swiftbank_staffrow = $swiftbank_staffresult->fetch_array();	
		if(!$swiftbank_staffrow) swift_not_found('This staff profile');
		$swiftbank_staffid = htmlspecialchars($swiftbank_staffrow['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_stafffname = htmlspecialchars($swiftbank_staffrow['fname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_stafflname = htmlspecialchars($swiftbank_staffrow['lname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffdob = htmlspecialchars($swiftbank_staffrow['dob'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffgender = htmlspecialchars($swiftbank_staffrow['gender'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffemp_date = htmlspecialchars($swiftbank_staffrow['emp_date'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffphone = htmlspecialchars($swiftbank_staffrow['phone'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffstate = htmlspecialchars($swiftbank_staffrow['state'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffaddress = htmlspecialchars($swiftbank_staffrow['address'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffemail = htmlspecialchars($swiftbank_staffrow['email'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffqual = htmlspecialchars($swiftbank_staffrow['qual'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffsalary = htmlspecialchars($swiftbank_staffrow['salary'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffprevemployer = htmlspecialchars($swiftbank_staffrow['prevemployer'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffguarantor = htmlspecialchars($swiftbank_staffrow['guarantor'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffgaddress = htmlspecialchars($swiftbank_staffrow['gaddress'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffgphone = htmlspecialchars($swiftbank_staffrow['gphone'], ENT_QUOTES, 'UTF-8');
		$swiftbank_stafffile = htmlspecialchars($swiftbank_staffrow['file'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffaddcus = htmlspecialchars($swiftbank_staffrow['addcus'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffedcus = htmlspecialchars($swiftbank_staffrow['edcus'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffadddep = htmlspecialchars($swiftbank_staffrow['adddep'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffaddwit = htmlspecialchars($swiftbank_staffrow['addwit'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffaddloan = htmlspecialchars($swiftbank_staffrow['addloan'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffrecrep = htmlspecialchars($swiftbank_staffrow['recrep'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffgenrep = htmlspecialchars($swiftbank_staffrow['genrep'], ENT_QUOTES, 'UTF-8');
		$swiftbank_staffaccmsg = htmlspecialchars($swiftbank_staffrow['accmsg'], ENT_QUOTES, 'UTF-8');
		$swiftbank_mgexp = htmlspecialchars($swiftbank_staffrow['mgexp'], ENT_QUOTES, 'UTF-8');
		$swiftbank_branch = htmlspecialchars($swiftbank_staffrow['branch'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bDate = date('l jS F, Y', strtotime("$swiftbank_staffdob"));//date born...
		$swiftbank_emDate = date('l jS F, Y', strtotime("$swiftbank_staffemp_date"));//date born...
		
		$swiftbank_dt = date('Y-m-d');
		$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
		$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
	}
/////////////////////////////////////////////////////////////////////
	// updating staff info...
		if(isset($_POST['swiftbank_update_staff']))
	{
		$id=filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
		$fname=filter_var($_POST['swiftbank_fname'], FILTER_SANITIZE_STRING);
		$lname=filter_var($_POST['swiftbank_lname'], FILTER_SANITIZE_STRING);
		$dob=filter_var($_POST['swiftbank_dob'], FILTER_SANITIZE_STRING);
		$gender=filter_var($_POST['swiftbank_gender'], FILTER_SANITIZE_STRING);
		$address=filter_var($_POST['swiftbank_address'], FILTER_SANITIZE_STRING);
		$phone=filter_var($_POST['swiftbank_phone'], FILTER_SANITIZE_STRING);
		$state=filter_var($_POST['swiftbank_state'], FILTER_SANITIZE_STRING);
		$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
		$qual=filter_var($_POST['swiftbank_qual'], FILTER_SANITIZE_STRING);
		$emp_date=filter_var($_POST['swiftbank_emp_date'], FILTER_SANITIZE_STRING);
		$salary=filter_var($_POST['swiftbank_salary'], FILTER_SANITIZE_STRING);
		$prevemployer=filter_var($_POST['swiftbank_prevemployer'], FILTER_SANITIZE_STRING);
		$guarantor=filter_var($_POST['swiftbank_guarantor'], FILTER_SANITIZE_STRING);
		$gaddress=filter_var($_POST['swiftbank_gaddress'], FILTER_SANITIZE_STRING);
		$gphone=filter_var($_POST['swiftbank_gphone'], FILTER_SANITIZE_STRING);
		$branch=filter_var($_POST['swiftbank_branch'], FILTER_SANITIZE_STRING);
		$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE employees SET fname='$fname',lname='$lname',dob='$dob',gender='$gender',address='$address',phone='$phone',state='$state',email='$email',qual='$qual',emp_date='$emp_date',salary='$salary',prevemployer='$prevemployer',guarantor='$guarantor',gaddress='$gaddress',gphone='$gphone',branch='$branch' WHERE id='$id'");
		if($swiftbank_msg)
		{//updating user table with acc officer's name
		$oldname = filter_var($_POST['oldname'], FILTER_SANITIZE_STRING);
		$fname=filter_var($_POST['swiftbank_fname'], FILTER_SANITIZE_STRING);
		$lname=filter_var($_POST['swiftbank_lname'], FILTER_SANITIZE_STRING);
		$newname="$fname $lname";
		$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE users SET accofficer='$newname' WHERE accofficer='$oldname'");
		if($swiftbank_msg)
		{
		{//updating user table with account officer's Added by
		$oldname = filter_var($_POST['oldname'], FILTER_SANITIZE_STRING);
		$fname=filter_var($_POST['swiftbank_fname'], FILTER_SANITIZE_STRING);
		$lname=filter_var($_POST['swiftbank_lname'], FILTER_SANITIZE_STRING);
		$newname="$fname $lname";
		$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE users SET addedby='$newname' WHERE addedby='$oldname'");
		if($swiftbank_msg)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = 'Successful';
				}
			}
		}
	}
}
		//Managing staff roles...
		if(isset($_POST['swiftbank_update_roles']))
	{
		$id=$swiftbank_staffid;
		$addcus=filter_var($_POST['swiftbank_addcus'], FILTER_SANITIZE_STRING);
		$edcus=filter_var($_POST['swiftbank_edcus'], FILTER_SANITIZE_STRING);
		$adddep=filter_var($_POST['swiftbank_adddep'], FILTER_SANITIZE_STRING);
		$addwit=filter_var($_POST['swiftbank_addwit'], FILTER_SANITIZE_STRING);
		$addloan=filter_var($_POST['swiftbank_addloan'], FILTER_SANITIZE_STRING);
		$recrep=filter_var($_POST['swiftbank_recrep'], FILTER_SANITIZE_STRING);
		$genrep=filter_var($_POST['swiftbank_genrep'], FILTER_SANITIZE_STRING);
		$accmsg=filter_var($_POST['swiftbank_accmsg'], FILTER_SANITIZE_STRING);
		$mgexp=filter_var($_POST['swiftbank_mgexp'], FILTER_SANITIZE_STRING);
		$swiftbank_rolemsg=mysqli_query($swiftbank_con,"UPDATE employees SET addcus='$addcus',edcus='$edcus',adddep='$adddep',addwit='$addwit',addloan='$addloan',recrep='$recrep',genrep='$genrep',accmsg='$accmsg',mgexp='$mgexp' WHERE id='$id'");
		if($swiftbank_rolemsg)
		{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = 'Success';
		}
	}
	if(isset($_POST['swiftbank_updatefile']))
{	//updating user photo...
	$id = $swiftbank_staffid;
	$file = swift_save_upload('file', '../uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE employees SET file='$file' WHERE id='$id'");
if($swiftbank_msg)
{
	echo '<script>window.location="eprofile?vs='.$swiftbank_staffid.'";</script>';
}
}
////////////////////////////////////////////////////////////////////
		if(isset($_POST['swiftbank_reset_pass']))
		{
		$id = $swiftbank_staffid;
		$email=$swiftbank_staffemail;
		$password=md5($_POST['swiftbank_pass1']);
		$res = mysqli_query($swiftbank_con,"SELECT * FROM employees WHERE email='$email' AND password='$password' AND id='$id'");
		$num=mysqli_fetch_array($res);
		if($num>0){
		$newpassword=md5($_POST['swiftbank_pass2']);
		$msg=mysqli_query($swiftbank_con,"UPDATE employees SET password='$newpassword' WHERE email='$email' AND id='$id'");
		if($msg)
		{

			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Password changed successfully";
		}
		}
		else{
			$swiftbank_dog_ = true;
			$swiftbank_alert_ = "Old password did not match";
		}
		}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
			<?php if($swiftbank_dog_ == true): ?>
					<div class="alert alert-secondary text-white alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					<?php echo $swiftbank_alert_; ?>
					</div>
			<?php else: ?>
			<?php endif; ?>
          <div class="row mb-3">
            <!-- Staff profile-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  <a class="font-weight-bold" href="#" data-toggle="modal" data-target="#editPhoto">
			  <img src="../uploads/<?php echo $swiftbank_stafffile; ?>" width="100%" id="cphoto">
			  </a>
                <div class="card-header py-4 bg-secondary d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $swiftbank_stafffname; ?> <?php echo $swiftbank_stafflname; ?></h6>
                </div>
				<?php if($_SESSION['swiftbank_staffid']=='1'): ?>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="#" data-toggle="modal" data-target="#editProfile" id="#modalLong" >
                  <h6 class="m-0 font-weight-bold text-light">EDIT PROFILE <i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="#" data-toggle="modal" data-target="#manageRoles" id="#modalLong" >
                  <h6 class="m-0 font-weight-bold text-light">MANAGE ROLES <i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
				<?php else: ?>
				<?php endif; ?>
				<div class="card-header py-4 bg-gradient-primary align-items-center justify-content-between">
				<a href="#" data-toggle="modal" data-target="#resetPass" id="#modalLong" >
                  <h6 class="m-0 font-weight-bold text-light">RESET PASSWORD <i
                      class="fas fa-chevron-right"></i></h6>
                </div>
				</a>
              </div>
            </div>
          
		  
            <!-- Staff info -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="table-responsive">
                <div class="card-body border-top">
				<table class="table align-items-center table-flush table-bordered">
						<tr class="bg-gradient-info text-white">
							<td>Bio Data</td><td></td>
							</tr>

						<tr class="border-0">
							<td>Date of birth</td><td><?php echo $swiftbank_bDate; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Gender</td><td><?php echo $swiftbank_staffgender; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Date joined</td><td><?php echo $swiftbank_emDate; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Phone</td><td><?php echo $swiftbank_staffphone; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Email</td><td><?php echo $swiftbank_staffemail; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>District</td><td><?php echo $swiftbank_staffstate; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address</td><td><?php echo $swiftbank_staffaddress; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Qualification</td><td><?php echo $swiftbank_staffqual; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Previous Employer</td><td><?php echo $swiftbank_staffprevemployer; ?></td>
							</tr>
							
							
							<tr class="bg-gradient-info text-white">
							<td>Guarantor</td><td></td>
							</tr>
							
							<tr class="border-0">
							<td>Name</td><td><?php echo $swiftbank_staffguarantor; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address</td><td><?php echo $swiftbank_staffgaddress; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Phone</td><td><?php echo $swiftbank_staffgphone; ?></td>
							</tr>
						</table>
					</div>
                  </div>
          <!--Row-->

          </div>
        </div>
		</div>
		</div>
		<?php if($_SESSION['swiftbank_staffid']=='1'): ?>
		<!-- Editing staff profile -->
          <div class="modal fade" id="editProfile" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Edit Profile</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <form action="" method="post">
				 <table class="table table-bordered">
				
				<tr class="border-0" hidden>
				<td>ID</td><td><input type="text" name="swiftbank_id" value="<?php echo $swiftbank_staffid; ?>" class="form-control"></td>
				</tr>   

				<tr class="border-0" hidden>
				<td>User ID</td><td><input type="text" name="swiftbank_user_id" value="<?php echo $swiftbank_staffid; ?>" class="form-control"></td>
				</tr> 	
				
				<!---updating other tables with this ---->
				<input hidden type="text" name="swiftbank_oldname" value="<?php echo $swiftbank_stafffname; ?> <?php echo $swiftbank_stafflname; ?>" class="form-control">
				<!--end here--->

				<tr class="border-0">
				<td>First name</td><td><input type="text" name="swiftbank_fname" value="<?php echo $swiftbank_stafffname; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Last name</td><td><input type="text" name="swiftbank_lname" value="<?php echo $swiftbank_stafflname; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Date of birth</td><td><input type="date" name="swiftbank_dob" value="<?php echo $swiftbank_staffdob; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Gender</td><td><input type="text" name="swiftbank_gender" value="<?php echo $swiftbank_staffgender; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Date of Employment</td><td><input type="date" name="swiftbank_emp_date" value="<?php echo $swiftbank_staffemp_date; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Address</td><td><input type="text" name="swiftbank_address" value="<?php echo $swiftbank_staffaddress; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>District</td><td><input type="text" name="swiftbank_state" value="<?php echo $swiftbank_staffstate; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Email</td><td><input type="text" name="swiftbank_email" value="<?php echo $swiftbank_staffemail; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Contact phone</td><td><input type="text" name="swiftbank_phone" value="<?php echo $swiftbank_staffphone; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Qualification</td><td><input type="text" name="swiftbank_qual" value="<?php echo $swiftbank_staffqual; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Salary</td><td><input type="text" name="swiftbank_salary" value="<?php echo $swiftbank_staffsalary; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Previous Employer</td><td><input type="text" name="swiftbank_prevemployer" value="<?php echo $swiftbank_staffprevemployer; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Guarantor</td><td><input type="text" name="swiftbank_guarantor" value="<?php echo $swiftbank_staffguarantor; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Address</td><td><input type="text" name="swiftbank_gaddress" value="<?php echo $swiftbank_staffgaddress; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Contact</td><td><input type="text" name="swiftbank_gphone" value="<?php echo $swiftbank_staffgphone; ?>" class="form-control"></td>
				</tr>
				
				<tr class="border-0">
				<td>Branch</td><td>
				<div class="form-group">
                        <select name="swiftbank_branch" class="form-control" required>
						<option selected="selected"> <?php echo $swiftbank_branch; ?></option>
						<?php 
						$swiftbank_retb= mysqli_query($swiftbank_con,"SELECT * FROM brancches");
						$swiftbank_numb=mysqli_fetch_array($swiftbank_retb);
						if($swiftbank_numb>0)
						{
						foreach($swiftbank_retb as $swiftbank_retb)
						{	?>
                        <option><?php echo $swiftbank_retb['branchname']; ?></option>
                        <?php $cnt=($cnt ?? 0)+1; }} ?>
                        </select>
                    </div>
				</td>
				</tr>
				
					<tr class="border-0">
					<td></td><td><button class="btn btn-primary btn-space" name="swiftbank_update_staff" type="submit"><i class="icon s7-mail"></i>Save Changes</button></td>
					</tr>
					</form>

				</table>
                </div>
                <div class="modal-footer bg-gradient-primary text-white">
                  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
		  
		  
		  <!-- Editing user photo -->
          <div class="modal fade" id="editPhoto" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-secondary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Update Photo</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post" enctype="multipart/form-data">
				<table class="table table-bordered">
				<tr class="border-0">
				<td>
				<img id="blah" src="../img/user.jpg" alt="your image" width="100%" class="float-left mb-3">
				</td>
				<td>
				<label class="btn btn-info btn-block float-left"><i class="fas fa-folder-open"></i> Browse
				<input type="file" name="file" onchange="readURL(this);" accept="image/jpeg, image/png" class="form-control" hidden> 
				</label>
				<button class="btn btn-warning btn-xs btn-block float-left" name="swiftbank_updatefile" type="submit"><i class="fas fa-upload"></i> Upload</button>
				</td>
				</tr>
				</table>
				</form>
				</div>
              </div>
            </div>
          </div>
		<?php else: ?>
		<?php endif; ?>
		<!-- Resetting password -->
          <div class="modal fade" id="resetPass" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Reset Password</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                <form action="" method="post">
				  <input type='text' name='swiftbank_pass1' class='form-control' placeholder='Current Password' required>
				  <br>
				  <input type='text' name='swiftbank_pass2' class='form-control' placeholder='New Password' required>
				  <br>
				  <button type='submit' name='swiftbank_reset_pass' class='btn bg-gradient-light'>Reset</button>
				</form>
                </div>
                <div class="modal-footer bg-gradient-primary text-white">
                  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
		  
		  <!-- Roles -->
          <div class="modal fade" id="manageRoles" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-success text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Manage Roles</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
                <!--- assigning employee roles --->
				<table class="table align-items-center table-flush table-bordered">
				 <?php
				$swiftb_uid = $swiftbank_staffid;
				$ret= mysqli_query($swiftbank_con,"SELECT * FROM employees WHERE id='$swiftb_uid'");
				$num=mysqli_fetch_array($ret);
				if($num>0)
				{
				foreach($ret as $ret)
				{	?>  
					<tr class="border-0">
					<td>Add Customer?</td><td>
					<div class="form-group">
					   <select name="swiftbank_addcus" required class="form-control">
					   <option selected="selected"><?php echo $ret['addcus']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Edit Customer Info?</td><td>
					<div class="form-group">
					   <select name="swiftbank_edcus" required class="form-control">
					   <option selected="selected"><?php echo $ret['edcus']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Deposit?</td><td>
					<div class="form-group">
					   <select name="swiftbank_adddep" required class="form-control">
					   <option selected="selected"><?php echo $ret['adddep']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Withdraw?</td><td>
					<div class="form-group">
					   <select name="swiftbank_addwit" required class="form-control">
					   <option selected="selected"><?php echo $ret['addwit']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Add Loan?</td><td>
					<div class="form-group">
					   <select name="swiftbank_addloan" required class="form-control">
					   <option selected="selected"><?php echo $ret['addloan']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Record Repayment?</td><td>
					<div class="form-group">
					   <select name="swiftbank_recrep" required class="form-control">
					   <option selected="selected"><?php echo $ret['recrep']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Generate Report?</td><td>
					<div class="form-group">
					   <select name="swiftbank_genrep" required class="form-control">
					   <option selected="selected"><?php echo $ret['genrep']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Access Messages?</td><td>
					<div class="form-group">
					   <select name="swiftbank_accmsg" required class="form-control">
					   <option selected="selected"><?php echo $ret['accmsg']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Generate Report</td><td>
					<div class="form-group">
					   <select name="swiftbank_mgexp" required class="form-control">
					   <option selected="selected"><?php echo $ret['mgexp']; ?></option>
					   <option>Yes</option>
					   <option>No</option>
					   </select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td></td><td><button class="btn btn-primary btn-space" name="swiftbank_update_roles" type="submit"><i class="icon s7-mail"></i> Update</button></td>
					</tr>
					
				<?php $cnt=($cnt ?? 0)+1; }} ?>
				</table>
				</form>
                </div>
                <div class="modal-footer bg-gradient-success text-white">
                  <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
		  
        <!---Container Fluid-->
		</div>
	<script  src="js/script.js"></script>
     <?php include('footer.php'); ?>