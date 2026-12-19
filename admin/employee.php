<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
$swiftbank_prefcode = mt_rand();
//creating payslip...
if(isset($_POST['swiftbank_genpayslip'])){
$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
$payuser = filter_var($_POST['swiftbank_payuser'], FILTER_SANITIZE_STRING);
$bsal = filter_var($_POST['swiftbank_bsal'], FILTER_SANITIZE_STRING);
$deducted = filter_var($_POST['swiftbank_deduction'], FILTER_SANITIZE_STRING);
$commissioned = filter_var($_POST['swiftbank_commission'], FILTER_SANITIZE_STRING);
$pref = $swiftbank_prefcode;
$posting_date = date('Y-m-d');
$status = 'Unclaimed';
$swiftbank_pay_slips = mysqli_query($swiftbank_con,"INSERT INTO payrolls(payuser,bsal,deducted,commissioned,pref,posting_date,status) VALUES('$payuser','$bsal','$deducted','$commissioned','$pref','$posting_date','$status')");
if($swiftbank_pay_slips){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Created successfully';
	}
}
//deleting staff...
if(isset($_GET['delete'])){
	$id = $_GET['delete'];
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM employees WHERE id=$id") or die($mysqli->error);
if($swiftbank_msg){
	 $swiftbank_dog_ = true;
	 $swiftbank_alert_ = 'Staff has been deleted';
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Employees</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="nstaff" class="btn btn-secondary btn-sm"><i class="fas fa-plus-circle"></i> Add New</a></li>
            </ol>
          </div>
		<!--- alert info --->
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-success alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>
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
                        <th>Photo</th>
                        <th>Staff</th>
                        <th>Phone No.</th>
						<th>Email</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Photo</th>
                        <th>Customer</th>
                        <th>Phone No.</th>
						<th>Email</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_empquery = "SELECT * FROM employees WHERE staffid!='1'";
					$swiftbank_empresult = mysqli_query($swiftbank_con,$swiftbank_empquery);
					while($swiftbank_emprow = mysqli_fetch_array($swiftbank_empresult)){
						$swiftbank_empid = htmlspecialchars($swiftbank_emprow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empfname = htmlspecialchars($swiftbank_emprow['fname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_emplname = htmlspecialchars($swiftbank_emprow['lname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empposting_date = htmlspecialchars($swiftbank_emprow['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empphone = htmlspecialchars($swiftbank_emprow['phone'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empaddress = htmlspecialchars($swiftbank_emprow['address'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empemail = htmlspecialchars($swiftbank_emprow['email'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empqual = htmlspecialchars($swiftbank_emprow['qual'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empsalary = htmlspecialchars($swiftbank_emprow['salary'], ENT_QUOTES, 'UTF-8');
						$swiftbank_empfile = htmlspecialchars($swiftbank_emprow['file'], ENT_QUOTES, 'UTF-8');
						 echo "<tr>";
							echo "<td><img id='table-img' src='../uploads/".$swiftbank_empfile."'></td>";
							echo "<td>".$swiftbank_empfname." ".$swiftbank_emplname."</td>";
							echo "<td>".$swiftbank_empphone."</td>";
							echo "<td>".$swiftbank_empemail."</td>";
							echo "<td>
								  <div class='dropdown no-arrow'>
									<a class='dropdown-toggle bg-gradient-success' href='#' role='button' id='dropdownMenuLink' data-toggle='dropdown'
									  aria-haspopup='true' aria-expanded='false'>
									  <i class='fas fa-ellipsis-v fa-sm fa-fw text-white'></i>
									</a>
									<div class='dropdown-menu dropdown-menu-right shadow animated--fade-in'
									  aria-labelledby='dropdownMenuLink'>
									  <a class='dropdown-item' href='eprofile?vs=".$swiftbank_empid."'>Profile & Roles <i class='fas fa-chevron-right'></i></a>
									  <a class='dropdown-item' href='#' data-toggle='modal' data-target='#Emp".$swiftbank_empid."' id='#modalLong'>Issue Pay Slip <i class='fas fa-chevron-right'></i></a>
									  <a class='dropdown-item' href='#' data-toggle='modal' data-target='#Del".$swiftbank_empid."' id='#modalLong'>Delete <i class='fas fa-trash'></i></a>
									</div>
								  </div>
								</div>
							  </div>
							  <div class='modal fade' id='Emp".$swiftbank_empid."' tabindex='-1' role='dialog'
								aria-labelledby='exampleModalLongTitle' aria-hidden='true'>
									<div class='modal-dialog' role='document'>
										<div class='modal-content'>
											<div class='modal-header bg-gradient-primary text-white'>
											<h5 class='modal-title' id='exampleModalLongTitle'>Generate Payslip</h5>
											<button type='button' class='close' data-dismiss='modal' aria-label='Close'>
											<span aria-hidden='true'>&times;</span>
											</button>
											</div>
											<div class='modal-body'>
											<div class='col-lg-12 mb-4'> 
										  <div class='card bg-gradient-success text-light'>
											<div class='card-body'>
											<form action='' method='post'>
											  Basic Salary: 
											  <div class='text-light-50 small'><h2>".$swiftbank_syscurrency."".$swiftbank_empsalary."</h2></div>
											</div>
										  </div>
										</div>
										<div class='input-group mb-3'>
											<input type='text' class='form-control text-center' value='".$swiftbank_empfname." ".$swiftbank_emplname."' name='swiftbank_payuser' hidden required>
											<input type='number' class='form-control text-center' value='".$swiftbank_empsalary."' name='swiftbank_bsal' hidden required>
											<input type='number' class='form-control text-center' name='swiftbank_deduction' min='0' max='100000000' placeholder='Deductions' required>
											<input type='number' class='form-control text-center' name='swiftbank_commission' min='0' max='100000000' placeholder='Commission' required>
											</div>
											<input type='date' class='form-control text-center' name='swiftbank_payday' placeholder='Date' required>
											<div class='modal-footer'>
											<button type='submit' class='btn btn-success' name='swiftbank_genpayslip'>Generate >></button>
											<button class='btn btn-danger' type='button' data-dismiss='modal'>Close</button>
											</form>
											</div>
											</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class='modal fade' id='Del".$swiftbank_empid."' tabindex='-1' role='dialog'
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
											<p class='text-center text-danger'>Delete Staff: ".$swiftbank_empfname." ".$swiftbank_emplname."?</p>
											<a class='btn btn-danger btn-sm float-right' href='employee?delete=".$swiftbank_empid."'>Delete</a>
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
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>