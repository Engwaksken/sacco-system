<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_addstate'])){//adding state...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$statename = filter_var($_POST['swiftbank_statename'], FILTER_SANITIZE_STRING);
	$lineorder = filter_var($_POST['swiftbank_lineorder'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$msg = mysqli_query($swiftbank_con,"INSERT INTO states(statename,lineorder,posting_date) values('$statename','$lineorder','$a')");
	if($msg)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = "Saved successfully!";
	}
}
	//deleting product...
if(isset($_GET['del'])){
	$swift_del= $_GET['del'];
	$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM states WHERE id=$swift_del");
if($swiftbank_delrow){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = "Delete succeeded!";
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage States</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#addState" id="#modalLong"><i class="fas fa-plus-square"></i> Add New</a></li>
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
                        <th>State Name</th>
                        <th>Order</th>
						<th><span class="float-right">Action</span></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>State Name</th>
                        <th>Order</th>
						<th><span class="float-right">Action</span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_statequery = "SELECT * FROM states";
					$swiftbank_stateresults = mysqli_query($swiftbank_con,$swiftbank_statequery);
					while($swiftbank_staterow = mysqli_fetch_array($swiftbank_stateresults)){
						$swiftbank_stateid = htmlspecialchars($swiftbank_staterow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_statename = htmlspecialchars($swiftbank_staterow['statename'], ENT_QUOTES, 'UTF-8');
						$swiftbank_order = htmlspecialchars($swiftbank_staterow['lineorder'], ENT_QUOTES, 'UTF-8');
						 echo "<tr>";
							echo "<td>".$swiftbank_statename."</td>";
							echo "<td>".$swiftbank_order."</td>";
							echo "<td>
							<span class='float-right'>
								  <a class='btn bg-gradient-danger text-white btn-sm' href='?del=".$swiftbank_stateid."'><i class='fas fa-trash'></i></a>
								</span>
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