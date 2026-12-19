<?php
include ('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1' || ($_SESSION['swiftbank_accmsg'] ?? '') == 'Yes');
date_default_timezone_set('Africa/Nairobi');
if(isset($_POST['swiftbank_savesett'])){
	$id = swift_clean($_POST['swiftbank_id']);
	$susername = swift_clean($_POST['swiftbank_susername']);
	$sapi = swift_clean($_POST['swiftbank_sapi']);
	$swiftbank_smsg = mysqli_query($swiftbank_con,"UPDATE settings SET susername='$susername', sapi='$sapi' WHERE id='$id'");
	if($swiftbank_smsg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Settings saved successfully!";
	}
} 
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h6 class="h3 mb-0 text-gray-800"><i class='fas fa-globe'></i> SMS Settings...</h6>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-arrow-left"></i> Back</a></li>
				  </ol>
          </div>
		  
          <!-- Row -->
            <div class="row">
            <!-- Message -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
				  <!----- sms path ----->
				  <form action="" method="post">
					<div class="subject">
                        <div class='input-group mb-3'>
						<input class="form-control" type="text" name="swiftbank_id" value="<?php echo $swiftbank_sysid; ?>" hidden>
                        <input class="form-control" type="text" name="swiftbank_susername" value="<?php echo $swiftbank_susername; ?>" placeholder="Gateway Username">
						<input class="form-control" type="text" name="swiftbank_sapi" value="<?php echo $swiftbank_sapi; ?>" placeholder="Gateway API">
                        </div>
                    <div class="email editor">
                        <div class="email action-send">
                            <div class="col-md-12 ">
                                <div class="form-group">
                                    <button class="btn btn-success btn-space float-right" name="swiftbank_savesett" type="submit"><i class="fas fa-check"></i> Save</button>
                                </div>
								</form>
                            </div>
                        </div>
                    </div>
                </div>
				</div>
				<!---- end message ----->	
					
                </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->

        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>