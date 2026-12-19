<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_genable'])){//enable gateway...
	$id = filter_var($_POST['swiftbank_gid'], FILTER_SANITIZE_STRING);
	$status = '1';
	$msgate = mysqli_query($swiftbank_con,"UPDATE gatesways SET status='$status' WHERE id='$id'");
	if($msgate)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Saved successfully!";
	}
}
if(isset($_POST['swiftbank_gdisable'])){//disable gateway...
	$id = filter_var($_POST['swiftbank_gid'], FILTER_SANITIZE_STRING);
	$status = '0';
	$msgate = mysqli_query($swiftbank_con,"UPDATE gatesways SET status='$status' WHERE id='$id'");
	if($msgate)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Saved successfully!";
	}
}
if(isset($_POST['swiftbank_gsave'])){//settings...
	$pub_key = filter_var($_POST['swiftbank_pub_key'], FILTER_SANITIZE_STRING);
	$reg_email = filter_var($_POST['swiftbank_reg_email'], FILTER_SANITIZE_STRING);
	$msgates = mysqli_query($swiftbank_con,"UPDATE gatesways SET pub_key='$pub_key', reg_email='$reg_email' WHERE gway='Card (PayStack)'");
	if($msgates)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Saved successfully!";
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Payment Gateways</h1>
            <ol class="breadcrumb">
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
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>Gateway Name</th>
                        <th>Status</th>
						<th><span class="float-right">Action</span></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Gateway Name</th>
                        <th>Status</th>
						<th><span class="float-right">Action</span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_statequery = "SELECT * FROM gatesways";
					$swiftbank_gateresults = mysqli_query($swiftbank_con,$swiftbank_statequery);
					while($swiftbank_gaterow = mysqli_fetch_array($swiftbank_gateresults)){
						$swiftbank_gateid = htmlspecialchars($swiftbank_gaterow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gatename = htmlspecialchars($swiftbank_gaterow['gway'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gatestatus = htmlspecialchars($swiftbank_gaterow['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gatekey = htmlspecialchars($swiftbank_gaterow['pub_key'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gateemail = htmlspecialchars($swiftbank_gaterow['reg_email'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gatequery = "SELECT * FROM gatesways WHERE gway='Card (Paystack)'";
						$swiftbank_gateres = mysqli_query($swiftbank_con,$swiftbank_gatequery);
						while($swiftbank_gaterows = mysqli_fetch_array($swiftbank_gateres)){
						$swiftbank_gatekeys = htmlspecialchars($swiftbank_gaterows['pub_key'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gateemails = htmlspecialchars($swiftbank_gaterows['reg_email'], ENT_QUOTES, 'UTF-8');
						}
						$swiftbank_insider = '';
						$swiftbank_outsider = '';
						$swiftbank_apiname = 'hidden';
						if($swiftbank_gatestatus<='0'){
							$swiftbank_gatestatus = 'Disabled';
							$swiftbank_insider = 'hidden';
						}else{
							$swiftbank_gatestatus = 'Enabled';
							$swiftbank_outsider = 'hidden';
						}
						if($swiftbank_gatename == 'Card (PayStack)'){
							$swiftbank_apiname = '';
						}
						 echo "<tr>";
							echo "<td>".$swiftbank_gatename."</td>";
							echo "<td>".$swiftbank_gatestatus."</td>";
							echo "<td>
							<span class='float-right'>
							<form action='' method='post'>
							<input type='text' name='swiftbank_gid' value='".$swiftbank_gateid."' required hidden>
							<button type='submit' name='swiftbank_genable' class='btn bg-gradient-success text-white btn-sm' data-toggle='tooltip' data-placement='top' title='Enable' ".$swiftbank_outsider."><i class='fas fa-check'></i></button>
							<button type='submit' name='swiftbank_gdisable' class='btn bg-gradient-danger text-white btn-sm' data-toggle='tooltip' data-placement='top' title='Disable' ".$swiftbank_insider."><i class='fas fa-times'></i></button>
							<a href='#' class='btn btn-sm text-light bg-gradient-info' data-toggle='modal' data-target='#card' id='#modalLong' ".$swiftbank_apiname."><i class='fas fa-cog'></i></a>
							</form>
							</span>
							<div class='modal fade' id='card' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
								<div class='modal-dialog' role='document'>
								  <div class='modal-content'>
									<div class='modal-header bg-gradient-info text-white'>
									  <h5 class='modal-title' id='exampleModalLongTitle'>Settings</h5>
									  <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
										<span aria-hidden='true'>&times;</span>
									  </button>
									</div>
									<div class='modal-body'>
									<form action='' method='post'>
									<label>Public Key: 
									<input type='text' name='swiftbank_pub_key' value='".$swiftbank_gatekeys."' class='form-control' required>
									</label>
									<label>Username: 
									<input type='text' name='swiftbank_reg_email' value='".$swiftbank_gateemails."' class='form-control' required>
									</label>
									<br>
									<button type='submit' name='swiftbank_gsave' class='btn bg-gradient-success text-white btn-sm' data-toggle='tooltip' data-placement='top' title='Enable'><i class='fas fa-check'></i> Save</button>
									</form>
									</div>
								  </div>
								</div>
							  </div>
							</td>";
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
		
		 <!-- Adding state... -->
          <div class="modal fade" id="addState" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add State</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
				 <div class="form-group">
                 <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_statename" autocomplete="off" placeholder="State Name" required>
                 </div>
									
				<div class="form-group">
                <input id="inputLarge" type="number" class="form-control form-control-lg" name="swiftbank_lineorder" placeholder="Order by" required>
                </div>
					
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_addstate" type="submit"><i class="fas fa-check-circle"></i> Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end add state--->
		
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>