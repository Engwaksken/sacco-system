<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Employees</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="nstaff" class="btn btn-secondary btn-sm"><i class="fas fa-plus-circle"></i> Add New</a></li>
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
					$swiftbank_empquery = "SELECT * FROM employees";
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
								  <a class='btn bg-gradient-info text-white' href='eprofile?vs=".$swiftbank_empid."'>Manage <i class='fas fa-chevron-right'></i></a>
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