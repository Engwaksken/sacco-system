<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_addbank'])){//adding bank...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$bnk_name =filter_var($_POST['swiftbank_bank_name'], FILTER_SANITIZE_STRING);
	$lineorder = filter_var($_POST['swiftbank_lineorder'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$msgs = mysqli_query($swiftbank_con,"INSERT INTO banks(bnk_name,lineorder,posting_date) values('$bnk_name','$lineorder','$a')");
	if($msgs)
	{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Added successfully';
	}
}
	//deleting product...
if(isset($_GET['del'])){
	$swift_del= $_GET['del'];
	$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM banks WHERE id=$swift_del");
	if($swiftbank_delrow){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deleted successfully';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Banks</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#addBank" id="#modalLong"><i class="fas fa-plus-square"></i> Add New</a></li>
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
                        <th>Bank Name</th>
                        <th>Order</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Bank Name</th>
                        <th>Order</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_bankquery = "SELECT * FROM banks";
					$swiftbank_bankresults = mysqli_query($swiftbank_con,$swiftbank_bankquery);
					while($swiftbank_bankrow = mysqli_fetch_array($swiftbank_bankresults)){
						$swiftbank_bankid = $swiftbank_bankrow['id'];
						$swiftbank_bankname = $swiftbank_bankrow['bnk_name'];
						$swiftbank_order = $swiftbank_bankrow['lineorder'];
						 echo "<tr>";
							echo "<td>".$swiftbank_bankname."</td>";
							echo "<td>".$swiftbank_order."</td>";
							echo "<td>
							<span class='float-right'>
								  <a class='btn bg-gradient-danger text-white btn-sm' href='?del=".$swiftbank_bankid."'><i class='fas fa-trash'></i></a>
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
		
		 <!-- Adding bank... -->
          <div class="modal fade" id="addBank" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Bank</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post">
				 <div class="form-group">
                 <input id="inputLarge" type="text" class="form-control form-control-lg" name="swiftbank_bank_name" placeholder="Bank Name" required>
                 </div>
									
				<div class="form-group">
                <input id="inputLarge" type="number" class="form-control form-control-lg" name="swiftbank_lineorder" placeholder="Order by" required>
                </div>
					
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_addbank" type="submit"><i class="fas fa-check-circle"></i> Save</button>
				
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!--- end add bank--->
		
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>