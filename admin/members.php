<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
if(isset($_GET['url'])){
$swift_msg = $_GET['url'];
$swiftbank_useralert = mysqli_query($swiftbank_con,"UPDATE otification SET status='0' WHERE type='Nu'");//Updatng status as read...
if($swiftbank_useralert){
	echo '<script>window.location="customers"</script>';
	}
}
//deleting user...
if(isset($_GET['delete'])){
	$id = $_GET['delete'];
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM users WHERE id=$id") or die($mysqli->error);
if($swiftbank_msg){
	 $swiftbank_dog_ = true;
	 $swiftbank_alert_ = 'User has been deleted';
	 echo '<script>window.location="customers"</script>';
	}
}
//suspending user account...
if(isset($_GET['suspend'])){
	$id = $_GET['suspend'];
	$spd = 'susp1';
$swiftbank_msg=mysqli_query($swiftbank_con, "UPDATE users SET spd='$spd' WHERE id=$id") or die($mysqli->error);
if($swiftbank_msg){
	 $swiftbank_dog_ = true;
	 $swiftbank_alert_ = 'User has been suspended';
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Members</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('Members.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
              <li class="breadcrumb-item"><a href="adduser" class="btn bg-gradient-success text-white btn-sm"><i class="fas fa-plus-circle"></i> Register New</a></li>
			  <li class="breadcrumb-item"><a href="suspendedAccounts" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-ban"></i> Suspended</a></li>
            </ol>
          </div>
		<!--- alert info --->
		<!--<?php if($swiftbank_dog_ == true): ?>-->
		<div class="alert alert-secondary alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>
          <!-- Row -->
          <div class="row">
            <!-- Customers DataTable starts -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Acc. No.</th>
                        <th>Acc. Officer</th>
                        <th>Phone</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Acc. No.</th>
                        <th>Acc. Officer</th>
                        <th>Phone</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					$ufname = $_SESSION['swiftbank_fname'];
					$ulname = $_SESSION['swiftbank_lname'];
					$swiftbank_accuser = "$ufname ' '$ulname";
					if($swiftbank_auth == '1'){
					$swiftbank_query = "SELECT * FROM users WHERE spd!='susp1' ORDER BY id DESC";
				
					}else{
						$swiftbank_query = "SELECT * FROM users WHERE accofficer='$swiftbank_accuser' AND spd!='susp1' ORDER BY id DESC";
					
					}
					$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
					while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
						$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
						$swiftbank_contact = htmlspecialchars($swiftbank_row['contact'], ENT_QUOTES, 'UTF-8');
						$swiftbank_email = htmlspecialchars($swiftbank_row['email'], ENT_QUOTES, 'UTF-8');
						$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
						$swiftbank_veriphone = htmlspecialchars($swiftbank_row['veriphone'], ENT_QUOTES, 'UTF-8');
						$swiftbank_mv = '';
						if($swiftbank_file<=0){
							$swiftbank_file = 'user.jpg';
							}
							if($swiftbank_contact<=0){
							$swiftbank_contact = '000 000 0000';
							}
							if($swiftbank_accofficer==''){
							$swiftbank_accofficer = 'Nil';
							}
							if($swiftbank_veriphone!=''){
								$swiftbank_mv = "<i class='fas fa-check text-success' data-toggle='tooltip' data-placement='top' title='Verified'></i>";
							}else{
								$swiftbank_mv = "<i class='fas fa-exclamation-triangle text-warning' data-toggle='tooltip' data-placement='top' title='Unverified'></i>";
							}
						  echo "<tr>";
							echo "<td><img style='height:45px; width:40px; border-radius:7px;' src='../uploads/".$swiftbank_file."'></td>";
							echo "<td>".$swiftbank_fname." ".$swiftbank_lname."</td>";
							echo "<td>".$swiftbank_accno."</td>";
							echo "<td>".$swiftbank_accofficer."</td>";
							echo "<td>".$swiftbank_contact." ".$swiftbank_mv."</td>";
							echo "<td>
							<div class='dropdown no-arrow'>
									<a class='dropdown-toggle bg-gradient-light' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown'
									  aria-haspopup='true' aria-expanded='false'>
									  <i class='fas fa-ellipsis-v fa-sm fa-fw text-white'></i>
									</a>
									<div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
									  aria-labelledby='dropdownMenuLink'>
									  <a class='dropdown-item' href='cprofile?v=".$swiftbank_accno."'>User profile <i class='fas fa-chevron-right'></i></a>
									  <a class='dropdown-item' href='#' data-toggle='modal' data-target='#Sus".$swiftbank_id."' id='#modalLong'><i class='fas fa-ban'></i> Suspend user</a>
									  <a class='dropdown-item' href='#' data-toggle='modal' data-target='#Del".$swiftbank_id."' id='#modalLong'><i class='fas fa-trash'></i> Delete account</a>
									</div>
								  </div>
								</div>
							  </div>
							  
							  <div class='modal fade' id='Del".$swiftbank_id."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
									<div class='modal-dialog' role='document'>
										<div class='modal-content'>
											<div class='modal-header bg-gradient-secondary text-white'>
											<h5 class='modal-title' id='exampleModalLongTitle'>Confirm delete</h5>
											<button type='button' class='close' data-dismiss='modal' aria-label='Close'>
											<span aria-hidden='true'>&times;</span>
											</button>
											</div>
											<div class='modal-body'>
											<p class='text-center text-danger'>Delete user: ".$swiftbank_fname." ".$swiftbank_lname."?</p>
											<a class='btn btn-danger btn-sm float-right' href='customers?delete=".$swiftbank_id."'>Delete</a>
										</div>
									</div>
								</div>
							</div>
							<div class='modal fade' id='Sus".$swiftbank_id."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
									<div class='modal-dialog' role='document'>
										<div class='modal-content'>
											<div class='modal-header bg-gradient-secondary text-white'>
											<h5 class='modal-title' id='exampleModalLongTitle'>Confirm Suspension</h5>
											<button type='button' class='close' data-dismiss='modal' aria-label='Close'>
											<span aria-hidden='true'>&times;</span>
											</button>
											</div>
											<div class='modal-body'>
											<p class='text-center text-danger'>Suspend user: ".$swiftbank_fname." ".$swiftbank_lname."?</p>
											<a class='btn btn-danger btn-sm float-right' href='customers?suspend=".$swiftbank_id."'>Suspend</a>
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
          <!--Row-->

        </div>
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>