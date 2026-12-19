<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_POST['swiftbank_otp'])){
	$user_id = $_POST['swiftbank_id'];
		echo '<script>window.location="sah?sah='.$user_id.'";</script>';
//////////////////////////////////////////////////////////////////////////
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Search Results</h1>
            <ol class="breadcrumb">
              <li hidden class="breadcrumb-item"><a href="./" class="btn btn-warning btn-sm"><i class="fas fa-plus-circle"></i> Register New</a></li>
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
                        <th class="bg-gradient-light text-secondary">Photo</th>
                        <th>Customer</th>
                        <th>Acc. No.</th>
                        <th class='bg-gradient-light'>Loan History</th>
						<th class="bg-gradient-success text-white">Savings</th>
                        <th class="text-center">Profile</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Photo</th>
                        <th>Customer</th>
                        <th>Acc. No.</th>
                        <th>Loan History</th>
						<th>Savings</th>
                        <th class="text-center">Profile</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					$ufname = $_SESSION['swiftbank_fname'];
					$ulname = $_SESSION['swiftbank_lname'];
					$swiftbank_accuser = "$ufname ' '$ulname";
					if(isset($_POST['swiftbank_sa'])){
						$search_word = $_POST['swiftbank_search_word'];
					if($swiftbank_auth == '1'){
					$swiftbank_query = "SELECT * FROM users WHERE accno LIKE '%".$search_word."%' ORDER BY id DESC";
					}else{
						$swiftbank_query = "SELECT * FROM users WHERE accno LIKE '%".$search_word."%' AND accofficer='$swiftbank_accuser' ORDER BY id DESC";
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
						if($swiftbank_file<=0){
							$swiftbank_file = 'user.jpg';
						}
						if($swiftbank_contact<=0){
						$swiftbank_contact = '000 000 0000';
						}
						//getting money deposited so far...
						$swiftbank_lo= mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM borrowers WHERE accno='$swiftbank_accno'");
						$swiftbank_lousers = $swiftbank_lo->fetch_row();
						$swiftbank_lohis = $swiftbank_lousers[0];
						//getting money deposited so far...
						$swiftbank_dep= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_accno'");
						$swiftbank_deprows = mysqli_fetch_assoc($swiftbank_dep); 
						$swiftbank_depsums = $swiftbank_deprows['totalsum'];
						//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
						$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_accno' AND pending='Reversed'");
						$revrow = mysqli_fetch_assoc($revbalresult); 
						$reversedsum = $revrow['totalsum'];
						//so total deposit..
						$totdeposit = $swiftbank_depsums-$reversedsum;
						//getting money withdrawn so far...
						$swiftbank_with= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE user_id='$swiftbank_id' AND statuse='Completed'");
						$swiftbank_withrows = mysqli_fetch_assoc($swiftbank_with); 
						$swiftbank_withsums = htmlspecialchars($swiftbank_withrows['totalsum'], ENT_QUOTES, 'UTF-8');
						//getting money transfered so far...
						$swiftbank_transf= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE email='$swiftbank_accno'");
						$swiftbank_transfrows = mysqli_fetch_assoc($swiftbank_transf); 
						$swiftbank_transfsums = htmlspecialchars($swiftbank_transfrows['totalsum'], ENT_QUOTES, 'UTF-8');
						//getting other transaction fees...
						$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$swiftbank_accno'");
						$transactrow = mysqli_fetch_assoc($transactresult); 
						$transactsum = $transactrow['totalsum'];
						//minimum balance...not yet added to swiftbank_exps...
						$minresult= mysqli_query($swiftbank_con,"SELECT SUM(minbal) AS totalsum FROM settings");
						$minrow = mysqli_fetch_assoc($minresult); 
						$minsum = $minrow['totalsum'];
						//Account balance//
						$swiftbank_exps = (int)$swiftbank_withsums+(int)$swiftbank_transfsums+(int)$transactsum;
						$swiftbank_accbalance = $swiftbank_depsums-$swiftbank_exps;
						  echo "<tr>";
							echo "<td class='bg-gradient-light'><img id='table-img' src='../uploads/".$swiftbank_file."'></td>";
							echo "<td>".$swiftbank_fname." ".$swiftbank_lname."</td>";
							echo "<td>".$swiftbank_accno."</td>";
							echo "<td class='bg-gradient-light text-center'><a href='bl' class='btn btn-secondary btn-sm'>".$swiftbank_lohis."</a></td>";
						//	echo "<td class='bg-success text-white'><a href='sah?sah=".$swiftbank_id."' class='text-white'>".$swiftbank_syscurrency."".number_format($swiftbank_accbalance, 2, '.', ',')."</a></td>";
						echo "<td class='bg-success text-white'><a href='sah?sah=".$swiftbank_id."' class='text-white'>".$swiftbank_syscurrency."".number_format($swiftbank_accbalance)."</a></td>";
						
							echo "<td class='text-center'>
							<a href='cprofile?v=".$swiftbank_accno."' class='btn btn-sm bg-gradient-info text-white' data-toggle='tooltip' data-placement='top' title='Manage profile'><i class='fas fa-eye'></i></a>
							</div>
							  </div>
							</td>";
						  echo "</tr>";
						 }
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