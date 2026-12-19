<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_lupdateddate ??= null;
date_default_timezone_set('Africa/Lagos');
$swiftbank_staff_idno = mt_rand();
if(isset($_POST['swiftbank_addemp']))
{
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$staff_id=filter_var($_POST['swiftbank_staff_id'], FILTER_SANITIZE_STRING);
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
	$file = swift_save_upload('file', '../uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$password=md5($_POST['swiftbank_password']);
	$a=date('Y-m-d');
	$branch=filter_var($_POST['swiftbank_branch'], FILTER_SANITIZE_STRING);
	$swiftbank_msg=mysqli_query($swiftbank_con,"INSERT INTO employees(fname,lname,dob,gender,address,phone,state,email,qual,emp_date,salary,prevemployer,guarantor,gaddress,gphone,file,password,posting_date,branch) values('$fname','$lname','$dob','$gender','$address','$phone','$state','$email','$qual','$emp_date','$salary','$prevemployer','$guarantor','$gaddress','$gphone','$file','$password','$a','$branch')");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ ='Employee added successfully!';
}
}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Add New Staff</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>

          <div class="row mb-3">
           
            <!-- Customer info -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header bg-gradient-info py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 text-white">User Info <?php echo $swiftbank_lupdateddate; ?></h6>
                  <button type="button" class="m-0 float-right btn bg-gradient-danger text-white btn-sm" data-toggle="modal" data-target="#editProfile"
                    id="#modalLong">Edit Profile <i
                      class="fas fa-chevron-right"></i></button>
					</div>
						<div class="table-responsive">
							<div class="card-body border-top">
                                   <form action="" method="post" enctype="multipart/form-data"> 
                                    <div class="form-group" hidden>
                                                <label for="inputLarge" class="col-form-label">Staff ID</label>
                                                <input id="inputLarge" type="number" value="<?php echo $swiftbank_staff_idno;?>" class="form-control form-control-lg" name="swiftbank_staff_id" readonly required>
                                    </div>
                                    
                                    <div class="form-group">
                                                <label for="inputLarge" class="col-form-label">First name</label>
                                                <input type="text" name="swiftbank_fname" class="form-control" id="validationCustom03" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Last name</label>
                                                <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_lname" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Date of birth</label>
                                                <input type="date" name="swiftbank_dob"class="form-control" id="validationCustom05" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                            <select name="swiftbank_gender" required class="form-control">
                                            <option disabled="disabled" selected="selected">GENDER</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Contact Address</label>
                                                <input type="text" name="swiftbank_address" class="form-control" id="validationCustom04" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Contact Phone</label>
                                                <input type="number" name="swiftbank_phone" class="form-control" id="validationCustom05" placeholder="" required>
                                    </div>
									
									<div class="form-group">         
									<select name="swiftbank_state" required class="form-control">
                                    <option disabled="disabled" selected="selected">STATE</option>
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
									
									<div class="card-header bg-gradient-info align-items-center justify-content-between">
									  <h6 class="m-0 text-white">Guarantor Info</h6>
									</div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Guarantor</label>
                                                <input type="text" name="swiftbank_guarantor" class="form-control" id="validationCustom03" placeholder="">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Guarantor's Address</label>
                                                <input type="text" name="swiftbank_gaddress" class="form-control" id="validationCustom04" placeholder="">
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Guarantor's Phone</label>
                                                <input type="text" name="swiftbank_gphone" class="form-control" id="validationCustom05" placeholder="" required>
                                    </div>
									<br>
						  
                                   </div>
								<!--Row-->
								</div>
							</div>
						</div>
						
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  <img id="blah" src="../img/user.jpg" alt="your image" width="100%">
                <div class="card-header py-4 bg-gradient-info d-flex flex-row align-items-center justify-content-between">
				<label class="btn btn-info btn-block"><i class="fas fa-folder-open"></i> Browse
                  <input id="inputLarge" type="file" onchange="readURL(this);" class="form-control form-control-lg" name="file" accept=".jpg,.jpeg,.png,.gif,.webp" required hidden>
				  </label>
                </div>
					<div>
						<div class="card-body border-top">
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Employment Date</label>
                                                <input type="date" name="swiftbank_emp_date" class="form-control" id="validationCustom03" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Previous Employer</label>
                                                 <input type="text" name="swiftbank_prevemployer" class="form-control" id="validationCustom05" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Email address</label>
                                                <input type="email" name="swiftbank_email" class="form-control" id="validationCustom04" placeholder="" required>
                                    </div>
									
									<div class="form-group">
                                                <label for="inputLarge" class="col-form-label">Password</label>
                                                <input type="text" name="swiftbank_password" class="form-control" id="validationCustom05" placeholder="" required>
                                    </div>
									<br>
									<div class="form-group">
									<select name="swiftbank_branch" class="form-control" required>
									<option disabled="disabled" selected="selected">Assign to Branch</option>
									<?php 
									$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM brancches");
									$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
									if($swiftbank_num>0)
									{
									foreach($swiftbank_ret as $swiftbank_ret)
									{	?>
									<option><?php echo $swiftbank_ret['branchname']; ?></option>
									<?php $cnt=($cnt ?? 0)+1; }} ?>
									</select>
									</div>
									</div>
					<div class="card-footer text-center">
                    <div class="form-group">
                     <button type="submit" name="swiftbank_addemp" id="inputLarge" class="btn btn-facebook btn-block" required>Finish & Add</button>
                      </div>
                  </div>
				  </form>
                </div>
              </div>
            </div>
			<!------ end staff info ----->
		</div>
		  
        <!---Container Fluid-->
		
		<!---- page script ----->
		<script  src="js/script.js"></script>
     <?php include('footer.php'); ?>