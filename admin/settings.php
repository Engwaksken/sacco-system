<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/

include ('header.php');
date_default_timezone_set('Africa/Lagos');
if($_SESSION['swiftbank_staffid']!='1'){
	echo '<script>window.location="dashboard";</script>';
}
if(isset($_POST['swiftbank_sitesettings'])){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$title = filter_var($_POST['swiftbank_title'], FILTER_SANITIZE_STRING);
	$footer = filter_var($_POST['swiftbank_footer'], FILTER_SANITIZE_STRING);
	$currency = filter_var($_POST['swiftbank_currency'], FILTER_SANITIZE_STRING);
	$savingsInterest = filter_var($_POST['swiftbank_savingsInterest'], FILTER_SANITIZE_STRING);
	$minbal = filter_var($_POST['swiftbank_minbal'], FILTER_SANITIZE_STRING);
	$pupdate = filter_var($_POST['swiftbank_pupdate'], FILTER_SANITIZE_STRING);
	$minwit = filter_var($_POST['swiftbank_minwit'], FILTER_SANITIZE_STRING);
	$smsfee = filter_var($_POST['swiftbank_smsfee'], FILTER_SANITIZE_STRING);
	$loanfee = filter_var($_POST['swiftbank_loanfee'], FILTER_SANITIZE_STRING);
	$fundtransfer = filter_var($_POST['swiftbank_fundtransfer'], FILTER_SANITIZE_STRING);
	$transfee = filter_var($_POST['swiftbank_transfee'], FILTER_SANITIZE_STRING);
	$domancy = filter_var($_POST['swiftbank_domancy'], FILTER_SANITIZE_STRING);
	$swiftbank_msg = mysqli_query($swiftbank_con,"UPDATE settings SET title='$title', footer='$footer', currency='$currency', savingsInterest='$savingsInterest', minbal='$minbal', minwit='$minwit', pupdate='$pupdate', smsfee='$smsfee', loanfee='$loanfee', fundtransfer='$fundtransfer', transfee='$transfee', domancy='$domancy' WHERE id='$id'");
	if($swiftbank_msg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Settings saved successfully!";
	}
} 
if(isset($_POST['swiftbank_gforms']))
{	//updating user photo...
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$gform = swift_save_upload('gform', '../uploads/', 'doc');
	if(!$gform){ swift_flash($gform === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_ld=mysqli_query($swiftbank_con,"UPDATE settings SET gform='$gform' WHERE id='$id'");
	if($swiftbank_ld)
	{
	echo '<script>window.location="settings";</script>';
	$swiftbank_dog_ = true;
		}
	}
	if(isset($_POST['swiftbank_logo']))
{	//updating user photo...
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', '../uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_sl=mysqli_query($swiftbank_con,"UPDATE settings SET file='$file' WHERE id='$id'");
	if($swiftbank_ld)
	{
	echo '<script>window.location="settings";</script>';
	$swiftbank_dog_ = true;
		}
	}
?>

        <!-- Container-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
            <ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#" data-toggle="modal" data-target="#gConsForm" id="#modalLong" class=" btn bg-gradient-danger text-white"><i class="fas fa-form"></i> Guarantor's Consent Form</a></li>
				<li class="breadcrumb-item"><a href="#" class=" btn bg-gradient-danger text-white" data-toggle="modal" data-target="#Logo" id="#modalLong"><i class="fas fa-horse"></i> Change Logo</a></li>
            </ol>
          </div>
		
		<?php
		//getiing existing db settings...
        $swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM settings");
    	$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
    	if($swiftbank_num>0)
    	{
    	foreach($swiftbank_ret as $swiftbank_ret)
    	{	?>
          <div class="row">
            <!-- System info -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
				<form action="" method="post">
                <div class="card-body">
                  <div class="row">
				  <input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['id'];?>" class="form-control form-control-lg" name="swiftbank_id" hidden required>
                    <div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Website Title</label>
                         <input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['title'];?>" class="form-control form-control-lg" name="swiftbank_title" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Footnote</label>
						<input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['footer'];?>" class="form-control form-control-lg" name="swiftbank_footer" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Currency</label>
                          <input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['currency'];?>"class="form-control form-control-lg" name="swiftbank_currency" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Savings Interest</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['savingsInterest'];?>" class="form-control form-control-lg" name="swiftbank_savingsInterest" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Minimum Account Balance</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['minbal'];?>" class="form-control form-control-lg" name="swiftbank_minbal" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Minimum Withdrawal Amount</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['minwit'];?>" class="form-control form-control-lg" name="swiftbank_minwit" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">SMS Fee</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['smsfee'];?>" class="form-control form-control-lg" name="swiftbank_smsfee" required>
                        </div>
                      </div>
                    </div>
					<div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Loan Application Fee</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['loanfee'];?>" class="form-control form-control-lg" name="swiftbank_loanfee" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Fund Transfer Fee</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['fundtransfer'];?>" class="form-control form-control-lg" name="swiftbank_fundtransfer" required>
                        </div>
                      </div>
                    </div>
					<div class="col-lg-6 mb-4">
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Withdrawal Fee</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['transfee'];?>" class="form-control form-control-lg" name="swiftbank_transfee" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4" hidden>
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">User Self Photo Update</label>
                          <select name="swiftbank_pupdate" class="form-control" required>
							<option value="<?php echo $swiftbank_ret['pupdate'];?>" selected="selected">Select</option>
                            <option value="#photoupload">Yes</option>
                            <option value="#photoupload2">No</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4" hidden>
                      <div class="card">
                        <div class="card-body">
						<label for="inputLarge" class="col-form-label">Maximum Account Domancy Period in Days</label>
                          <input id="inputLarge" type="number" value="<?php echo $swiftbank_ret['domancy'];?>" class="form-control form-control-lg" name="swiftbank_domancy" required>
                        </div>
                      </div>
                    </div>
					<div class="col-lg-12 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <button class="btn btn-danger  btn-space float-right" name="swiftbank_sitesettings" type="submit"><i class="fas fa-check"></i> Save Settings</button>
                        </div>
                      </div>
                    </div>
					</form>
				</div>
                  </div>
                </div>
              </div>
            </div>
		<?php $cnt=($cnt ?? 0)+1; }} ?>
          </div>
          <!--end system info-->
		  
		  <!-- Consent form... -->
          <div class="modal fade" id="gConsForm" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle"><i class="fas fa-user"></i> Guarantor's Consent Form</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body text-center">
					<form action="" method="post" enctype="multipart/form-data">
					<img src="../uploads/<?php echo $swiftbank_ret['gform']; ?>" width="100%" id="cphoto">
					<br><br>
					<input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['id'];?>" class="form-control form-control-lg" name="swiftbank_id" hidden required>
					<div class='input-group mb-3'>
					<label class="btn btn-light btn-block"><i class="fas fa-folder-open"></i> Browse
					<input type="file" class="form-control" name="gform" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" required hidden>
					</label>
					</div>
					<button type="submit" class="btn btn-light" name="swiftbank_gforms"><i class="fas fa-upload"></i> Update</button>
					</form>
				</div>
              </div>
            </div>
          </div>
		  <!-- System logo... -->
          <div class="modal fade" id="Logo" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle"><i class="fas fa-user"></i>System Logo</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body text-center">
					<form action="" method="post" enctype="multipart/form-data">
					<img src="../uploads/<?php echo $swiftbank_ret['file']; ?>" width="20%" id="cphoto">
					<br><br>
					<input id="inputLarge" type="text" value="<?php echo $swiftbank_ret['id'];?>" class="form-control form-control-lg" name="swiftbank_id" hidden required>
					<div class='input-group mb-3'>
					<label class="btn btn-light btn-block"><i class="fas fa-folder-open"></i> Browse
					<input type="file" class="form-control" name="file" accept=".jpg,.jpeg,.png,.gif,.webp" required hidden>
					</label>
					</div>
					<button type="submit" class="btn btn-light" name="swiftbank_logo"><i class="fas fa-upload"></i> Update</button>
					</form>
				</div>
              </div>
            </div>
          </div>
        <!---Container-->
		</div>
     <?php include('footer.php'); ?>