<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if($_SESSION['swiftbank_genrep']!='Yes'){
	echo '<script>window.location="dashboard";</script>';
}
	$swiftbank_thisday = false;
	/// the rules begin...
	$swiftbank_currentDate = date('Y-m-d');
	$swiftbank_dt = $swiftbank_currentDate;
	$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
	$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
	////revenue stream - loan products disbursed...
	$swiftbank_principalresult= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >'$swiftbank_fdate'");
	$swiftbank_principalrow = mysqli_fetch_assoc($swiftbank_principalresult); 
	$swiftbank_principalloan = (float)$swiftbank_principalrow['totalsum'];
	////loan repayments received...
	$swiftbank_repayresult= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >'$swiftbank_fdate' AND status='Verified!'");
	$swiftbank_repayrow = mysqli_fetch_assoc($swiftbank_repayresult); 
	$swiftbank_repaytotal = (float)$swiftbank_repayrow['totalsum'];
	////transaction charges...
	$swiftbank_tchargeresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >'$swiftbank_fdate'");
	$swiftbank_chargerow = mysqli_fetch_assoc($swiftbank_tchargeresult); 
	$swiftbank_chargetotal = (float)$swiftbank_chargerow['totalsum'];
	////Deposit interests withdrawn...
	$swiftbank_intresult= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >'$swiftbank_fdate'");
	$swiftbank_interow = mysqli_fetch_assoc($swiftbank_intresult); 
	$swiftbank_interesttotal = (float)$swiftbank_interow['totalsum'];
	////Periodic Income Tax...
	$swiftbank_inctaxresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >'$swiftbank_fdate' AND category='Income Tax'");
	$swiftbank_inctaxrow = mysqli_fetch_assoc($swiftbank_inctaxresult); 
	$swiftbank_inctaxtotal = (float)$swiftbank_inctaxrow['totalsum'];
	//Total expenses...
	$swiftbank_expresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >'$swiftbank_fdate' AND category!='Income Tax'");
	$swiftbank_exprow = mysqli_fetch_assoc($swiftbank_expresult); 
	$swiftbank_totalexp = (float)$swiftbank_exprow['totalsum'];
	//Net revenue...
	$swiftbank_netrevenue=$swiftbank_principalloan+$swiftbank_repaytotal+$swiftbank_chargetotal;
	$swiftbank_taxableIncome = $swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp-$swiftbank_interesttotal;
	$swiftbank_actualTax = $swiftbank_inctaxtotal*$swiftbank_taxableIncome/100;
	$swiftbank_netProfit = $swiftbank_taxableIncome-$swiftbank_actualTax;
	////////DEPOSIT SAVINGS////////
	////getting money deposited so far...
	$swiftbank_deps= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE posting_date >'$swiftbank_fdate'");
	$swiftbank_depsrows = mysqli_fetch_assoc($swiftbank_deps); 
	$swiftbank_depssums = (float)$swiftbank_depsrows['totalsum'];
	////getting money withdrawn so far...
	$swiftbank_withs= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE posting_date >'$swiftbank_fdate'");
	$swiftbank_withsrows = mysqli_fetch_assoc($swiftbank_withs); 
	$swiftbank_withssums = (float)$swiftbank_withsrows['totalsum'];
	////getting money transfered so far...
	$swiftbank_transfs= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE posting_date >'$swiftbank_fdate' AND statuse='Successful'");
	$swiftbank_transfsrows = mysqli_fetch_assoc($swiftbank_transfs); 
	$swiftbank_transfssums = (float)$swiftbank_transfsrows['totalsum'];
	//////actual withdrawn from ledger...
	$swiftbank_actualwithdrawal = $swiftbank_withssums+$swiftbank_transfssums;
	/////ledger balance...
	$swiftbank_ledgerbalance = $swiftbank_depssums-$swiftbank_actualwithdrawal;
	//////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////
	if(isset($_POST['swiftbank_search_archive'])){
		$swiftbank_thisday = true;
	}
	if(isset($_POST['swiftbank_searcharchive'])){
	////revenue stream - loan products disbursed...
	$swiftbank_from = $_POST['swiftbank_from'];
	$swiftbank_to = $_POST['swiftbank_to'];
	$swift_from = date('l jS F (Y)', strtotime("$swiftbank_from"));
	$swift_to = date('l jS F (Y)', strtotime("$swiftbank_to"));
	$swiftbank_principalresult= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to'");
	$swiftbank_principalrow = mysqli_fetch_assoc($swiftbank_principalresult); 
	$swiftbank_principalloan = (float)$swiftbank_principalrow['totalsum'];
	if($swiftbank_principalresult){
	////loan repayments received...
	$swiftbank_repayresult= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND status='Verified!'");
	$swiftbank_repayrow = mysqli_fetch_assoc($swiftbank_repayresult); 
	$swiftbank_repaytotal = (float)$swiftbank_repayrow['totalsum'];
	if($swiftbank_repayresult){
	////transaction charges...
	$swiftbank_tchargeresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to'");
	$swiftbank_chargerow = mysqli_fetch_assoc($swiftbank_tchargeresult); 
	$swiftbank_chargetotal = (float)$swiftbank_chargerow['totalsum'];
	if($swiftbank_tchargeresult){
	////Deposit interests withdrawn...
	$swiftbank_intresult= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to'");
	$swiftbank_interow = mysqli_fetch_assoc($swiftbank_intresult); 
	$swiftbank_interesttotal = (float)$swiftbank_interow['totalsum'];
	if($swiftbank_intresult){
	////Periodic Income Tax...
	$swiftbank_inctaxresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category='Income Tax'");
	$swiftbank_inctaxrow = mysqli_fetch_assoc($swiftbank_inctaxresult); 
	$swiftbank_inctaxtotal = (float)$swiftbank_inctaxrow['totalsum'];
	if($swiftbank_inctaxresult){
	//Total expenses...
	$swiftbank_expresult= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category!='Income Tax'");
	$swiftbank_exprow = mysqli_fetch_assoc($swiftbank_expresult); 
	$swiftbank_totalexp = (float)$swiftbank_exprow['totalsum'];
	if($swiftbank_expresult){
	////////DEPOSIT SAVINGS////////
	////getting money deposited so far...
	$swiftbank_deps1= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to'");
	$swiftbank_depsrows1 = mysqli_fetch_assoc($swiftbank_deps1); 
	$swiftbank_depssums1 = (float)$swiftbank_depsrows1['totalsum'];
	if($swiftbank_deps1){
	////getting money withdrawn so far...
	$swiftbank_withs1= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to'");
	$swiftbank_withsrows1 = mysqli_fetch_assoc($swiftbank_withs1); 
	$swiftbank_withssums1 = (float)$swiftbank_withsrows1['totalsum'];
	if($swiftbank_withs1){
	////getting money transfered so far...
	$swiftbank_transfs1= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND statuse='Successful'");
	$swiftbank_transfsrows1 = mysqli_fetch_assoc($swiftbank_transfs1); 
	$swiftbank_transfssums1 = (float)$swiftbank_transfsrows1['totalsum'];
	if($swiftbank_transfs1){
	//////actual withdrawn from ledger...
	$swiftbank_actualwithdrawal1 = $swiftbank_withssums1+$swiftbank_transfssums1;
	/////ledger balance...
	$swiftbank_ledgerbalance1 = $swiftbank_depssums1-$swiftbank_actualwithdrawal1;
	//Net revenue...
	$swiftbank_netrevenue=$swiftbank_principalloan+$swiftbank_repaytotal+$swiftbank_chargetotal;
	$swiftbank_taxableIncome = $swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp-$swiftbank_interesttotal;
	$swiftbank_actualTax = $swiftbank_inctaxtotal*$swiftbank_taxableIncome/100;
	$swiftbank_netProfit = $swiftbank_taxableIncome-$swiftbank_actualTax;
	$swiftbank_thisday = true;
							}
						}
					}
				}
			}
		}
	}
	}}}
	//six months interval begins...
	//m-1..
	$swiftbank_prevDate1 = date("Y-m-d", mktime(0, 0, 0, date("m")-1, 1));
	$swiftbank_dt1 = $swiftbank_prevDate1;
	$swiftbank_fdate1 = date("Y-m-01", strtotime($swiftbank_dt1));
	$swiftbank_ldate1 = date("Y-m-t", strtotime($swiftbank_dt1));
	$swiftbank_coreMonth1 = date('F (Y)', strtotime("$swiftbank_ldate1"));
	//m-2..
	$swiftbank_prevDate2 = date("Y-m-d", mktime(0, 0, 0, date("m")-2, 1));
	$swiftbank_dt2 = $swiftbank_prevDate2;
	$swiftbank_fdate2 = date("Y-m-01", strtotime($swiftbank_dt2));
	$swiftbank_ldate2 = date("Y-m-t", strtotime($swiftbank_dt2));
	$swiftbank_coreMonth2 = date('F (Y)', strtotime("$swiftbank_ldate2"));
	//m-3..
	$swiftbank_prevDate3 = date("Y-m-d", mktime(0, 0, 0, date("m")-3, 1));
	$swiftbank_dt3 = $swiftbank_prevDate3;
	$swiftbank_fdate3 = date("Y-m-01", strtotime($swiftbank_dt3));
	$swiftbank_ldate3 = date("Y-m-t", strtotime($swiftbank_dt3));
	$swiftbank_coreMonth3 = date('F (Y)', strtotime("$swiftbank_ldate3"));
	//m-4..
	$swiftbank_prevDate4 = date("Y-m-d", mktime(0, 0, 0, date("m")-4, 1));
	$swiftbank_dt4 = $swiftbank_prevDate4;
	$swiftbank_fdate4 = date("Y-m-01", strtotime($swiftbank_dt4));
	$swiftbank_ldate4 = date("Y-m-t", strtotime($swiftbank_dt4));
	$swiftbank_coreMonth4 = date('F (Y)', strtotime("$swiftbank_ldate4"));
	//m-5..
	$swiftbank_prevDate5 = date("Y-m-d", mktime(0, 0, 0, date("m")-5, 1));
	$swiftbank_dt5 = $swiftbank_prevDate5;
	$swiftbank_fdate5 = date("Y-m-01", strtotime($swiftbank_dt5));
	$swiftbank_ldate5 = date("Y-m-t", strtotime($swiftbank_dt5));
	$swiftbank_coreMonth5 = date('F (Y)', strtotime("$swiftbank_ldate5"));
	//m-6..
	$swiftbank_prevDate6 = date("Y-m-d", mktime(0, 0, 0, date("m")-6, 1));
	$swiftbank_dt6 = $swiftbank_prevDate6;
	$swiftbank_fdate6 = date("Y-m-01", strtotime($swiftbank_dt6));
	$swiftbank_ldate6 = date("Y-m-t", strtotime($swiftbank_dt6));
	$swiftbank_coreMonth6 = date('F (Y)', strtotime("$swiftbank_ldate6"));
	//m-7..
	$swiftbank_prevDate7 = date("Y-m-d", mktime(0, 0, 0, date("m")-7, 1));
	$swiftbank_dt7 = $swiftbank_prevDate7;
	$swiftbank_fdate7 = date("Y-m-01", strtotime($swiftbank_dt7));
	$swiftbank_ldate7 = date("Y-m-t", strtotime($swiftbank_dt7));
	$swiftbank_coreMonth7 = date('F (Y)', strtotime("$swiftbank_ldate7"));
	//m-8..
	$swiftbank_prevDate8 = date("Y-m-d", mktime(0, 0, 0, date("m")-8, 1));
	$swiftbank_dt8 = $swiftbank_prevDate8;
	$swiftbank_fdate8 = date("Y-m-01", strtotime($swiftbank_dt8));
	$swiftbank_ldate8 = date("Y-m-t", strtotime($swiftbank_dt8));
	$swiftbank_coreMonth8 = date('F (Y)', strtotime("$swiftbank_ldate8"));
	//m-9..
	$swiftbank_prevDate9 = date("Y-m-d", mktime(0, 0, 0, date("m")-9, 1));
	$swiftbank_dt9 = $swiftbank_prevDate9;
	$swiftbank_fdate9 = date("Y-m-01", strtotime($swiftbank_dt9));
	$swiftbank_ldate9 = date("Y-m-t", strtotime($swiftbank_dt9));
	$swiftbank_coreMonth9 = date('F (Y)', strtotime("$swiftbank_ldate9"));
	//m-10..
	$swiftbank_prevDate10 = date("Y-m-d", mktime(0, 0, 0, date("m")-10, 1));
	$swiftbank_dt10 = $swiftbank_prevDate10;
	$swiftbank_fdate10 = date("Y-m-01", strtotime($swiftbank_dt10));
	$swiftbank_ldate10 = date("Y-m-t", strtotime($swiftbank_dt10));
	$swiftbank_coreMonth10 = date('F (Y)', strtotime("$swiftbank_ldate10"));
	//m-11..
	$swiftbank_prevDate11 = date("Y-m-d", mktime(0, 0, 0, date("m")-11, 1));
	$swiftbank_dt11 = $swiftbank_prevDate5;
	$swiftbank_fdate11 = date("Y-m-01", strtotime($swiftbank_dt11));
	$swiftbank_ldate11 = date("Y-m-t", strtotime($swiftbank_dt11));
	$swiftbank_coreMonth11 = date('F (Y)', strtotime("$swiftbank_ldate11"));
	//m-12..
	$swiftbank_prevDate12 = date("Y-m-d", mktime(0, 0, 0, date("m")-12, 1));
	$swiftbank_dt12 = $swiftbank_prevDate12;
	$swiftbank_fdate12 = date("Y-m-01", strtotime($swiftbank_dt12));
	$swiftbank_ldate12 = date("Y-m-t", strtotime($swiftbank_dt12));
	$swiftbank_coreMonth12 = date('F (Y)', strtotime("$swiftbank_ldate12"));
	////////revenue stream////////
	////dusbursed loans begin...
	//period-1..
	$swiftbank_loan1= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate1' AND startdate <='$swiftbank_ldate1'");
	$swiftbank_loanrows1 = mysqli_fetch_assoc($swiftbank_loan1); 
	$swiftbank_grandloan1 = (float)$swiftbank_loanrows1['totalsum'];
	//period-2..
	$swiftbank_loan2= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate2' AND startdate <='$swiftbank_ldate2'");
	$swiftbank_loanrows2 = mysqli_fetch_assoc($swiftbank_loan2); 
	$swiftbank_grandloan2 = (float)$swiftbank_loanrows2['totalsum'];
	//period-3..
	$swiftbank_loan3= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate3' AND startdate <='$swiftbank_ldate3'");
	$swiftbank_loanrows3 = mysqli_fetch_assoc($swiftbank_loan3); 
	$swiftbank_grandloan3 = (float)$swiftbank_loanrows3['totalsum'];
	//period-4..
	$swiftbank_loan4= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate4' AND startdate <='$swiftbank_ldate4'");
	$swiftbank_loanrows4 = mysqli_fetch_assoc($swiftbank_loan4); 
	$swiftbank_grandloan4 = (float)$swiftbank_loanrows4['totalsum'];
	//period-5..
	$swiftbank_loan5= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate5' AND startdate <='$swiftbank_ldate5'");
	$swiftbank_loanrows5 = mysqli_fetch_assoc($swiftbank_loan5); 
	$swiftbank_grandloan5 = (float)$swiftbank_loanrows5['totalsum'];
	//period-6..
	$swiftbank_loan6= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate6' AND startdate <='$swiftbank_ldate6'");
	$swiftbank_loanrows6 = mysqli_fetch_assoc($swiftbank_loan6); 
	$swiftbank_grandloan6 = (float)$swiftbank_loanrows6['totalsum'];
	//period-7..
	$swiftbank_loan7= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate7' AND startdate <='$swiftbank_ldate7'");
	$swiftbank_loanrows7 = mysqli_fetch_assoc($swiftbank_loan7); 
	$swiftbank_grandloan7 = (float)$swiftbank_loanrows7['totalsum'];
	//period-8..
	$swiftbank_loan8= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate8' AND startdate <='$swiftbank_ldate8'");
	$swiftbank_loanrows8 = mysqli_fetch_assoc($swiftbank_loan8); 
	$swiftbank_grandloan8 = (float)$swiftbank_loanrows8['totalsum'];
	//period-9..
	$swiftbank_loan9= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate9' AND startdate <='$swiftbank_ldate9'");
	$swiftbank_loanrows9 = mysqli_fetch_assoc($swiftbank_loan9); 
	$swiftbank_grandloan9 = (float)$swiftbank_loanrows9['totalsum'];
	//period-10..
	$swiftbank_loan10= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate10' AND startdate <='$swiftbank_ldate10'");
	$swiftbank_loanrows10 = mysqli_fetch_assoc($swiftbank_loan10); 
	$swiftbank_grandloan10 = (float)$swiftbank_loanrows10['totalsum'];
	//period-11..
	$swiftbank_loan11= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate11' AND startdate <='$swiftbank_ldate11'");
	$swiftbank_loanrows11 = mysqli_fetch_assoc($swiftbank_loan11); 
	$swiftbank_grandloan11 = (float)$swiftbank_loanrows11['totalsum'];
	//period-12..
	$swiftbank_loan12= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE startdate >='$swiftbank_fdate12' AND startdate <='$swiftbank_ldate12'");
	$swiftbank_loanrows12 = mysqli_fetch_assoc($swiftbank_loan12); 
	$swiftbank_grandloan12 = (float)$swiftbank_loanrows12['totalsum'];
	
	////repayments....
	//period-1...
	$swiftbank_lpay1= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate1' AND posting_date <='$swiftbank_ldate1'");
	$swiftbank_lpayrows1 = mysqli_fetch_assoc($swiftbank_lpay1); 
	$swiftbank_grandlpay1 = (float)$swiftbank_lpayrows1['totalsum'];
	//period-2...
	$swiftbank_lpay2= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate2' AND posting_date <='$swiftbank_ldate2'");
	$swiftbank_lpayrows2 = mysqli_fetch_assoc($swiftbank_lpay2); 
	$swiftbank_grandlpay2 = (float)$swiftbank_lpayrows2['totalsum'];
	//period-3...
	$swiftbank_lpay3= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate3' AND posting_date <='$swiftbank_ldate3'");
	$swiftbank_lpayrows3 = mysqli_fetch_assoc($swiftbank_lpay3); 
	$swiftbank_grandlpay3 = (float)$swiftbank_lpayrows3['totalsum'];
	//period-4...
	$swiftbank_lpay4= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate4' AND posting_date <='$swiftbank_ldate4'");
	$swiftbank_lpayrows4 = mysqli_fetch_assoc($swiftbank_lpay4); 
	$swiftbank_grandlpay4 = (float)$swiftbank_lpayrows4['totalsum'];
	//period-5...
	$swiftbank_lpay5= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate5' AND posting_date <='$swiftbank_ldate5'");
	$swiftbank_lpayrows5 = mysqli_fetch_assoc($swiftbank_lpay5); 
	$swiftbank_grandlpay5 = (float)$swiftbank_lpayrows5['totalsum'];
	//period-6...
	$swiftbank_lpay6= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate6' AND posting_date <='$swiftbank_ldate6'");
	$swiftbank_lpayrows6 = mysqli_fetch_assoc($swiftbank_lpay6); 
	$swiftbank_grandlpay6 = (float)$swiftbank_lpayrows6['totalsum'];
	//period-7...
	$swiftbank_lpay7= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate7' AND posting_date <='$swiftbank_ldate7'");
	$swiftbank_lpayrows7 = mysqli_fetch_assoc($swiftbank_lpay7); 
	$swiftbank_grandlpay7 = (float)$swiftbank_lpayrows7['totalsum'];
	//period-8...
	$swiftbank_lpay8= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate8' AND posting_date <='$swiftbank_ldate8'");
	$swiftbank_lpayrows8 = mysqli_fetch_assoc($swiftbank_lpay8); 
	$swiftbank_grandlpay8 = (float)$swiftbank_lpayrows8['totalsum'];
	//period-9...
	$swiftbank_lpay9= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate9' AND posting_date <='$swiftbank_ldate9'");
	$swiftbank_lpayrows9 = mysqli_fetch_assoc($swiftbank_lpay9); 
	$swiftbank_grandlpay9 = (float)$swiftbank_lpayrows9['totalsum'];
	//period-10...
	$swiftbank_lpay10= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate10' AND posting_date <='$swiftbank_ldate10'");
	$swiftbank_lpayrows10 = mysqli_fetch_assoc($swiftbank_lpay10); 
	$swiftbank_grandlpay10 = (float)$swiftbank_lpayrows10['totalsum'];
	//period-11...
	$swiftbank_lpay11= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate11' AND posting_date <='$swiftbank_ldate11'");
	$swiftbank_lpayrows11 = mysqli_fetch_assoc($swiftbank_lpay11); 
	$swiftbank_grandlpay11 = (float)$swiftbank_lpayrows11['totalsum'];
	//period-12...
	$swiftbank_lpay12= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE posting_date >='$swiftbank_fdate12' AND posting_date <='$swiftbank_ldate12'");
	$swiftbank_lpayrows12 = mysqli_fetch_assoc($swiftbank_lpay12); 
	$swiftbank_grandlpay12 = (float)$swiftbank_lpayrows12['totalsum'];
	////transaction charges...
	//period-1...
	$swiftbank_tcharge1= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate1' AND posting_date <='$swiftbank_ldate1'");
	$swiftbank_tchargerow1 = mysqli_fetch_assoc($swiftbank_tcharge1); 
	$swiftbank_grandtcharge1 = (float)$swiftbank_tchargerow1['totalsum'];
	//period-2...
	$swiftbank_tcharge2= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate2' AND posting_date <='$swiftbank_ldate2'");
	$swiftbank_tchargerow2 = mysqli_fetch_assoc($swiftbank_tcharge2); 
	$swiftbank_grandtcharge2 = (float)$swiftbank_tchargerow2['totalsum'];
	//period-3...
	$swiftbank_tcharge3= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate3' AND posting_date <='$swiftbank_ldate3'");
	$swiftbank_tchargerow3 = mysqli_fetch_assoc($swiftbank_tcharge3); 
	$swiftbank_grandtcharge3 = (float)$swiftbank_tchargerow3['totalsum'];
	//period-4...
	$swiftbank_tcharge4= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate4' AND posting_date <='$swiftbank_ldate4'");
	$swiftbank_tchargerow4 = mysqli_fetch_assoc($swiftbank_tcharge4); 
	$swiftbank_grandtcharge4 = (float)$swiftbank_tchargerow4['totalsum'];
	//period-5...
	$swiftbank_tcharge5= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate5' AND posting_date <='$swiftbank_ldate5'");
	$swiftbank_tchargerow5 = mysqli_fetch_assoc($swiftbank_tcharge5); 
	$swiftbank_grandtcharge5 = (float)$swiftbank_tchargerow5['totalsum'];
	//period-6...
	$swiftbank_tcharge6= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate6' AND posting_date <='$swiftbank_ldate6'");
	$swiftbank_tchargerow6 = mysqli_fetch_assoc($swiftbank_tcharge6); 
	$swiftbank_grandtcharge6 = (float)$swiftbank_tchargerow6['totalsum'];
	//period-7...
	$swiftbank_tcharge7= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate7' AND posting_date <='$swiftbank_ldate7'");
	$swiftbank_tchargerow7 = mysqli_fetch_assoc($swiftbank_tcharge7); 
	$swiftbank_grandtcharge7 = (float)$swiftbank_tchargerow7['totalsum'];
	//period-8...
	$swiftbank_tcharge8= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate8' AND posting_date <='$swiftbank_ldate8'");
	$swiftbank_tchargerow8 = mysqli_fetch_assoc($swiftbank_tcharge8); 
	$swiftbank_grandtcharge8 = (float)$swiftbank_tchargerow8['totalsum'];
	//period-9...
	$swiftbank_tcharge9= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate9' AND posting_date <='$swiftbank_ldate9'");
	$swiftbank_tchargerow9 = mysqli_fetch_assoc($swiftbank_tcharge9); 
	$swiftbank_grandtcharge9 = (float)$swiftbank_tchargerow9['totalsum'];
	//period-10...
	$swiftbank_tcharge10= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate10' AND posting_date <='$swiftbank_ldate10'");
	$swiftbank_tchargerow10 = mysqli_fetch_assoc($swiftbank_tcharge10); 
	$swiftbank_grandtcharge10 = (float)$swiftbank_tchargerow10['totalsum'];
	//period-11...
	$swiftbank_tcharge11= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate11' AND posting_date <='$swiftbank_ldate11'");
	$swiftbank_tchargerow11 = mysqli_fetch_assoc($swiftbank_tcharge11); 
	$swiftbank_grandtcharge11 = (float)$swiftbank_tchargerow11['totalsum'];
	//period-12...
	$swiftbank_tcharge12= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE posting_date >='$swiftbank_fdate12' AND posting_date <='$swiftbank_ldate12'");
	$swiftbank_tchargerow12 = mysqli_fetch_assoc($swiftbank_tcharge12); 
	$swiftbank_grandtcharge12 = (float)$swiftbank_tchargerow12['totalsum'];
	/////Net revenue...
	$swiftbank_net1 = $swiftbank_grandloan1+$swiftbank_grandlpay1+$swiftbank_grandtcharge1;
	$swiftbank_net2 = $swiftbank_grandloan2+$swiftbank_grandlpay2+$swiftbank_grandtcharge2;
	$swiftbank_net3 = $swiftbank_grandloan3+$swiftbank_grandlpay3+$swiftbank_grandtcharge3;
	$swiftbank_net4 = $swiftbank_grandloan4+$swiftbank_grandlpay4+$swiftbank_grandtcharge4;
	$swiftbank_net5 = $swiftbank_grandloan5+$swiftbank_grandlpay5+$swiftbank_grandtcharge5;
	$swiftbank_net6 = $swiftbank_grandloan6+$swiftbank_grandlpay6+$swiftbank_grandtcharge6;
	$swiftbank_net7 = $swiftbank_grandloan7+$swiftbank_grandlpay7+$swiftbank_grandtcharge7;
	$swiftbank_net8 = $swiftbank_grandloan8+$swiftbank_grandlpay8+$swiftbank_grandtcharge8;
	$swiftbank_net9 = $swiftbank_grandloan9+$swiftbank_grandlpay9+$swiftbank_grandtcharge9;
	$swiftbank_net10 = $swiftbank_grandloan10+$swiftbank_grandlpay10+$swiftbank_grandtcharge10;
	$swiftbank_net11 = $swiftbank_grandloan11+$swiftbank_grandlpay11+$swiftbank_grandtcharge11;
	$swiftbank_net12 = $swiftbank_grandloan12+$swiftbank_grandlpay12+$swiftbank_grandtcharge12;
	////Cost of products...
	$swiftbank_procost1 = $swiftbank_grandloan1;
	$swiftbank_procost2 = $swiftbank_grandloan2;
	$swiftbank_procost3 = $swiftbank_grandloan3;
	$swiftbank_procost4 = $swiftbank_grandloan4;
	$swiftbank_procost5 = $swiftbank_grandloan5;
	$swiftbank_procost6 = $swiftbank_grandloan6;
	$swiftbank_procost7 = $swiftbank_grandloan7;
	$swiftbank_procost8 = $swiftbank_grandloan8;
	$swiftbank_procost9 = $swiftbank_grandloan9;
	$swiftbank_procost10 = $swiftbank_grandloan10;
	$swiftbank_procost11 = $swiftbank_grandloan11;
	$swiftbank_procost12 = $swiftbank_grandloan12;
	////Gross profit...
	$swiftbank_gross1 = $swiftbank_net1-$swiftbank_procost1;
	$swiftbank_gross2 = $swiftbank_net2-$swiftbank_procost2;
	$swiftbank_gross3 = $swiftbank_net3-$swiftbank_procost3;
	$swiftbank_gross4 = $swiftbank_net4-$swiftbank_procost4;
	$swiftbank_gross5 = $swiftbank_net5-$swiftbank_procost5;
	$swiftbank_gross6 = $swiftbank_net6-$swiftbank_procost6;
	$swiftbank_gross7 = $swiftbank_net7-$swiftbank_procost7;
	$swiftbank_gross8 = $swiftbank_net8-$swiftbank_procost8;
	$swiftbank_gross9 = $swiftbank_net9-$swiftbank_procost9;
	$swiftbank_gross10 = $swiftbank_net10-$swiftbank_procost10;
	$swiftbank_gross11 = $swiftbank_net11-$swiftbank_procost11;
	$swiftbank_gross12 = $swiftbank_net12-$swiftbank_procost12;
	////////Expenses...///////
	//period-1...
	$swiftbank_exp1= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate1' AND expense_date <='$swiftbank_ldate1' AND category!='Income Tax'");
	$swiftbank_exprow1 = mysqli_fetch_assoc($swiftbank_exp1); 
	$swiftbank_grandexp1 = (float)$swiftbank_exprow1['totalsum'];
	//period-2...
	$swiftbank_exp2= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate2' AND expense_date <='$swiftbank_ldate2' AND category!='Income Tax'");
	$swiftbank_exprow2 = mysqli_fetch_assoc($swiftbank_exp2); 
	$swiftbank_grandexp2 = (float)$swiftbank_exprow2['totalsum'];
	//period-3...
	$swiftbank_exp3= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate3' AND expense_date <='$swiftbank_ldate3' AND category!='Income Tax'");
	$swiftbank_exprow3 = mysqli_fetch_assoc($swiftbank_exp3); 
	$swiftbank_grandexp3 = (float)$swiftbank_exprow3['totalsum'];
	//period-4...
	$swiftbank_exp4= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate4' AND expense_date <='$swiftbank_ldate4' AND category!='Income Tax'");
	$swiftbank_exprow4 = mysqli_fetch_assoc($swiftbank_exp4); 
	$swiftbank_grandexp4 = (float)$swiftbank_exprow4['totalsum'];
	//period-5...
	$swiftbank_exp5= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate5' AND expense_date <='$swiftbank_ldate5' AND category!='Income Tax'");
	$swiftbank_exprow5 = mysqli_fetch_assoc($swiftbank_exp5); 
	$swiftbank_grandexp5 = (float)$swiftbank_exprow5['totalsum'];
	//period-6...
	$swiftbank_exp6= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate6' AND expense_date <='$swiftbank_ldate6' AND category!='Income Tax'");
	$swiftbank_exprow6 = mysqli_fetch_assoc($swiftbank_exp6); 
	$swiftbank_grandexp6 = (float)$swiftbank_exprow6['totalsum'];
	//period-7...
	$swiftbank_exp7= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate7' AND expense_date <='$swiftbank_ldate7' AND category!='Income Tax'");
	$swiftbank_exprow7 = mysqli_fetch_assoc($swiftbank_exp7); 
	$swiftbank_grandexp7 = (float)$swiftbank_exprow7['totalsum'];
	//period-8...
	$swiftbank_exp8= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate8' AND expense_date <='$swiftbank_ldate8' AND category!='Income Tax'");
	$swiftbank_exprow8 = mysqli_fetch_assoc($swiftbank_exp8); 
	$swiftbank_grandexp8 = (float)$swiftbank_exprow8['totalsum'];
	//period-9...
	$swiftbank_exp9= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate9' AND expense_date <='$swiftbank_ldate9' AND category!='Income Tax'");
	$swiftbank_exprow9 = mysqli_fetch_assoc($swiftbank_exp9); 
	$swiftbank_grandexp9 = (float)$swiftbank_exprow9['totalsum'];
	//period-10...
	$swiftbank_exp10= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate10' AND expense_date <='$swiftbank_ldate10' AND category!='Income Tax'");
	$swiftbank_exprow10 = mysqli_fetch_assoc($swiftbank_exp10); 
	$swiftbank_grandexp10 = (float)$swiftbank_exprow10['totalsum'];
	//period-11...
	$swiftbank_exp11= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate11' AND expense_date <='$swiftbank_ldate11' AND category!='Income Tax'");
	$swiftbank_exprow11 = mysqli_fetch_assoc($swiftbank_exp11); 
	$swiftbank_grandexp11 = (float)$swiftbank_exprow11['totalsum'];
	//period-12...
	$swiftbank_exp12= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >='$swiftbank_fdate12' AND expense_date <='$swiftbank_ldate12' AND category!='Income Tax'");
	$swiftbank_exprow12 = mysqli_fetch_assoc($swiftbank_exp12); 
	$swiftbank_grandexp12 = (float)$swiftbank_exprow12['totalsum'];
	////////Earnings before interests and taxes...////////
	$swiftbank_earningsbit1 = $swiftbank_gross1-$swiftbank_grandexp1;
	$swiftbank_earningsbit2 = $swiftbank_gross2-$swiftbank_grandexp2;
	$swiftbank_earningsbit3 = $swiftbank_gross3-$swiftbank_grandexp3;
	$swiftbank_earningsbit4 = $swiftbank_gross4-$swiftbank_grandexp4;
	$swiftbank_earningsbit5 = $swiftbank_gross5-$swiftbank_grandexp5;
	$swiftbank_earningsbit6 = $swiftbank_gross6-$swiftbank_grandexp6;
	$swiftbank_earningsbit7 = $swiftbank_gross7-$swiftbank_grandexp7;
	$swiftbank_earningsbit8 = $swiftbank_gross8-$swiftbank_grandexp8;
	$swiftbank_earningsbit9 = $swiftbank_gross9-$swiftbank_grandexp9;
	$swiftbank_earningsbit10 = $swiftbank_gross10-$swiftbank_grandexp10;
	$swiftbank_earningsbit11 = $swiftbank_gross11-$swiftbank_grandexp11;
	$swiftbank_earningsbit12 = $swiftbank_gross12-$swiftbank_grandexp12;
	////Deposit interests...
	//period-1...
	$swiftbank_depint1= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate1' AND posting_date <='$swiftbank_ldate1'");
	$swiftbank_depintrow1 = mysqli_fetch_assoc($swiftbank_depint1); 
	$swiftbank_granddepint1 = (float)$swiftbank_depintrow1['totalsum'];
	//period-2...
	$swiftbank_depint2= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate2' AND posting_date <='$swiftbank_ldate2'");
	$swiftbank_depintrow2 = mysqli_fetch_assoc($swiftbank_depint2); 
	$swiftbank_granddepint2 = (float)$swiftbank_depintrow2['totalsum'];
	//period-3...
	$swiftbank_depint3= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate3' AND posting_date <='$swiftbank_ldate3'");
	$swiftbank_depintrow3 = mysqli_fetch_assoc($swiftbank_depint3); 
	$swiftbank_granddepint3 = (float)$swiftbank_depintrow3['totalsum'];
	//period-4...
	$swiftbank_depint4= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate4' AND posting_date <='$swiftbank_ldate4'");
	$swiftbank_depintrow4 = mysqli_fetch_assoc($swiftbank_depint4); 
	$swiftbank_granddepint4 = (float)$swiftbank_depintrow4['totalsum'];
	//period-5...
	$swiftbank_depint5= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate5' AND posting_date <='$swiftbank_ldate5'");
	$swiftbank_depintrow5 = mysqli_fetch_assoc($swiftbank_depint5); 
	$swiftbank_granddepint5 = (float)$swiftbank_depintrow5['totalsum'];
	//period-6...
	$swiftbank_depint6= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate6' AND posting_date <='$swiftbank_ldate6'");
	$swiftbank_depintrow6 = mysqli_fetch_assoc($swiftbank_depint6); 
	$swiftbank_granddepint6 = (float)$swiftbank_depintrow6['totalsum'];
	//period-7...
	$swiftbank_depint7= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate7' AND posting_date <='$swiftbank_ldate7'");
	$swiftbank_depintrow7 = mysqli_fetch_assoc($swiftbank_depint7); 
	$swiftbank_granddepint7 = (float)$swiftbank_depintrow7['totalsum'];
	//period-8...
	$swiftbank_depint8= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate8' AND posting_date <='$swiftbank_ldate8'");
	$swiftbank_depintrow8 = mysqli_fetch_assoc($swiftbank_depint8); 
	$swiftbank_granddepint8 = (float)$swiftbank_depintrow8['totalsum'];
	//period-9...
	$swiftbank_depint9= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate9' AND posting_date <='$swiftbank_ldate9'");
	$swiftbank_depintrow9 = mysqli_fetch_assoc($swiftbank_depint9); 
	$swiftbank_granddepint9 = (float)$swiftbank_depintrow9['totalsum'];
	//period-10...
	$swiftbank_depint10= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate10' AND posting_date <='$swiftbank_ldate10'");
	$swiftbank_depintrow10 = mysqli_fetch_assoc($swiftbank_depint10); 
	$swiftbank_granddepint10 = (float)$swiftbank_depintrow10['totalsum'];
	//period-11...
	$swiftbank_depint11= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate11' AND posting_date <='$swiftbank_ldate11'");
	$swiftbank_depintrow11 = mysqli_fetch_assoc($swiftbank_depint11); 
	$swiftbank_granddepint11 = (float)$swiftbank_depintrow11['totalsum'];
	//period-12...
	$swiftbank_depint12= mysqli_query($swiftbank_con,"SELECT SUM(with_int) AS totalsum FROM transactions WHERE posting_date >='$swiftbank_fdate12' AND posting_date <='$swiftbank_ldate12'");
	$swiftbank_depintrow12 = mysqli_fetch_assoc($swiftbank_depint12); 
	$swiftbank_granddepint12 = (float)$swiftbank_depintrow12['totalsum'];
	////////Taxable income...////////
	$swiftbank_taxable1 = $swiftbank_earningsbit1-$swiftbank_granddepint1;
	$swiftbank_taxable2 = $swiftbank_earningsbit2-$swiftbank_granddepint2;
	$swiftbank_taxable3 = $swiftbank_earningsbit3-$swiftbank_granddepint3;
	$swiftbank_taxable4 = $swiftbank_earningsbit4-$swiftbank_granddepint4;
	$swiftbank_taxable5 = $swiftbank_earningsbit5-$swiftbank_granddepint5;
	$swiftbank_taxable6 = $swiftbank_earningsbit6-$swiftbank_granddepint6;
	$swiftbank_taxable7 = $swiftbank_earningsbit7-$swiftbank_granddepint7;
	$swiftbank_taxable8 = $swiftbank_earningsbit8-$swiftbank_granddepint8;
	$swiftbank_taxable9 = $swiftbank_earningsbit9-$swiftbank_granddepint9;
	$swiftbank_taxable10 = $swiftbank_earningsbit10-$swiftbank_granddepint10;
	$swiftbank_taxable11 = $swiftbank_earningsbit11-$swiftbank_granddepint11;
	$swiftbank_taxable12 = $swiftbank_earningsbit12-$swiftbank_granddepint12;
	/////////Periodic income tax...////////
	//period-1...
	$swiftbank_incomet1= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate1' AND expense_date <= '$swiftbank_ldate1' AND category='Income Tax'");
	$swiftbank_incometrow1 = mysqli_fetch_assoc($swiftbank_incomet1); 
	$swiftbank_grandincomet1 = (float)$swiftbank_incometrow1['totalsum'];
	//period-2...
	$swiftbank_incomet2= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate2' AND expense_date <= '$swiftbank_ldate2' AND category='Income Tax'");
	$swiftbank_incometrow2 = mysqli_fetch_assoc($swiftbank_incomet2); 
	$swiftbank_grandincomet2 = (float)$swiftbank_incometrow2['totalsum'];
	//period-3...
	$swiftbank_incomet3= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate3' AND expense_date <= '$swiftbank_ldate3' AND category='Income Tax'");
	$swiftbank_incometrow3 = mysqli_fetch_assoc($swiftbank_incomet3); 
	$swiftbank_grandincomet3 = (float)$swiftbank_incometrow3['totalsum'];
	//period-4...
	$swiftbank_incomet4= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate4' AND expense_date <= '$swiftbank_ldate4' AND category='Income Tax'");
	$swiftbank_incometrow4 = mysqli_fetch_assoc($swiftbank_incomet4); 
	$swiftbank_grandincomet4 = (float)$swiftbank_incometrow4['totalsum'];
	//period-5...
	$swiftbank_incomet5= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate5' AND expense_date <= '$swiftbank_ldate5' AND category='Income Tax'");
	$swiftbank_incometrow5 = mysqli_fetch_assoc($swiftbank_incomet5); 
	$swiftbank_grandincomet5 = (float)$swiftbank_incometrow5['totalsum'];
	//period-6...
	$swiftbank_incomet6= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate6' AND expense_date <= '$swiftbank_ldate6' AND category='Income Tax'");
	$swiftbank_incometrow6 = mysqli_fetch_assoc($swiftbank_incomet6); 
	$swiftbank_grandincomet6 = (float)$swiftbank_incometrow6['totalsum'];
	//period-7...
	$swiftbank_incomet7= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate7' AND expense_date <= '$swiftbank_ldate7' AND category='Income Tax'");
	$swiftbank_incometrow7 = mysqli_fetch_assoc($swiftbank_incomet7); 
	$swiftbank_grandincomet7 = (float)$swiftbank_incometrow7['totalsum'];
	//period-8...
	$swiftbank_incomet8= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate8' AND expense_date <= '$swiftbank_ldate8' AND category='Income Tax'");
	$swiftbank_incometrow8 = mysqli_fetch_assoc($swiftbank_incomet8); 
	$swiftbank_grandincomet8 = (float)$swiftbank_incometrow8['totalsum'];
	//period-9...
	$swiftbank_incomet9= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate9' AND expense_date <= '$swiftbank_ldate9' AND category='Income Tax'");
	$swiftbank_incometrow9 = mysqli_fetch_assoc($swiftbank_incomet9); 
	$swiftbank_grandincomet9 = (float)$swiftbank_incometrow9['totalsum'];
	//period-10...
	$swiftbank_incomet10= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate10' AND expense_date <= '$swiftbank_ldate10' AND category='Income Tax'");
	$swiftbank_incometrow10 = mysqli_fetch_assoc($swiftbank_incomet10); 
	$swiftbank_grandincomet10 = (float)$swiftbank_incometrow10['totalsum'];
	//period-11...
	$swiftbank_incomet11= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate11' AND expense_date <= '$swiftbank_ldate11' AND category='Income Tax'");
	$swiftbank_incometrow11 = mysqli_fetch_assoc($swiftbank_incomet11); 
	$swiftbank_grandincomet11 = (float)$swiftbank_incometrow11['totalsum'];
	//period-12...
	$swiftbank_incomet12= mysqli_query($swiftbank_con,"SELECT SUM(amt) AS totalsum FROM expenses WHERE expense_date >= '$swiftbank_fdate12' AND expense_date <= '$swiftbank_ldate12' AND category='Income Tax'");
	$swiftbank_incometrow12 = mysqli_fetch_assoc($swiftbank_incomet12); 
	$swiftbank_grandincomet12 = (float)$swiftbank_incometrow12['totalsum'];
	//Tax amount...
	$swiftbank_actualTax1 = $swiftbank_grandincomet1*$swiftbank_taxable1/100;
	$swiftbank_actualTax2 = $swiftbank_grandincomet2*$swiftbank_taxable2/100;
	$swiftbank_actualTax3 = $swiftbank_grandincomet3*$swiftbank_taxable3/100;
	$swiftbank_actualTax4 = $swiftbank_grandincomet4*$swiftbank_taxable4/100;
	$swiftbank_actualTax5 = $swiftbank_grandincomet5*$swiftbank_taxable5/100;
	$swiftbank_actualTax6 = $swiftbank_grandincomet6*$swiftbank_taxable6/100;
	$swiftbank_actualTax7 = $swiftbank_grandincomet7*$swiftbank_taxable7/100;
	$swiftbank_actualTax8 = $swiftbank_grandincomet8*$swiftbank_taxable8/100;
	$swiftbank_actualTax9 = $swiftbank_grandincomet9*$swiftbank_taxable9/100;
	$swiftbank_actualTax10 = $swiftbank_grandincomet10*$swiftbank_taxable10/100;
	$swiftbank_actualTax11 = $swiftbank_grandincomet11*$swiftbank_taxable11/100;
	$swiftbank_actualTax12 = $swiftbank_grandincomet12*$swiftbank_taxable12/100;
	////////Net profit or loss...////////
	$swiftbank_annualprolos1 = $swiftbank_taxable1-$swiftbank_actualTax1;
	$swiftbank_annualprolos2 = $swiftbank_taxable2-$swiftbank_actualTax2;
	$swiftbank_annualprolos3 = $swiftbank_taxable3-$swiftbank_actualTax3;
	$swiftbank_annualprolos4 = $swiftbank_taxable4-$swiftbank_actualTax4;
	$swiftbank_annualprolos5 = $swiftbank_taxable5-$swiftbank_actualTax5;
	$swiftbank_annualprolos6 = $swiftbank_taxable6-$swiftbank_actualTax6;
	$swiftbank_annualprolos7 = $swiftbank_taxable7-$swiftbank_actualTax7;
	$swiftbank_annualprolos8 = $swiftbank_taxable8-$swiftbank_actualTax8;
	$swiftbank_annualprolos9 = $swiftbank_taxable9-$swiftbank_actualTax9;
	$swiftbank_annualprolos10 = $swiftbank_taxable10-$swiftbank_actualTax10;
	$swiftbank_annualprolos11 = $swiftbank_taxable11-$swiftbank_actualTax11;
	$swiftbank_annualprolos12 = $swiftbank_taxable12-$swiftbank_actualTax12;
	if(isset($_POST['swiftbank_lthreem'])){
		$swiftbank_threem = true;
	}
	if(isset($_POST['swiftbank_lsixm'])){
		$swiftbank_sixm = true;
	}
	if(isset($_POST['swiftbank_ltwelvem'])){
		$swiftbank_twelvem = true;
	}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Accounts Overview</h1>
            <ol class="breadcrumb">
			<div class="btn-group mb-1">
                    <button class="btn bg-gradient-danger text-white dropdown-toggle" type="button" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-history"></i> Browse Archive
                    </button>
                    <div class="dropdown-menu bg-gradient-danger">
					  <a href="#" class="btn btn-block bg-gradient-danger text-white" data-toggle="modal" data-target="#browseArchive" id="#modalLong">By months</a>
                      <form action="" method="post">
					  <button type="submit" class="dropdown-item btn btn-block bg-gradient-danger text-white" name="swiftbank_lthreem">Last 3 months</button>
					  <button type="submit" class="dropdown-item" name="swiftbank_lsixm">Last 6 months</button>
					  <button type="submit" class="dropdown-item" name="swiftbank_ltwelvem">Last 12 months</button>
					  </form>
                    </div>
            </div>
            </ol>

          </div>
          <!-- Row -->
				<?php if($swiftbank_thisday == false): ?>
				<div class="col-sm-12">
				<div class="card">
				<div class="table-responsive p-3">
				  <div class="card-body border-top">
					<div class="card-body">
						<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Current</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Last 3 Months</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Last 6 Months</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="last12m" data-toggle="tab" href="#last12m" role="tab" aria-controls="last12m" aria-selected="false">Last 12 Months</a>
							</li>
						</ul>
						<div class="tab-content" id="myTabContent">
							<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
								<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">THIS MONTH</h6>
                </div>
				<br>
					<!-- Area Chart -->
					<div class="col-xl-12 col-lg-7">
					  <div class="card mb-4">
						<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
						  <h6 class="m-0 font-weight-regular">Income Flow</h6>
						</div>
						<div class="card-body">
						  <div class="chart-area">
							<canvas id="myAreaChartflow"></canvas>
						  </div>
						</div>
					  </div>
					</div>
				<!--- revenue stream --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>REVENUE STREAM</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th class="text-dark">Net Revenue</th>
                        <th><span class="float-right text-dark"><?php echo number_format((float)$swiftbank_netrevenue); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-danger">Cost of Products</th>
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-success">Gross Profit</th>
                        <th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan); ?></span></th>
                      </tr>
                    </tfoot>
					
                    <tbody>
						<tr>
						<td>Loan Products</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan); ?></span></td>
						 </tr>
						 <tr>
						<td>Repayments</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal); ?></span></td>
						 </tr>
						 <tr>
						<td>Transaction Fees</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal); ?></span></td>
						 </tr>
					 </tbody>
                  </table>
				  <!--- end revenue stream --->
				  <br>
				  <!--- expenses --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>EXPENSES</th>
                        <th>Description</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      <tr>
                        <th>Total Expenses</th>
                        <th></th>
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
				  /// the rules begin...
					$swiftbank_currentDate = date('Y-m-d');
					$swiftbank_dt = $swiftbank_currentDate;
					$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
					$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
					//fetching report...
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
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt)."</span></td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
				  <!--- end expenses --->
				  <br>
				  <!--- earnings before interest & taxes --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th></th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-success">Earnings Before Interest & Taxes</td>
						<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <!--- end earnings before interests and taxes --->
				  <br>
				  <!--- deposit interest --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>INTERESTS & TAXES</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-danger">Deposit Interest</td>
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal); ?></span></td>
						</tr>
						<tr>
						<td class="text-success">Taxable Income</td>
						<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome); ?></span></td>
						</tr>
						<tr>
						<td class="text-danger">Income Taxes (<?php echo $swiftbank_inctaxtotal; ?>%)</td>
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <br>
				  <table class="table align-items-center table-flush table-bordered">
					<tfoot class="card-header bg-gradient-success text-white card-block align-items-center justify-content-between">
                      <tr>
                        <th>NET PROFIT/LOSS</th>
                        <th>-</th>
                        <th>-</th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit); ?></span></th>
                      </tr>
                    </tfoot>
					</table>
					
				  <!--- statistics --->
				<br>
				<br>
				<div class="col-sm-12">
				<h5 class="mb-3">Miscellenous</h5>
				<div class="card">
					<div class="card-body">
						<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Loan Products</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Branch</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Ledger</a>
							</li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">PRODUCT STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>PRODUCT</th>
									<th><span class="float-right">FREQUENCY</span></th>
									<th><span class="float-right">DISBURSED</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									$swiftbank_currentDate = date('Y-m-d');
									$swiftbank_dt = $swiftbank_currentDate;
									$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
									$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
									//fetching report...
									$swiftbank_lpdsquery = "SELECT * FROM loanpds";
									$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
									while($swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdsresults)){
										$swiftbank_lpdsid = $swiftbank_lpdsrow['id'];
										$swiftbank_lpdsname = $swiftbank_lpdsrow['swiftbank_lpdsname'];
										//product count...
										$swiftbank_lpcountresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE loantype='$swiftbank_lpdsname' AND startdate >'$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_lpcountusers = $swiftbank_lpcountresult->fetch_row();
										//disbursed...
										$swiftbank_principaldisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE loantype='$swiftbank_lpdsname' AND startdate >'$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_principaldisbrow = mysqli_fetch_assoc($swiftbank_principaldisb); 
										$swiftbank_principalloandisb = (float)$swiftbank_principaldisbrow['totalsum'];
										if($swiftbank_principalloandisb <= '0'){
											$swiftbank_principalloandisb = '0';
										}
										//payments...
										$swiftbank_principalpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE loantype='$swiftbank_lpdsname' AND posting_date >'$swiftbank_fdate' AND status='Verified!'");
										$swiftbank_principalpaidrow = mysqli_fetch_assoc($swiftbank_principalpaid); 
										$swiftbank_principalloanpaid = (float)$swiftbank_principalpaidrow['totalsum'];
										if($swiftbank_principalloanpaid <= '0'){
											$swiftbank_principalloanpaid = '0';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_lpdsname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_lpcountusers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
								<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">BRANCH STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>BRANCH</th>
									<th><span class="float-right">CUSTOMERS</span></th>
									<th><span class="float-right">LOAN</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									$swiftbank_currentDate = date('Y-m-d');
									$swiftbank_dt = $swiftbank_currentDate;
									$swiftbank_fdate = date("Y-m-01", strtotime($swiftbank_dt));
									$swiftbank_ldate = date("Y-m-t", strtotime($swiftbank_dt));
									//fetching report...
									$swiftbank_bquery = "SELECT * FROM brancches";
									$swiftbank_combranch = mysqli_query($swiftbank_con,$swiftbank_bquery);
									while($swiftbank_brow = mysqli_fetch_array($swiftbank_combranch)){
										$swiftbank_branchid = $swiftbank_brow['id'];
										$swiftbank_branchname = $swiftbank_brow['branchname'];
										$swiftbank_branchcode = $swiftbank_brow['branchcode'];
										//user count...
										$swiftbank_userbra = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE posting_date >'$swiftbank_fdate' AND branch='$swiftbank_branchname'");
										$swiftbank_brausers = $swiftbank_userbra->fetch_row();
										//disbursed...
										$swiftbank_branchdisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE branch='$swiftbank_branchname' AND startdate >'$swiftbank_fdate' AND status='Approved!'");
										$swiftbank_branchdisbrow = mysqli_fetch_assoc($swiftbank_branchdisb); 
										$swiftbank_branchloandisb = (float)$swiftbank_branchdisbrow['totalsum'];
										if($swiftbank_branchloandisb <= '0'){
											$swiftbank_branchloandisb = '-';
										}
										//payments...
										$swiftbank_branchpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE lbranch='$swiftbank_branchname' AND posting_date >'$swiftbank_fdate' AND status='Verified!'");
										$swiftbank_branchpaidrow = mysqli_fetch_assoc($swiftbank_branchpaid); 
										$swiftbank_branchloanpaid = (float)$swiftbank_branchpaidrow['totalsum'];
										if($swiftbank_branchloanpaid <= '0'){
											$swiftbank_branchloanpaid = '-';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_branchname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_brausers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
								<table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								  <tr>
									<th>CUSTOMER SAVINGS</th>
									<th><span class="float-right">Amount</span></th>
								  </tr>
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  
								</tfoot>
									<tbody>
									<tr>
									<td class="text-danger">Deposits/Interests</td>
									<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums); ?></span></td>
									</tr>
									<tr>
									<td class="text-success">Withdrawals/Transfers</td>
									<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal); ?></span></td>
									</tr>
									<tr>
									<td class="text-danger">Ledger Balance</td>
									<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance); ?></span></td>
									</tr>
									</tbody>
									</table>
										</div>
									</div>
								</div>
							</div>
						</div>
							</div>
							<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
								<!---- three months int begins---->
				  <div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">LAST THREE (3) MONTHS</h6>
                </div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
						<td class='text-left'>Loan</td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>Repayment</td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>T/Fees</td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left'>Net Revenue</td>
	                    <td><?php echo number_format((float)$swiftbank_net1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Products Cost</td>
	                    <td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Profit</td>
	                    <td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Expenses</td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Earnings</td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Deposit Interests</td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Taxable Income</td>
	                    <td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Income Tax</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
					</tr>
					<tr class="bg-secondary text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
					</tr>
					</tbody>
					</table>
					</div>
					<div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
					<!---- last sm begins --->
					<div class="card-header bg-secondary card-block align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-light">LAST SIX (6) MONTHS</h6>
					</div>
					<br>
					<!-- Area Chart -->
					<div class="col-xl-12 col-lg-7">
					  <div class="card mb-4">
						<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
						  <h6 class="m-0 font-weight-regular"><?php echo $swiftbank_coreMonth6; ?> to <?php echo $swiftbank_coreMonth1; ?></h6>
						</div>
						<div class="card-body">
						  <div class="chart-area">
							<canvas id="myAreaChart"></canvas>
						  </div>
						</div>
					  </div>
					</div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
						<td class='text-left'>Loan</td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>Repayment</td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>T/Fees</td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left'>Net Revenue</td>
	                    <td><?php echo number_format((float)$swiftbank_net1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Products Cost</td>
	                    <td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Profit</td>
	                    <td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Expenses</td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Earnings</td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Deposit Interests</td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Taxable Income</td>
	                    <td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Income Tax</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6); ?>)</td>
					</tr>
					<tr class="bg-secondary text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6); ?></td>
					</tr>
					</tbody>
					</table>
					</div>
					<div class="tab-pane fade" id="last12m" role="tabpanel" aria-labelledby="last12m">
					<!---- last tm begins ---->
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">LAST ONE (1) YEAR</h6>
                </div>
					<table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                      <tr class='text-right'>
                        <th class='text-left'>INCOME STREAM</th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
						<th><?php echo $swiftbank_coreMonth7; ?></th>
                        <th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth10; ?></th>
                        <th><?php echo $swiftbank_coreMonth11; ?></th>
						<th><?php echo $swiftbank_coreMonth12; ?></th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr class='text-right'>
                        <th></th>
                        <th><?php echo $swiftbank_coreMonth1; ?></th>
                        <th><?php echo $swiftbank_coreMonth2; ?></th>
						<th><?php echo $swiftbank_coreMonth3; ?></th>
						<th><?php echo $swiftbank_coreMonth4; ?></th>
                        <th><?php echo $swiftbank_coreMonth5; ?></th>
						<th><?php echo $swiftbank_coreMonth6; ?></th>
						<th><?php echo $swiftbank_coreMonth7; ?></th>
                        <th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth8; ?></th>
						<th><?php echo $swiftbank_coreMonth10; ?></th>
                        <th><?php echo $swiftbank_coreMonth11; ?></th>
						<th><?php echo $swiftbank_coreMonth12; ?></th>
                      </tr>
                    </tfoot>
                    <tbody>
					 <tr class='text-right'>
						<td class='text-left'>Loan</td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandloan11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandloan12); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>Repayment</td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandlpay11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandlpay12); ?></td>
					</tr>
					<tr class='text-right'>
						<td class='text-left'>T/Fees</td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge2); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge4); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge8); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge10); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandtcharge11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandtcharge12); ?></td>
					</tr>
					<tr class="text-dark text-right">
						<td class='text-left'>Net Revenue</td>
	                    <td><?php echo number_format((float)$swiftbank_net1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net2); ?></td>
						<td><?php echo number_format((float)$swiftbank_net3); ?></td>
						<td><?php echo number_format((float)$swiftbank_net4); ?></td>
						<td><?php echo number_format((float)$swiftbank_net5); ?></td>
						<td><?php echo number_format((float)$swiftbank_net6); ?></td>
						<td><?php echo number_format((float)$swiftbank_net7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_net8); ?></td>
						<td><?php echo number_format((float)$swiftbank_net9); ?></td>
						<td><?php echo number_format((float)$swiftbank_net10); ?></td>
						<td><?php echo number_format((float)$swiftbank_net11); ?></td>
						<td><?php echo number_format((float)$swiftbank_net12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Products Cost</td>
	                    <td><?php echo number_format((float)$swiftbank_procost1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost2); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost3); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost4); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost5); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost6); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_procost8); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost9); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost10); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost11); ?></td>
						<td><?php echo number_format((float)$swiftbank_procost12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Profit</td>
	                    <td><?php echo number_format((float)$swiftbank_gross1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross2); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross3); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross4); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross5); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross6); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_gross8); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross9); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross10); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross11); ?></td>
						<td><?php echo number_format((float)$swiftbank_gross12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Expenses</td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp2); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp3); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp4); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp5); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp6); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_grandexp8); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp9); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp10); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp11); ?></td>
						<td><?php echo number_format((float)$swiftbank_grandexp12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Gross Earnings</td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit2); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit3); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit4); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit5); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit6); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_earningsbit8); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit9); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit10); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit11); ?></td>
						<td><?php echo number_format((float)$swiftbank_earningsbit12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Deposit Interests</td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint2); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint3); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint4); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint5); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint6); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_granddepint8); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint9); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint10); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint11); ?></td>
						<td><?php echo number_format((float)$swiftbank_granddepint12); ?></td>
					</tr>
					<tr class="text-success text-right">
						<td class='text-left'>Taxable Income</td>
	                    <td><?php echo number_format((float)$swiftbank_taxable1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable2); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable3); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable4); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable5); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable6); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_taxable8); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable9); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable10); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable11); ?></td>
						<td><?php echo number_format((float)$swiftbank_taxable12); ?></td>
					</tr>
					<tr class="text-danger text-right">
						<td class='text-left'>Income Tax</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet1); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax1); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet2); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax2); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet3); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax3); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet4); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax4); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet5); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax5); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet6); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax6); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet7); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax7); ?>)</td>
	                    <td><?php echo number_format((float)$swiftbank_grandincomet8); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax8); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet9); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax9); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet10); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax10); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet11); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax11); ?>)</td>
						<td><?php echo number_format((float)$swiftbank_grandincomet12); ?>%<br>(<?php echo number_format((float)$swiftbank_actualTax12); ?>)</td>
					</tr>
					<tr class="bg-secondary text-white text-right">
						<td class='text-left'>NET PROFIT/LOSS</td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos1); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos2); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos3); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos4); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos5); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos6); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos7); ?></td>
	                    <td><?php echo number_format((float)$swiftbank_annualprolos8); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos9); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos10); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos11); ?></td>
						<td><?php echo number_format((float)$swiftbank_annualprolos12); ?></td>
					</tr>
					</tbody>
					</table>
					</div>
					
					
						</div>
					</div>
				</div>
			</div>
					<?php else: ?>
				<div class="card-header bg-secondary card-block align-items-center justify-content-between">
                 <h6 class="m-0 font-weight-bold text-light">FOR THE PERIOD OF <?php echo $swift_from; ?> TO <?php echo $swift_to; ?></h6>
                </div>
				<!--- revenue stream --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead>
                      <tr>
                        <th>REVENUE STREAM</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header bg-light card-block align-items-center justify-content-between">
                      <tr>
                        <th class="text-success">Net Revenue</th>
                        <th><span class="float-right text-success"><?php echo number_format((float)$swiftbank_netrevenue); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-danger">Less Cost of Products</th>
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_principalloan); ?></span></th>
                      </tr>
					  <tr>
                        <th class="text-success">Gross Profit</th>
                        <th><span class="float-right text-success"><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan); ?></span></th>
                      </tr>
                    </tfoot>
					
                    <tbody>
						<tr>
						<td>Loan Products</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_principalloan); ?></span></td>
						 </tr>
						 <tr>
						<td>Repayments</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_repaytotal); ?></span></td>
						 </tr>
						 <tr>
						<td>Transaction Fees</td>
						<td><span class='float-right'><?php echo number_format((float)$swiftbank_chargetotal); ?></span></td>
						 </tr>
					 </tbody>
                  </table>
				  <!--- end revenue stream --->
				  <br>
				  <!--- expenses --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>EXPENSES</th>
                        <th>Description</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      <tr>
                        <th>Less Total Expenses</th>
                        <th></th>
                        <th><span class="float-right text-danger"><?php echo number_format((float)$swiftbank_totalexp); ?></span></th>
                      </tr>
                    </tfoot>
                    <tbody>
				  <?php 
					//fetching report...
					$swiftbank_expquery = "SELECT * FROM expenses WHERE expense_date >= '$swiftbank_from' AND expense_date <= '$swiftbank_to' AND category!='Income Tax'";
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
							echo "<td><span class='float-right'>".number_format((float)$swiftbank_expamt)."</span></td>";
						  echo "</tr>";
						}
					?>
					 </tbody>
                  </table>
				  <!--- end expenses --->
				  <br>
				  <!--- earnings before interest & taxes --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th></th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-success">Earnings Before Interest & Taxes</td>
						<td><span class='float-right text-success'><?php echo number_format($swiftbank_netrevenue-$swiftbank_principalloan-$swiftbank_totalexp); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <!--- end earnings before interests and taxes --->
				  <br>
				  <!--- deposit interest --->
                  <table class="table align-items-center table-flush table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th>INTERESTS & TAXES</th>
                        <th><span class="float-right">Amount</span></th>
                      </tr>
                    </thead>
                    <tfoot class="card-header card-block align-items-center justify-content-between text-danger">
                      
                    </tfoot>
                    <tbody>
				 
						<tr>
						<td class="text-danger">Less Deposit Interest</td>
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_interesttotal); ?></span></td>
						</tr>
						<tr>
						<td class="text-success">Taxable Income</td>
						<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_taxableIncome); ?></span></td>
						</tr>
						<tr>
						<td class="text-danger">Less Income Taxes (<?php echo $swiftbank_inctaxtotal; ?>%)</td>
						<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_actualTax); ?></span></td>
						</tr>
					 </tbody>
                  </table>
				  <br>
				  <table class="table align-items-center table-flush table-bordered">
					<tfoot class="card-header bg-gradient-success text-white card-block align-items-center justify-content-between">
                      <tr>
                        <th>NET PROFIT/LOSS</th>
                        <th>-</th>
                        <th>-</th>
                        <th><span class="float-right"><?php echo number_format((float)$swiftbank_netProfit); ?></span></th>
                      </tr>
                    </tfoot>
					</table>
					<br>
				<br>
				<div class="col-sm-12">
				<h5 class="mb-3">Miscellenous</h5>
				<div class="card">
					<div class="card-body">
						<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Loan Products</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Branch</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Ledger</a>
							</li>
						</ul>
						<!-- monthly stats -->
						<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">PRODUCT STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>PRODUCT</th>
									<th><span class="float-right">FREQUENCY</span></th>
									<th><span class="float-right">DISBURSED</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
									//fetching report...
									$swiftbank_lpdsquery = "SELECT * FROM loanpds";
									$swiftbank_lpdsresults = mysqli_query($swiftbank_con,$swiftbank_lpdsquery);
									while($swiftbank_lpdsrow = mysqli_fetch_array($swiftbank_lpdsresults)){
										$swiftbank_lpdsid = $swiftbank_lpdsrow['id'];
										$swiftbank_lpdsname = $swiftbank_lpdsrow['swiftbank_lpdsname'];
										//product count...
										$swiftbank_lpcountresult = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `borrowers` WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_lpcountusers = $swiftbank_lpcountresult->fetch_row();
										//disbursed...
										$swiftbank_principaldisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE loantype='$swiftbank_lpdsname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_principaldisbrow = mysqli_fetch_assoc($swiftbank_principaldisb); 
										$swiftbank_principalloandisb = (float)$swiftbank_principaldisbrow['totalsum'];
										if($swiftbank_principalloandisb <= '0'){
											$swiftbank_principalloandisb = '0';
										}
										//payments...
										$swiftbank_principalpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE loantype='$swiftbank_lpdsname' AND posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND status='Verified!'");
										$swiftbank_principalpaidrow = mysqli_fetch_assoc($swiftbank_principalpaid); 
										$swiftbank_principalloanpaid = (float)$swiftbank_principalpaidrow['totalsum'];
										if($swiftbank_principalloanpaid <= '0'){
											$swiftbank_principalloanpaid = '0';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_lpdsname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_lpcountusers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_principalloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
								<div class="card-header bg-secondary card-block align-items-center justify-content-between">
							 <h6 class="m-0 font-weight-bold text-light">BRANCH STATISTICS</h6>
							</div>
							  <table class="table align-items-center table-flush table-bordered">
								<thead class="thead-light">
								</thead>
								<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
								  <thead class="thead-light">
								  <tr>
									<th>BRANCH</th>
									<th><span class="float-right">CUSTOMERS</span></th>
									<th><span class="float-right">LOAN</span></th>
									<th><span class="float-right">RECEIVED</span></th>
								  </tr>
								</thead>
								</tfoot>
								<tbody>
								<?php 
								  /// the rules begin...
									//fetching report...
									$swiftbank_bquery = "SELECT * FROM brancches";
									$swiftbank_combranch = mysqli_query($swiftbank_con,$swiftbank_bquery);
									while($swiftbank_brow = mysqli_fetch_array($swiftbank_combranch)){
										$swiftbank_branchid = $swiftbank_brow['id'];
										$swiftbank_branchname = $swiftbank_brow['branchname'];
										$swiftbank_branchcode = $swiftbank_brow['branchcode'];
										//user count...
										$swiftbank_userbra = mysqli_query($swiftbank_con,"SELECT COUNT(*) AS id FROM `users` WHERE posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND branch='$swiftbank_branchname'");
										$swiftbank_brausers = $swiftbank_userbra->fetch_row();
										//disbursed...
										$swiftbank_branchdisb= mysqli_query($swiftbank_con,"SELECT SUM(approvedAmount) AS totalsum FROM borrowers WHERE branch='$swiftbank_branchname' AND startdate >= '$swiftbank_from' AND startdate <= '$swiftbank_to' AND status='Approved!'");
										$swiftbank_branchdisbrow = mysqli_fetch_assoc($swiftbank_branchdisb); 
										$swiftbank_branchloandisb = (float)$swiftbank_branchdisbrow['totalsum'];
										if($swiftbank_branchloandisb <= '0'){
											$swiftbank_branchloandisb = '-';
										}
										//payments...
										$swiftbank_branchpaid= mysqli_query($swiftbank_con,"SELECT SUM(paymentRequest) AS totalsum FROM payment WHERE lbranch='$swiftbank_branchname' AND posting_date >= '$swiftbank_from' AND posting_date <= '$swiftbank_to' AND status='Verified!'");
										$swiftbank_branchpaidrow = mysqli_fetch_assoc($swiftbank_branchpaid); 
										$swiftbank_branchloanpaid = (float)$swiftbank_branchpaidrow['totalsum'];
										if($swiftbank_branchloanpaid <= '0'){
											$swiftbank_branchloanpaid = '-';
										}
									  echo "<tr>";
										echo "<td class='text-danger'>".$swiftbank_branchname."</td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_brausers[0]."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloandisb."</span></td>";
										echo "<td><span class='float-right text-danger'>".$swiftbank_branchloanpaid."</span></td>";
										echo "</tr>";
										}
									?>
								 </tbody>
							  </table>
							</div>
							<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
								<table class="table align-items-center table-flush table-bordered">
							<thead class="thead-light">
							  <tr>
								<th>CUSTOMER SAVINGS</th>
								<th><span class="float-right">Amount</span></th>
							  </tr>
							</thead>
							<tfoot class="card-header card-block align-items-center justify-content-between text-danger">
							  
							</tfoot>
								<tbody>
								<tr>
								<td class="text-danger">Deposits/Interests</td>
								<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_depssums1); ?></span></td>
								</tr>
								<tr>
								<td class="text-success">Withdrawals/Transfers</td>
								<td><span class='float-right text-success'><?php echo number_format((float)$swiftbank_actualwithdrawal1); ?></span></td>
								</tr>
								<tr>
								<td class="text-danger">Ledger Balance</td>
								<td><span class='float-right text-danger'><?php echo number_format((float)$swiftbank_ledgerbalance1); ?></span></td>
								</tr>
								</tbody>
								</table>
								</div>
								</div>
							</div>
						</div>
					</div>
					</div>
                </div>
				  <?php endif; ?>
				  <br>
				  </div>
				  
          <!--Row-->
        </div>
		<br>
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
				<button class="btn btn-primary  btn-space btn-block" name="swiftbank_searcharchive" type="submit"><i class="fas fa-check-circle"></i> Generate</button>
				</form>
				</div>
              </div>
            </div>
          </div>
		  <!---- end archive form ---->
        <!---Container Fluid ends-->
      </div>
<script src="vendor/chart.js/Chart.min.js"></script>
<?php include('inflow.php'); ?>
<?php include('aybc.php'); ?>
<?php include('footer.php'); ?>