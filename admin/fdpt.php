<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">New FD Account</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="fdptstatus" class="btn btn-warning btn-sm"><i class="fas fa-reply"></i> Return</a></li>
            </ol>
          </div>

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
                        <th>Customer</th>
                        <th>Acc. No.</th>
                        <th>Phone</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Photo</th>
                        <th>Customer</th>
                        <th>Acc. No.</th>
                        <th>Phone</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_query = "SELECT * FROM users WHERE spd!='susp1' ORDER BY id DESC";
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
						if($swiftbank_file<=0){
							$swiftbank_file = 'user.jpg';
							}
							if($swiftbank_contact<=0){
							$swiftbank_contact = '000 000 0000';
							}
						  echo "<tr>";
							echo "<td><img style='height:45px; width:40px; border-radius:7px;' src='../uploads/".$swiftbank_file."'></td>";
							echo "<td>".$swiftbank_fname." ".$swiftbank_lname."</td>";
							echo "<td>".$swiftbank_accno."</td>";
							echo "<td>".$swiftbank_contact."</td>";
							echo "<td>
									<span class='float-right'>
								  <a class='btn bg-gradient-secondary text-white' href='newfdpt?fdpt=".$swiftbank_id."'>>></a>
									</span>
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