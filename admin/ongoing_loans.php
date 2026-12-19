<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_hidecompleted ??= null;
date_default_timezone_set('Africa/Nairobi');
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="btn bg-gradient-light btn-lg">ONGOING LOANS</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('OngoingLoans.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
            <li class="breadcrumb-item"><a href="addloan" class="btn bg-gradient-warning text-white btn-sm"><i class="fas fa-plus-circle"></i> New Loan</a></li>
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
                        <th>Borrower</th>
                        <th>Total</th>
						<th>Type</th>
                        <th>Monthly</th>
						<th>Due Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Borrower</th>
                        <th>Total</th>
						<th>Type</th>
                        <th>Monthly</th>
						<th>Due Date</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					<?php 
					$swiftbank_auth = $_SESSION['swiftbank_staffid'];
					$ufname = $_SESSION['swiftbank_fname'];
					$ulname = $_SESSION['swiftbank_lname'];
					$swiftbank_accuser = "$ufname ' '$ulname";
					if($swiftbank_auth == '1'){
					$swiftbank_query = "SELECT * FROM borrowers WHERE status='Approved!' ORDER BY id DESC";
					}else{
					$swiftbank_query = "SELECT * FROM borrowers WHERE status='Approved!' AND accofficer='$swiftbank_accuser' ORDER BY id DESC";
					}
					$swiftbank_result = mysqli_query($swiftbank_con,$swiftbank_query);
					while($swiftbank_row = mysqli_fetch_array($swiftbank_result)){
						$swiftbank_id = htmlspecialchars($swiftbank_row['id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_application_id = htmlspecialchars($swiftbank_row['application_id'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], ENT_QUOTES, 'UTF-8');
						$swiftbank_borrower = htmlspecialchars($swiftbank_row['borrower'], ENT_QUOTES, 'UTF-8');
						$swiftbank_loanRequest = htmlspecialchars($swiftbank_row['loanRequest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_loantype = htmlspecialchars($swiftbank_row['loantype'], ENT_QUOTES, 'UTF-8');
						$swiftbank_loanInterest = htmlspecialchars($swiftbank_row['loanInterest'], ENT_QUOTES, 'UTF-8');
						$swiftbank_loanMonth = htmlspecialchars($swiftbank_row['loanMonth'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], ENT_QUOTES, 'UTF-8');
						$swiftbank_guarantor = htmlspecialchars($swiftbank_row['guarantor'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gaddress = htmlspecialchars($swiftbank_row['gaddress'], ENT_QUOTES, 'UTF-8');
						$swiftbank_gphone = htmlspecialchars($swiftbank_row['gphone'], ENT_QUOTES, 'UTF-8');
						$swiftbank_monthlyPay = htmlspecialchars($swiftbank_row['monthlyPay'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
						$swiftbank_totalPay = htmlspecialchars($swiftbank_row['totalPay'], ENT_QUOTES, 'UTF-8');
						$swiftbank_loanReason = htmlspecialchars($swiftbank_row['loanReason'], ENT_QUOTES, 'UTF-8');
						$swiftbank_salary = htmlspecialchars($swiftbank_row['salary'], ENT_QUOTES, 'UTF-8');
						$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], ENT_QUOTES, 'UTF-8');
						$swiftbank_file = htmlspecialchars($swiftbank_row['file'], ENT_QUOTES, 'UTF-8');
						$swiftbank_status = htmlspecialchars($swiftbank_row['status'], ENT_QUOTES, 'UTF-8');
						$swiftbank_paytimes = htmlspecialchars($swiftbank_row['paytimes'], ENT_QUOTES, 'UTF-8');
						$swiftbank_startdate = htmlspecialchars($swiftbank_row['startdate'], ENT_QUOTES, 'UTF-8');
						$swiftbank_declined = htmlspecialchars($swiftbank_row['declined'], ENT_QUOTES, 'UTF-8');
						$swiftbank_amountPaid = htmlspecialchars($swiftbank_row['amountPaid'], ENT_QUOTES, 'UTF-8');
						$swiftbank_fine = htmlspecialchars($swiftbank_row['fine'], ENT_QUOTES, 'UTF-8');
						$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], ENT_QUOTES, 'UTF-8');
					$swiftbank_duedate = htmlspecialchars($swiftbank_row['duedate'], ENT_QUOTES, 'UTF-8');
						$swiftbank_totalInterest = (float)$swiftbank_row['totalPay']-(float)$swiftbank_row['loanRequest'];
						$swiftbank_fine0 = (int)$swiftbank_row['monthlyPay']-(int)$swiftbank_row['paymentRequest'];
						$swiftbank_fine2 = (float)$swiftbank_row['loanInterest']/100;
						$swiftbank_fine3 = 12;
						$swiftbank_balance = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine']-(int)$swiftbank_row['amountPaid'];
						$swiftbank_penalty = number_format((float)$swiftbank_fine0 * $swiftbank_fine2 /$swiftbank_fine3, 2, '.', '');
					
						$swiftbank_grandcomplete = (int)$swiftbank_row['totalPay']+(int)$swiftbank_row['fine'];
						////the rules begin...
						//$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_currentDate = date('Y-m-d');
						$swiftbank_dt = $swiftbank_currentDate;
						$swiftbank_nextdt = new DateTime($swiftbank_currentDate); // used only to work out next month's date
					$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
				
						
						////////m-1..
					//	$swiftbank_nextDate = date("Y-m-d", mktime(0, 0, 0, date("m")+1, +$swiftbank_duedate));//next month's due..
						$swiftbank_nextdt->modify('+1 month');
					$swiftbank_nextDate = $swiftbank_nextdt->format('Y-m-d');
						$swiftbank_thisDate = date("Y-m-$swiftbank_duedate", strtotime($swiftbank_dt));//this month's due..
						$swiftbank_nextpayDate = date('jS F', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..
						$swiftbank_nextpayDate2 = date('jS F', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..to day month string...
						$swiftbank_thisDate2 = date('jS F', strtotime("$swiftbank_thisDate"));//current month due date eg 5th May..to day month string...
						$swiftbank_nextpayDate4 = date('jS', strtotime("$swiftbank_nextDate"));//next pay date eg 5th May..
						////////////////
						$swiftbank_indicator = "$swiftbank_thisDate2";
						$swiftbank_buzz = '';
						///////////////
						$swiftbank_future = strtotime($swiftbank_nextDate);//convert to integer..
						$swiftbank_start = strtotime($swiftbank_thisDate);////....
						$swiftbank_end = strtotime($swiftbank_dt);////....
						//getting the number left this month...
						$swiftbank_diff = ($swiftbank_start-$swiftbank_end)/60/60/24;
						//getting days btw now and newxt due day...
						$swiftbank_diff2 = ($swiftbank_future-$swiftbank_end)/60/60/24;
						//outcome...
						if($swiftbank_diff < '0'){
							$swiftbank_diff = ($swiftbank_future-$swiftbank_end)/60/60/24;
						}
						//checking payments...
						$swiftbank_pquery = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM payment WHERE application_id='$swiftbank_application_id' AND posting_date >= '$swiftbank_fdate' AND status='Verified!'");
						$swiftbank_ppays = $swiftbank_pquery->fetch_row();
						$swiftbank_checkpayments = $swiftbank_ppays[0];
						if($swiftbank_checkpayments <= '0'){
						if($swiftbank_diff > '0' AND $swiftbank_diff <= '7'){
							$swiftbank_indicator = "($swiftbank_thisDate2) $swiftbank_diff days left";
							$swiftbank_buzz = 'text-danger';
						}
						if($swiftbank_diff == '0'){
							$swiftbank_indicator = "Due today";
							$swiftbank_buzz = 'text-danger';
							$swiftbank_caution = '';
						}
						if($swiftbank_diff == '1'){
							$swiftbank_indicator = "($swiftbank_thisDate2) $swiftbank_diff day left";
							$swiftbank_buzz = 'text-danger';
						}
						}else{
							$swiftbank_indicator = "Paid, Next due: $swiftbank_nextpayDate";
							$swiftbank_buzz = 'text-success';
						}
						if($swiftbank_amountPaid < $swiftbank_grandcomplete){
						echo "<tr ".$swiftbank_hidecompleted.">";
						echo "<td>".$swiftbank_borrower."</td>";
						echo "<td>".number_format((float)$swiftbank_totalPay, 2, '.', ',')." (".$swiftbank_loanMonth." Mts)</td>";
						echo "<td>".$swiftbank_loantype."</td>";
						echo "<td>".number_format((float)$swiftbank_monthlyPay, 2, '.', ',')."</td>";
						echo "<td><span class='".$swiftbank_buzz."'>".$swiftbank_indicator."</span></td>";
						echo "<td>
						 <div class='btn-group mb-1'>
							  <a class='btn btn-sm bg-gradient-info text-white' href='borrower?b=".$swiftbank_id."'><i class='fas fa-eye'></i></a>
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
     
<?php include('footer.php'); ?>