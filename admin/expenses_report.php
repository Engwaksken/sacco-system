<?php 
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/
?><?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if($_SESSION['swiftbank_genrep']!='Yes'){
	echo '<script>window.location="dashboard";</script>';
}
$swiftbank_thisday = false;
	$swiftbank_currentDate = date('Y-m-d');
	$swiftbank_dt = $swiftbank_currentDate;
	$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
	$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
	//SELECTING current month totals...
	$swiftbank_sumresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >'$swiftbank_fdate' AND category!='Income Tax'");
	$swiftbank_sumrow = mysqli_fetch_assoc($swiftbank_sumresult); 
	$swiftbank_grandsum = $swiftbank_sumrow['totalsum'];
	//total utilities...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_utresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Utilities'");
	$swiftbank_utrow = mysqli_fetch_assoc($swiftbank_utresult); 
	$swiftbank_utsum = $swiftbank_utrow['totalsum'];
	}
	//office supplies...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_offresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Office Supplies'");
	$swiftbank_offrow = mysqli_fetch_assoc($swiftbank_offresult); 
	$swiftbank_offsum = $swiftbank_offrow['totalsum'];
	}
	//maintenance...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_mainresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Maintenance'");
	$swiftbank_mainrow = mysqli_fetch_assoc($swiftbank_mainresult); 
	$swiftbank_mainsum = $swiftbank_mainrow['totalsum'];
	}
	//Insurance...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_insresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Insurance'");
	$swiftbank_insrow = mysqli_fetch_assoc($swiftbank_insresult); 
	$swiftbank_inssum = $swiftbank_insrow['totalsum'];
	}
	//Depreciation...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_depresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Depreciation'");
	$swiftbank_deprow = mysqli_fetch_assoc($swiftbank_depresult); 
	$swiftbank_depsum = $swiftbank_deprow['totalsum'];
	}
	//Advertising...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_adresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Advertising'");
	$swiftbank_adrow = mysqli_fetch_assoc($swiftbank_adresult); 
	$swiftbank_adsum = $swiftbank_adrow['totalsum'];
	}
	//Travel...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_traresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Travel'");
	$swiftbank_trarow = mysqli_fetch_assoc($swiftbank_traresult); 
	$swiftbank_trasum = $swiftbank_trarow['totalsum'];
	}
	//Rent...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_rentresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Rent'");
	$swiftbank_rentrow = mysqli_fetch_assoc($swiftbank_rentresult); 
	$swiftbank_rentsum = $swiftbank_rentrow['totalsum'];
	}
	//Salaries...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_salresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Salaries & Wages'");
	$swiftbank_salrow = mysqli_fetch_assoc($swiftbank_salresult); 
	$swiftbank_salsum = $swiftbank_salrow['totalsum'];
	}
	//search months Grand total...
	if(isset($_POST['swiftbank_search_archive'])){
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swiftbank_totalresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category!='Income Tax'");
	$swiftbank_totalrow = mysqli_fetch_assoc($swiftbank_totalresult); 
	$swiftbank_totalsum = $swiftbank_totalrow['totalsum'];
	}
	
	if(isset($_POST['swiftbank_search_archive'])){
		$swiftbank_thisday = true;
	}
	$month_ini = new DateTime("first day of last month");
	$month_end = new DateTime("last day of last month");
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Expense Report</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#" class="btn bg-gradient-danger text-white btn-lg" data-toggle="modal" data-target="#browseArchive" id="#modalLong"><i class="fas fa-history"></i> Browse Archive</a></li>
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
                        <th>Category</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-secondary card-block align-items-center justify-content-between text-white">
                      <tr>
                        <th>TOTAL</th>
                        <th></th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_grandsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					$swiftbank_currentDate = date('Y-m-d');
					$swiftbank_dt = $swiftbank_currentDate;
					$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
					$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
					//SELECTING...
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >'$swiftbank_fdate' AND category!='Income Tax'";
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
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
				  
				  <br>
				  <?php else: ?>
				  <?php if($swiftbank_utsum>=1): ?>
				  <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">UTILITIES</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_utsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Utilities'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				  <?php else: ?>
				  <?php endif; ?>
				  <?php if($swiftbank_offsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">OFFICE SUPPLIES</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_offsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Office Supplies'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_mainsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">MAINTENANCE</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_mainsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Maintenance'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_inssum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">INSURANCE</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_inssum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Insurance'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_depsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">DEPRECIATION</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_depsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Depreciation'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_adsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">ADVERTISING</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_adsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Advertising'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_rentsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">RENT</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_rentsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Rent'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_salsum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">SALARIES & WAGES</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_salsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Salaries & Wages'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				  
				  <br>
				   <?php else: ?>
				  <?php endif; ?>
				   <?php if($swiftbank_trasum>=1): ?>
				   <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-white">TRAVEL</h6>
                </div>
				  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th>Subtotal</th>
                        <th></th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_trasum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
					
                    <tbody>
				  <?php 
				  if(isset($_POST['swiftbank_search_archive'])){
					$swiftbank_from = $_POST['swiftbank_from'];
					$swiftbank_to = $_POST['swiftbank_to'];
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Travel'";
					$swiftbank_expresults = mysqli_query($swiftbank_con,$swiftbank_expquery);
					while($swiftbank_exprow = mysqli_fetch_array($swiftbank_expresults)){
						$swiftbank_expid = $swiftbank_exprow['id'];
						$swiftbank_expcategory = $swiftbank_exprow['category'];
						$swiftbank_expdescription = $swiftbank_exprow['description'];
						$swiftbank_expamt = $swiftbank_exprow['amt'];
						$swiftbank_expdate = $swiftbank_exprow['expense_date'];
						 echo "<tr>";
							echo "<td>".$swiftbank_expdescription."</td>";
							echo "<td>".$swiftbank_expdate."</td>";
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt, 2, '.', ',')."</span></td>";
						  echo "</tr>";
						}
				  }
					?>
					 </tbody>
                  </table>
				   <?php else: ?>
				  <?php endif; ?>
				  
				  <br>
				  <table class="table align-items-center table-flush table-bordered">
					<tfoot class="card-header bg-gradient-danger text-white card-block align-items-center justify-content-between">
                      <tr>
                        <th>GRAND TOTAL</th>
                        <th>-</th>
                        <th>-</th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_totalsum, 2, '.', ','); ?></span></th>
                      </tr>
                    </tfoot>
					</table>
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