<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
if(isset($_POST['swiftbank_add_savingspro'])){//adding savings package...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$packagen = filter_var($_POST['swiftbank_packagen'], FILTER_SANITIZE_STRING);
	$pdescription = filter_var($_POST['swiftbank_pdescription'], FILTER_SANITIZE_STRING);
	$pinterest = filter_var($_POST['swiftbank_pinterest'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsresult = mysqli_query($swiftbank_con,"INSERT INTO savingspro(packagen,pdescription,pinterest) VALUES('$packagen','$pdescription','$pinterest')");
	if($swiftbank_lpdsresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Added successfully';
	}
	}
	if(isset($_POST['swiftbank_ed_savingspro'])){//editing savings package...
	$id = filter_var($_POST['swiftbank_pid'], FILTER_SANITIZE_STRING);
	$opkg = filter_var($_POST['swiftbank_opkg'], FILTER_SANITIZE_STRING);
	$packagen = filter_var($_POST['swiftbank_packagens'], FILTER_SANITIZE_STRING);
	$pdescription = filter_var($_POST['swiftbank_pdescriptions'], FILTER_SANITIZE_STRING);
	$pinterest = filter_var($_POST['swiftbank_pinterests'], FILTER_SANITIZE_STRING);
	$swiftbank_spdsresult = mysqli_query($swiftbank_con,"UPDATE savingspro SET packagen='$packagen', pdescription='$pdescription', pinterest='$pinterest' WHERE id='$id'");
	$swiftbank_saccospdsresult = mysqli_query($swiftbank_con,"UPDATE sacco SET pkg='$packagen' WHERE pkg='$opkg'");
	$swiftbank_transspdsresult = mysqli_query($swiftbank_con,"UPDATE transactions SET savingspkgtype='$packagen' WHERE savingspkgtype='$opkg'");
	if($swiftbank_spdsresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Updated successfully';
	}
	}
	//deleting product...
if(isset($_GET['del'])){
		$swift_del= $_GET['del'];
		$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM savingspro WHERE id=$swift_del");
		if($swiftbank_delrow){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Success!';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Savings Packages</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#addLpds" id="#modalLong"><i class="fas fa-plus-square"></i> Add New</a></li>
				  </ol>
          </div>
		  
		  <!--- alert info --->
		 <!--- <?php if($swiftbank_dog_ == true): ?>  --->
		<div class="alert alert-light text-dark alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>

          <!-- Row -->
            <div class="row">
            <!-- Dropdown Basic with Color -->
                        <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Package Name</th>
						<th>Interest</th>
                        <th>Description</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Package Name</th>
						<th>Interest</th>
                        <th>Description</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_lpdsquery = "SELECT * FROM savingspro";
					$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
					while($swiftbank_prorow = mysqli_fetch_array($swiftbank_lpdsresults)){
						$swiftbank_proid = htmlspecialchars($swiftbank_prorow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_propackagen = htmlspecialchars($swiftbank_prorow['packagen'], ENT_QUOTES, 'UTF-8');
						$swiftbank_propdescription = $swiftbank_prorow['pdescription'];
						$swiftbank_propinterest = htmlspecialchars($swiftbank_prorow['pinterest'], ENT_QUOTES, 'UTF-8');
						
						 echo "<tr>";
							echo "<td>".$swiftbank_propackagen."</td>";
							echo "<td>".$swiftbank_propinterest."</td>";
							echo "<td class='col-lg-6'><p id='dic'>".$swiftbank_propdescription."</p></td>";
							echo "<td>
								  <a class='btn bg-gradient-info text-white btn-sm' href='' data-toggle='modal' data-target='#edsp".$swiftbank_proid."' id='#modalLong'><i class='fas fa-pen'></i></a>
								  <a class='btn bg-gradient-danger text-white btn-sm href='' data-toggle='modal' data-target='#m".$swiftbank_proid."' id='#modalLong'><i class='fas fa-trash'></i></a>
								</div>
							  </div>
							</td>
							<!-- Editing savings Product... -->
							  <div class='modal fade' id='edsp".$swiftbank_proid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-secondary text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Edit Package</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									 <form action='' method='post'>
									 <input type='text' name='swiftbank_pid' value='".$swiftbank_proid."' hidden required>
									 <input type='text' name='swiftbank_opkg' value='".$swiftbank_propackagen."' hidden>
									 <input type='text' name='swiftbank_packagens' value='".$swiftbank_propackagen."' class='form-control' id='validationCustom03' autocomplete='off' placeholder='Package Name' required>
									 <br>
									 <textarea type='text' rows='4' name='swiftbank_pdescriptions' class='form-control' id='validationCustom03' placeholder='Description and benefits' required>".$swiftbank_propdescription."</textarea>
									 <br>
									 <div class='input-group mb-3'>
											<div class='input-group-prepend'><span class='input-group-text'>  </span></div>
											<input type='number' step='any' name='swiftbank_pinterests' value='".$swiftbank_propinterest."' class='form-control' id='validationCustom03' placeholder='Any interest?'>
											<div class='input-group-append'><span class='input-group-text'>%</span></div>
											</div>
									 <button class='btn btn-secondary  btn-space btn-block' name='swiftbank_ed_savingspro' type='submit'><i class='fas fa-check-circle'></i> Update</button>
									</form>
									</div>
								  </div>
								</div>
							  </div>
							  <!--- end editing product --->
							<!-- confirm delete -->
							  <div class='modal fade' id='m".$swiftbank_proid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-info text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Confirm Delete</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									Sure to delete '".$swiftbank_propackagen."'?<br>
									<a href='savings_pro?del=".$swiftbank_proid."' class='btn btn-danger float-right btn-sm'>Delete</a>
									</div>
								  </div>
								</div>
							  </div>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
                </div>
                  </div>
                </div>
			
              </div>
            </div>

          </div>
          <!--Row-->

        </div>
		
		 <!-- Adding savings Product... -->
          <div class="modal fade" id="addLpds" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-secondary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Savings Package</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
				 <input type="text" name="swiftbank_packagen" class="form-control" id="validationCustom03" autocomplete="off" placeholder="Package Name" required>
				 <br>
				 <textarea type="text" rows="4" name="swiftbank_pdescription" class="form-control" id="validationCustom03" placeholder="Description, benefits and requirements" required></textarea>
				 <br>
				 <div class="input-group mb-3">
						<div class="input-group-prepend"><span class="input-group-text">  </span></div>
						<input type="number" step="any" name="swiftbank_pinterest" class="form-control" id="validationCustom03" placeholder="Any interest?">
						<div class="input-group-append"><span class="input-group-text">%</span></div>
						</div>
				 <button class="btn btn-secondary  btn-space btn-block" name="swiftbank_add_savingspro" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end savings product --->
		  
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>