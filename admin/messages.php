<?php
include ('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1' || ($_SESSION['swiftbank_accmsg'] ?? '') == 'Yes');
date_default_timezone_set('Africa/Lagos');
	//deleting product...
if(isset($_GET['del'])){
	$swift_del= $_GET['del'];
	$swiftbank_delrow=mysqli_query($swiftbank_con, "DELETE FROM messages WHERE id=$swift_del");
if($swiftbank_delrow){
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deleted successfully';
}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class='fas fa-comments text-info'></i> Help and Support Center</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#addLpds" id="#modalLong" hidden><i class="fas fa-envelope"></i> Compose <i class="fas fa-pen"></i></a></li>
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
                        <th>From</th>
                        <th>Subject</th>
                        <th>Date</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Date</th>
						<th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_msgquery = "SELECT * FROM messages WHERE recipient='1' ORDER BY id DESC";
					$swiftbank_msgresults = mysqli_query($swiftbank_con,$swiftbank_msgquery);
					while($swiftbank_msgrow = mysqli_fetch_array($swiftbank_msgresults)){
						$swiftbank_msgid = htmlspecialchars($swiftbank_msgrow['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_msguser = htmlspecialchars($swiftbank_msgrow['user'], ENT_QUOTES, 'UTF-8');
						$swiftbank_msgsender = htmlspecialchars($swiftbank_msgrow['sender'], ENT_QUOTES, 'UTF-8');
						$swiftbank_msgdate = htmlspecialchars($swiftbank_msgrow['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_msgsubject = htmlspecialchars($swiftbank_msgrow['subject'], ENT_QUOTES, 'UTF-8');
						
						 echo "<tr>";
							echo "<td>".$swiftbank_msguser."</td>";
							echo "<td>".$swiftbank_msgsubject."</td>";
							echo "<td>".$swiftbank_msgdate."</td>";
							echo "<td>
								  <a class='btn bg-gradient-info text-white btn-sm' href='msgd?ds=".$swiftbank_msgid."'><i class='fas fa-eye'></i></a>
								  <a class='btn bg-gradient-danger text-white btn-sm' href='?del=".$swiftbank_msgid."'><i class='fas fa-trash'></i></a>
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