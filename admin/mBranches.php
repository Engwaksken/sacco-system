<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_add_branch'])){
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$branchname = filter_var($_POST['swiftbank_branchname'], FILTER_SANITIZE_STRING);
	$branchcode = filter_var($_POST['swiftbank_branchcode'], FILTER_SANITIZE_STRING);
	$location = filter_var($_POST['swiftbank_location'], FILTER_SANITIZE_STRING);
	$branchmanager = filter_var($_POST['swiftbank_branchmanager'], FILTER_SANITIZE_STRING);
	$swiftbank_branchresult = mysqli_query($swiftbank_con,"INSERT INTO brancches(branchname,branchcode,location,branchmanager) VALUES('$branchname','$branchcode','$location','$branchmanager')");
	if($swiftbank_branchresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Created Successfully';
	}
}
if(isset($_POST['swiftbank_update_branch'])){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$branchname = filter_var($_POST['swiftbank_branchname'], FILTER_SANITIZE_STRING);
	$branchcode = filter_var($_POST['swiftbank_branchcode'], FILTER_SANITIZE_STRING);
	$location = filter_var($_POST['swiftbank_location'], FILTER_SANITIZE_STRING);
	$branchmanager = filter_var($_POST['swiftbank_branchmanager'], FILTER_SANITIZE_STRING);
	$swiftbank_udateresult = mysqli_query($swiftbank_con,"UPDATE brancches SET branchname='$branchname', branchcode='$branchcode', location='$location', branchmanager='$branchmanager' WHERE id='$id'");
	if($swiftbank_updateresult){
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Successful';
	}
}
if(isset($_GET['del'])){
$swift_del= $_GET['del'];
$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM brancches WHERE id=$swift_del");
if($swiftbank_delrow){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deleted';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Branches</h1>
            <ol class="breadcrumb">
              <div class="btn-group mb-1">
                    <button class="btn bg-gradient-danger text-white btn-lg" type="button" href="#" data-toggle="modal" data-target="#addExpense">
                      <i class="fas fa-plus-circle"></i> Add New
                    </button>
                  </div>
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
                        <th>Name</th>
                        <th>Code</th>
                        <th>Location</th>
                        <th>Manager</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Location</th>
                        <th>Manager</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_expquery = "SELECT * FROM brancches";
					$swiftbank_branchresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_brarow = mysqli_fetch_array($swiftbank_branchresults)){
						$swiftbank_id = $swiftbank_brarow['id'];
						$swiftbank_branchname = $swiftbank_brarow['branchname'];
						$swiftbank_branchcode = $swiftbank_brarow['branchcode'];
						$swiftbank_location = $swiftbank_brarow['location'];
						$swiftbank_branchmanager = $swiftbank_brarow['branchmanager'];
						 echo "<tr>";
							echo "<td>".$swiftbank_branchname."</td>";
							echo "<td>".$swiftbank_branchcode."</td>";
							echo "<td>".$swiftbank_location."</td>";
							echo "<td>".$swiftbank_branchmanager."</td>";
							echo "<td>
								  <a class='btn bg-gradient-info text-white btn-sm' href='eBranch?eb=".$swiftbank_id."'>Edit</a>
								  <a class='btn bg-gradient-danger text-white btn-sm' href='mBranches?del=".$swiftbank_id."'><i class='fas fa-trash'></i></a>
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
					<div class='input-group mb-3'>
						<input class='form-control' name="swiftbank_branchname" placeholder="Branch Name" required>
						<input class='form-control' name="swiftbank_branchcode" placeholder="Branch Code" required>
					</div>
                        <input type="text" name="swiftbank_location" class="form-control" id="validationCustom03" placeholder="Location" required>
                    <br>
					<div class="form-group">
                        <select name="swiftbank_branchmanager" class="form-control" required>
						<option disabled="disabled" selected="selected">Branch Manager</option>
						<?php 
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM employees");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ret as $swiftbank_ret)
						{	?>
                        <option><?php echo $swiftbank_ret['fname']; ?> <?php echo $swiftbank_ret['lname']; ?></option>
                        <?php $cnt=($cnt ?? 0)+1; }} ?>
                        </select>
                    </div>
                    <br>
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_add_branch" type="submit"><i class="fas fa-check-circle"></i> Finish & Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end expenses form --->
		 
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>