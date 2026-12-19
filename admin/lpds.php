<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_add_lpds'])){//adding loan product...
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	if($swiftbank_lpdsmethod == 'Declining'){
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsname = filter_var($_POST['swiftbank_lpdsname'], FILTER_SANITIZE_STRING);
	$swiftbank_sdescription = filter_var($_POST['swiftbank_sdescription'], FILTER_SANITIZE_STRING);
	$swiftbank_limit = filter_var($_POST['swiftbank_limit'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsint = filter_var($_POST['swiftbank_lpdsint']*12, FILTER_SANITIZE_STRING);
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', '../uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_lpdsresult = mysqli_query($swiftbank_con,"INSERT INTO loanpds(swiftbank_lpdsname,swiftbank_sdescription,swiftbank_limit,swiftbank_lpdsint,swiftbank_lpdsmethod,file) VALUES('$swiftbank_lpdsname','$swiftbank_sdescription','$swiftbank_limit','$swiftbank_lpdsint','$swiftbank_lpdsmethod','$file')");
	if($swiftbank_lpdsresult){
		$alert = '';
	}
	}
	else{
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsname = filter_var($_POST['swiftbank_lpdsname'], FILTER_SANITIZE_STRING);
	$swiftbank_sdescription = filter_var($_POST['swiftbank_sdescription'], FILTER_SANITIZE_STRING);
	$swiftbank_limit = filter_var($_POST['swiftbank_limit'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsint = filter_var($_POST['swiftbank_lpdsint']*17.826, FILTER_SANITIZE_STRING);
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', '../uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_lpdsresult = mysqli_query($swiftbank_con,"INSERT INTO loanpds(swiftbank_lpdsname,swiftbank_sdescription,swiftbank_limit,swiftbank_lpdsint,swiftbank_lpdsmethod,file) VALUES('$swiftbank_lpdsname','$swiftbank_sdescription','$swiftbank_limit','$swiftbank_lpdsint','$swiftbank_lpdsmethod','$file')");
	if($swiftbank_lpdsresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Added successfully';
	}
	}	
}
//updating loan products...
if(isset($_POST['swiftbank_update_lpds'])){
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	if($swiftbank_lpdsmethod == 'Declining'){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsname = filter_var($_POST['swiftbank_lpdsname'], FILTER_SANITIZE_STRING);
	$swiftbank_sdescription = filter_var($_POST['swiftbank_sdescription'], FILTER_SANITIZE_STRING);
	$swiftbank_limit = filter_var($_POST['swiftbank_limit'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsint = filter_var($_POST['swiftbank_lpdsint']*12, FILTER_SANITIZE_STRING);
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	$swiftbank_udateresult = mysqli_query($swiftbank_con,"UPDATE loanpds SET swiftbank_lpdsname='$swiftbank_lpdsname', swiftbank_sdescription='$swiftbank_sdescription', swiftbank_limit='$swiftbank_limit', swiftbank_lpdsint='$swiftbank_lpdsint', swiftbank_lpdsmethod='$swiftbank_lpdsmethod' WHERE id='$id'");
	if($swiftbank_updateresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Update successful';
	}
	}
	else{
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsname = filter_var($_POST['swiftbank_lpdsname'], FILTER_SANITIZE_STRING);
	$swiftbank_sdescription = filter_var($_POST['swiftbank_sdescription'], FILTER_SANITIZE_STRING);
	$swiftbank_limit = filter_var($_POST['swiftbank_limit'], FILTER_SANITIZE_STRING);
	$swiftbank_lpdsint = filter_var($_POST['swiftbank_lpdsint']*17.826, FILTER_SANITIZE_STRING);
	$swiftbank_lpdsmethod = filter_var($_POST['swiftbank_lpdsmethod'], FILTER_SANITIZE_STRING);
	$swiftbank_udateresult = mysqli_query($swiftbank_con,"UPDATE loanpds SET swiftbank_lpdsname='$swiftbank_lpdsname', swiftbank_sdescription='$swiftbank_sdescription', swiftbank_limit='$swiftbank_limit', swiftbank_lpdsint='$swiftbank_lpdsint', swiftbank_lpdsmethod='$swiftbank_lpdsmethod' WHERE id='$id'");
	if($swiftbank_updateresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Update successful';
	}
	}
}
	//deleting product...
if(isset($_GET['del'])){
		$swift_del= $_GET['del'];
		$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM loanpds WHERE id=$swift_del");
		if($swiftbank_delrow){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Deleted successfully';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Loan Products</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#addLpds" id="#modalLong"><i class="fas fa-plus-square"></i> Add New</a></li>
				  </ol>
          </div>

          <!-- Row -->
            <div class="row">
            <!-- Manage staff -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Product Name</th>
						<th>Limit</th>
                        <th>Interest Rate</th>
                        <th>Calculation Method</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Product Name</th>
						<th>Limit</th>
                        <th>Interest Rate</th>
                        <th>Calculation Method</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_lpdsquery = "SELECT * FROM loanpds";
					$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
					while($swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdsresults)){
						$swiftbank_lpdspid = htmlspecialchars($swiftbank_lpdsrow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lpdsname = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lpdsdescription = htmlspecialchars($swiftbank_lpdsrow['swiftbank_sdescription'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lpdslimit = htmlspecialchars($swiftbank_lpdsrow['swiftbank_limit'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lpdsint = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsint'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lpdsmethod = htmlspecialchars($swiftbank_lpdsrow['swiftbank_lpdsmethod'], ENT_QUOTES, 'UTF-8');
						if($swiftbank_lpdsmethod == 'Declining'){
							$swiftbank_lpdsint = $swiftbank_lpdsint/12;
						}else{
							$swiftbank_lpdsint = $swiftbank_lpdsint/17.826;
						}
						 echo "<tr>";
							echo "<td>".$swiftbank_lpdsname."</td>";
							echo "<td>".$swiftbank_lpdslimit."</td>";
							echo "<td>".$swiftbank_lpdsint."%</td>";
							echo "<td>".$swiftbank_lpdsmethod."</td>";
							echo "<td>
								  <a class='btn bg-gradient-info text-white btn-sm' href='edlpds?elpds=".$swiftbank_lpdspid."'>Edit</a>
								  <a class='btn bg-gradient-danger text-white btn-sm href='' data-toggle='modal' data-target='#m".$swiftbank_lpdspid."' id='#modalLong'><i class='fas fa-trash'></i></a>
								</div>
							  </div>
							</td>
							<!-- confirmaton -->
							  <div class='modal fade' id='m".$swiftbank_lpdspid."' tabindex='-1' role='dialog'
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
									Delete '".$swiftbank_lpdsname."?'<br>
									<a href='lpds?del=".$swiftbank_lpdspid."' class='btn btn-danger float-right btn-sm'>Delete</a>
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
		
		 <!-- Adding Loan Product... -->
          <div class="modal fade" id="addLpds" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Loan Product</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post" enctype="multipart/form-data">
				 <input type="text" name="swiftbank_lpdsname" class="form-control" id="validationCustom03" placeholder="Product Name" required>
				 <br>
				 <textarea type="text" rows="4" name="swiftbank_sdescription" class="form-control" id="validationCustom03" placeholder="Short Description" required></textarea>
				 <br>
				 <input type="number" name="swiftbank_limit" class="form-control" id="validationCustom03" placeholder="Request Limit" required>
				 <br>
				 <div class="input-group mb-3">
						<div class="input-group-prepend"><span class="input-group-text">  </span></div>
						<input type="number" step="any" name="swiftbank_lpdsint" class="form-control" id="validationCustom03" placeholder="Interest Rate" required>
						<div class="input-group-append"><span class="input-group-text">%</span></div>
						</div>
					<div class="form-group">
                    <select name="swiftbank_lpdsmethod" required class="form-control">
                        <option disabled="disabled" selected="selected">Interest Method</option>
                         <option>Declining</option>
                        <option>Flat Rate</option>
                       </select>
                    </div>
					<label class="btn btn-dark float-right">Browse Thumbnail
					<input type="file" name="file" accept="image/jpeg, image/png, image/gif" hidden required>
					</label>
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_lpds" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end loan product --->
		  
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>