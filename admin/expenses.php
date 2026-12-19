<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_add_expense'])){
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$category = filter_var($_POST['swiftbank_category'], FILTER_SANITIZE_STRING);
	$description = filter_var($_POST['swiftbank_description'], FILTER_SANITIZE_STRING);
	$amt = filter_var($_POST['swiftbank_amt'], FILTER_SANITIZE_STRING);
	$expense_date = filter_var($_POST['swiftbank_expense_date'], FILTER_SANITIZE_STRING);
	$swiftbank_expresult = mysqli_query($swiftbank_con,"INSERT INTO expenses(category,description,amt,expense_date) VALUES('$category','$description','$amt','$expense_date')");
	if($swiftbank_expresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Added Successfully';
	}
}
if(isset($_POST['swiftbank_update_expense'])){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$category = filter_var($_POST['swiftbank_category'], FILTER_SANITIZE_STRING);
	$description = filter_var($_POST['swiftbank_description'], FILTER_SANITIZE_STRING);
	$amt = filter_var($_POST['swiftbank_amt'], FILTER_SANITIZE_STRING);
	$expense_date = filter_var($_POST['swiftbank_expense_date'], FILTER_SANITIZE_STRING);
	$swiftbank_udateresult = mysqli_query($swiftbank_con,"UPDATE expenses SET category='$category', description='$description', amt='$amt', expense_date='$expense_date' WHERE id='$id'");
	if($swiftbank_updateresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Successful';
	}
}
if(isset($_GET['del'])){
$swift_del= $_GET['del'];
$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM expenses WHERE id=$swift_del");
if($swiftbank_delrow){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deleted';
}
}
//deleting all expenses...
if(isset($_POST['swiftbank_deletes'])){
$swiftbank_msg=mysqli_query($swiftbank_con, "DELETE FROM expenses WHERE id>='0'") or die($mysqli->error);
if($swiftbank_msg){
	 echo '<script>window.location="expenses";</script>';
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Expenses</h1>
            <ol class="breadcrumb">
              <div class="btn-group mb-1">
                    <button class="btn bg-gradient-danger text-white btn-sm dropdown-toggle" type="button" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-plus-circle"></i> Add New
                    </button>
                    <div class="dropdown-menu bg-gradient-danger">
                      <a class="dropdown-item" href="#" data-toggle="modal" data-target="#addExpense">Administrative</a>
                      <a class="dropdown-item" href="#" data-toggle="modal" data-target="#incomeTax">Income Tax</a>
                    </div>
                  </div>
				  <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-sm ml-2" data-toggle='modal' data-target='#deles' id='#modalLong'><i class="fas fa-trash"></i> Delete All</a></li>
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
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Date</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Date</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_expquery = "SELECT * FROM expenses WHERE category!='Income Tax'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expcategory."</td>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expamt."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td>
								  <a class='btn bg-gradient-info text-white btn-sm' href='edex?ee=".$swiftbank_expid."'>Edit</a>
								  <a class='btn bg-gradient-danger text-white btn-sm' href='expenses?del=".$swiftbank_expid."'><i class='fas fa-trash'></i></a>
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
		
		 <!-- Adding expenses... -->
          <div class="modal fade" id="addExpense" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Expense</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
					<div class="form-group">
                    <select name="swiftbank_category" required class="form-control">
                        <option disabled="disabled" selected="selected">Select Category</option>
                         <option>Office Supplies</option>
                        <option>Insurance</option>
						<option>Maintenance</option>
						<option>Depreciation</option>
						<option>Rent</option>
						<option>Advertising</option>
						<option>Salaries & Wages</option>
						<option>Utilities</option>
						<option>Travel</option>
                       </select>
                    </div>
					<br>
                        <input type="text" name="swiftbank_description" class="form-control" id="validationCustom03" placeholder="Description" required>
                    <br>
					    <input type="number" step="any" name="swiftbank_amt" class="form-control" id="validationCustom03" placeholder="Amount" required>
                    <br>
					<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_expense_date" >
					<br>
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_expense" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end expenses form --->
		  <!--- adding monthly income tax... --->
          <div class="modal fade" id="incomeTax" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Income Tax</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
					<div class="form-group">
                    <select name="swiftbank_category" required class="form-control">
                        <option selected="selected">Income Tax</option>
                       </select>
                    </div>
					<br>
                        <input type="text" name="swiftbank_description" class="form-control" id="validationCustom03" placeholder="Description" required>
						<br>
						<div class="input-group mb-3">
						<div class="input-group-prepend"><span class="input-group-text">  </span></div>
						<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="swiftbank_expense_date" >
						<input type="number" step="any" name="swiftbank_amt" class="form-control" id="validationCustom03" placeholder="Rate" required>
						<div class="input-group-append"><span class="input-group-text">%</span></div>
						</div>
					
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_expense" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
        <!---Container Fluid ends-->
      </div>
	  <!---- Confirm del ---->
		<div class='modal fade' id='deles' tabindex='-1' role='dialog'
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
							<form action='' method='post'>
							<p>This action will delete all expenses info from the begining of time. <span class='text-danger'>Sure to continue?</span></p>
							<button type='submit' name='swiftbank_deletes' class='btn btn-danger btn-sm float-right'>Delete</button>
						</form>
					</div>
				</div>
			</div>
		</div>
<?php include('footer.php'); ?>