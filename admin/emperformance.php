<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_thisday ??= null;
date_default_timezone_set('Africa/Lagos');
if($_SESSION['swiftbank_genrep']!='Yes'){
	echo '<script>window.location="dashboard";</script>';
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Performance Statistics</h1>
            <ol class="breadcrumb">
              <li hidden class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-sm" data-toggle="modal" data-target="#browseArchive" id="#modalLong"><i class="fas fa-history"></i> Browse Archive</a></li>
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
				  <div class="card-body border-top">
				  <?php if($swiftbank_thisday == false): ?>
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">THIS MONTH</h6>
                </div>
                  <table class="table align-items-center table-flush table-striped">
                    <thead class="thead-light">
                      <tr>
                        <th>Employee</th>
                        <th>Customers</th>
						<th>Active Savings</th>
                        <th>Borrowers</th>
                        <th>Repayments</span></th>
                      </tr>
                    </thead>
                    <tbody>
					<?php 
					$ret= mysqli_query($swiftbank_con,"SELECT * FROM employees WHERE staffid!='1'");
					$num=mysqli_fetch_array($ret);
					if($num>0)
					{
					foreach($ret as $ret)
					{	
					$swiftbank_fn = $ret['fname'];
					$swiftbank_ln = $ret['lname'];
					$swiftbank_emp = "$swiftbank_fn ' '$swiftbank_ln";
					?>
					<tr>
						<td><?php echo $ret['fname']; ?> <?php echo $ret['lname']; ?></td>
						<td>
						<?php
						$swiftbank_staff = $swiftbank_emp;
						$swiftbank_result = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE accofficer='$swiftbank_staff'");
						$swiftbank_users = $swiftbank_result->fetch_row();
						echo ' ', $swiftbank_users[0];
						?>
						</td>
						<td>
						<?php
						$swiftbank_staff = $swiftbank_emp;
						$swiftbank_save = mysqli_query($swiftbank_con,"SELECT COUNT(DISTINCT(user)) AS user FROM `transactions` WHERE depositeAmount>'0' AND accofficer='$swiftbank_staff'");
						$swiftbank_activesave = $swiftbank_save->fetch_row();
						echo ' ', $swiftbank_activesave[0];
						?>
						</td>
						<td>
						<?php
						$swiftbank_staff = $swiftbank_emp;
						$swiftbank_borr = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE accofficer='$swiftbank_staff'");
						$swiftbank_borrowers = $swiftbank_borr->fetch_row();
						echo ' ', $swiftbank_borrowers[0];
						?>
						</td>
						<td>
						<?php
						$swiftbank_staff = $swiftbank_emp;
						$swiftbank_repay = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `payment` WHERE accofficer='$swiftbank_staff'");
						$swiftbank_repays = $swiftbank_repay->fetch_row();
						echo ' ', $swiftbank_repays[0];
						?>
						</td>
						</tr>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
					 </tbody>
                  </table>
				  
				  <br>
				  <?php else: ?>

				  <?php endif; ?>
				  </div>
                </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->

        </div>
		
		<!---- archive form ---->
          <div class="modal fade" id="browseArchive" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">BROWSE BY DATE</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
                <div class="input-group mb-3">
                <div class="input-group-prepend"><span class="input-group-text">  </span></div>
				<input type="text" class="form-control" name="swiftbank_from" placeholder="From" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" required>
				<input type="text" class="form-control" name="swiftbank_to" placeholder="To" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" required>
				<div class="input-group-append"><span class="input-group-text"></span></div>
				</div>
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_search_archive" type="submit"><i class="fas fa-check-circle"></i> Generate</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end archive form ---->
		  
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>