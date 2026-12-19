<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_failed_ ??= null;
date_default_timezone_set('Africa/Lagos');
$swiftbank_transcode = mt_rand();
//approve withdrawal...
if(isset($_POST['swiftbank_approve'])){
	$swiftbank_id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$swiftbank_email = filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$withdrawalAmount = filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
	//getting money deposited so far...
	$swiftbank_dep= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_email'");
	$swiftbank_deprows = mysqli_fetch_assoc($swiftbank_dep); 
	$swiftbank_depsums = $swiftbank_deprows['totalsum'];
	//reersed transfers...this subtracts reversed amt from actual deposit to balance actual user deposit fig, otherwise total deposit will increment, though account balance remains correct
	$revbalresult= mysqli_query($swiftbank_con,"SELECT SUM(depositeAmount) AS totalsum FROM transactions WHERE email='$swiftbank_email' AND pending='Reversed'");
	$revrow = mysqli_fetch_assoc($revbalresult); 
	$reversedsum = $revrow['totalsum'];
	//so total deposit..
	$totdeposit = $swiftbank_depsums-$reversedsum;
	//getting money withdrawn so far...
	$swiftbank_with= mysqli_query($swiftbank_con,"SELECT SUM(withdrawalAmount) AS totalsum FROM transactions WHERE user_id='$swiftbank_id' AND statuse='Completed'");
	$swiftbank_withrows = mysqli_fetch_assoc($swiftbank_with); 
	$swiftbank_withsums = (float)$swiftbank_withrows['totalsum'];
	//getting money transfered so far...
	$swiftbank_transf= mysqli_query($swiftbank_con,"SELECT SUM(sent) AS totalsum FROM transactions WHERE email='$swiftbank_email'");
	$swiftbank_transfrows = mysqli_fetch_assoc($swiftbank_transf); 
	$swiftbank_transfsums = (float)$swiftbank_transfrows['totalsum'];
	//getting other transaction fees...
	$transactresult= mysqli_query($swiftbank_con,"SELECT SUM(swift_amt) AS totalsum FROM otification WHERE accno='$swiftbank_email'");
	$transactrow = mysqli_fetch_assoc($transactresult); 
	$transactsum = $transactrow['totalsum'];
	//minimum balance...
	$minresult= mysqli_query($swiftbank_con,"SELECT SUM(minbal) AS totalsum FROM settings");
	$minrow = mysqli_fetch_assoc($minresult); 
	$minsum = $minrow['totalsum'];
	//Account balance//
	$swiftbank_exps = $swiftbank_withsums+$swiftbank_transfsums+$transactsum+$minsum;
	$swiftbank_accbalance = $swiftbank_depsums-$swiftbank_exps;
	if($withdrawalAmount<=$swiftbank_accbalance){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$depositeAmount = filter_var($_POST['swiftbank_depositeAmount'], FILTER_SANITIZE_STRING);
	$withdrawalAmount = filter_var($_POST['swiftbank_withdrawalAmount'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_statuse'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_pending'], FILTER_SANITIZE_STRING);
	$interest = filter_var($_POST['swiftbank_interest'], FILTER_SANITIZE_STRING);
	$interestr = filter_var($_POST['swiftbank_interestr'], FILTER_SANITIZE_STRING);
	$sfname = $_SESSION['swiftbank_fname'];
	$slname = $_SESSION['swiftbank_lname'];
	$transby = "$sfname ' '$slname";
	$transcode = "WR-$swiftbank_transcode";
	$tbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$depositeAmount', withdrawalAmount='$withdrawalAmount', id='$id', interest='$interest', interestr='$interestr', statuse='$statuse', pending='$pending', transby='$transby', transcode='$transcode', tbranch='$tbranch' WHERE id='$id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Withdrawal approved';
	}
	}else{
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
	$withdrawalAmount = filter_var($_POST['swiftbank_declineWithdrawal'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_declineStatuse'], FILTER_SANITIZE_STRING);
	$cmt = 'INSUFFICIENT_FUND';
	$sfname = $_SESSION['swiftbank_fname'];
	$slname = $_SESSION['swiftbank_lname'];
	$transby = "$sfname ' '$slname";
	$tbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET pending='$pending', withdrawalAmount='$withdrawalAmount', statuse='$statuse', cmt='$cmt', transby='$transby', tbranch='$tbranch' WHERE id='$id'");
	$swiftbank_failed_ = true;
	$swiftbank_alert_ = 'Withdrawal failed due to INSUFFICIENT_FUND';
	}
}
if(isset($_POST['swiftbank_decline'])){//declining withdrawal...
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
	$withdrawalAmount = filter_var($_POST['swiftbank_declineWithdrawal'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_declineStatuse'], FILTER_SANITIZE_STRING);
	$cmt = filter_var($_POST['swiftbank_cmt'], FILTER_SANITIZE_STRING);
	$sfname = $_SESSION['swiftbank_fname'];
	$slname = $_SESSION['swiftbank_lname'];
	$transby = "$sfname ' '$slname";
	$tbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET pending='$pending', withdrawalAmount='$withdrawalAmount', statuse='$statuse', cmt='$cmt', transby='$transby', tbranch='$tbranch' WHERE id='$id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Withdrawal declined';
}
}
if(isset($_GET['url'])){
$swift_msg = $_GET['url'];
$swiftbank_useralert = mysqli_query($swiftbank_con,"UPDATE otification SET status='0' WHERE type='Trans'");//Updatng status as read...
if($swiftbank_useralert){
	echo '<script>window.location="withdrawalr"</script>';
	}
}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Pending Withdrawal Requests</h1>
            <ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="./" class="btn btn-secondary btn-sm"><i class="fas fa-plus-circle"></i> Declined Loans</a></li>
            <li class="breadcrumb-item"><a href="newloan" class="btn btn-warning btn-sm"><i class="fas fa-plus-circle"></i> Add New Loan</a></li>
            </ol>
          </div>
			<?php if($swiftbank_failed_ == true): ?>
			<div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                    <?php echo $swiftbank_alert_; ?>
            </div>
			<?php else: ?>
			<?php endif; ?>
          <!-- Row -->
          <div class="row">
            <!-- Customers DataTable starts -->
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
				<form action='' method='post'>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Method</th>
						<th>Date</th>
						<th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Method</th>
						<th>Date</th>
						<th>Status</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					
					<?php
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE type='Withdrawal' AND pending='Pending' AND statuse!='Withdrawn' ORDER BY id DESC ");
								$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
									if($swiftbank_num>0)
											{
												foreach($swiftbank_ret as $swiftbank_ret)
													{ ?>
	                                            <form action="withdrawalr.php" method="post" >
	                                            <tr>
	                                                <td hidden><?php echo $swiftbank_ret['id']; ?></td>
													<td><?php echo $swiftbank_ret['user'];?></td>
	                                                <td>
														<?php echo $swiftbank_ret['depositRequest'];?><?php echo $swiftbank_ret['withdrawalRequest'];?>
	                                                </td>
	                                                <td><?php echo $swiftbank_ret['method'];?></td>
	                                                <td><?php echo $swiftbank_ret['posting_date'];?></td>
													<td><?php echo $swiftbank_ret['statuse'];?><?php echo $swiftbank_ret['pending'];?></td>
	                                                <td>
														<a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Conf<?php echo $swiftbank_ret['id'];?>" id="#modalLong"><i class="fas fa-check"></i></a>
														<a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Dec<?php echo $swiftbank_ret['id'];?>" id="#modalLong"><i class="fas fa-times"></i></a>
														<a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#bnkInfo<?php echo $swiftbank_ret['id'];?>" id="#modalLong"><i class="fas fa-eye"></i></a>
	                                                  <div class="modal fade" id="bnkInfo<?php echo $swiftbank_ret['id'];?>" tabindex="-1" role="dialog"
														aria-labelledby="exampleModalLongTitle" aria-hidden="true">
														<div class="modal-dialog" role="document">
														  <div class="modal-content">
															<div class="modal-header bg-gradient-secondary text-white">
															  <h5 class="modal-title" id="exampleModalLongTitle">Local Bank Info</h5>
															  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															  </button>
															</div>
															<div class="modal-body">
															<form action="" method="post">
															Bank Name: <?php echo $swiftbank_ret['bnk'];?><br>
															Account Name: <?php echo $swiftbank_ret['accname'];?><br>
															Account Number: <?php echo $swiftbank_ret['bnkaccno'];?>
															</form>
															</div>
														  </div>
														</div>
													  </div>
													  
													  <div class="modal fade" id="Conf<?php echo $swiftbank_ret['id'];?>" tabindex="-1" role="dialog"
														aria-labelledby="exampleModalLongTitle" aria-hidden="true">
														<div class="modal-dialog" role="document">
														  <div class="modal-content">
															<div class="modal-header bg-gradient-secondary text-white">
															  <h5 class="modal-title" id="exampleModalLongTitle">Approve Transaction</h5>
															  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															  </button>
															</div>
															<div class="modal-body">
															<form action="" method="post">
															Confirm withdrawal of <span class="text-danger"><?php echo $swiftbank_ret['withdrawalRequest'];?></span> into <?php echo $swiftbank_ret['user'];?>'s local bank?
															<br>
															<input hidden name="swiftbank_id" value="<?php echo $swiftbank_ret['id']; ?>">
															<input hidden name="swiftbank_email" value="<?php echo $swiftbank_ret['email']; ?>">
															<input hidden value="<?php echo $swiftbank_ret['depositRequest'];?>" name="swiftbank_depositeAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['withdrawalRequest'];?>" name="swiftbank_withdrawalAmount"> 
															<input hidden value="Completed" name="swiftbank_statuse">
															<!--decline request-->
															<input hidden value="Declined" name="swiftbank_declined">
															<input hidden value="" name="swiftbank_declineWithrawal">
															<input hidden value="" name="swiftbank_declineStatuse">
															<!--end-->
															<input hidden value="" name="swiftbank_pending">
															<input hidden value="1" name="swiftbank_status">
															<br>
															<button type="submit" name="swiftbank_approve" class="btn btn-success btn-sm float-right"><i class="fas fa-check"></i> Yes, Continue</button>
															</form>
															</div>
														  </div>
														</div>
													  </div>
													  
													  <div class="modal fade" id="Dec<?php echo $swiftbank_ret['id'];?>" tabindex="-1" role="dialog"
														aria-labelledby="exampleModalLongTitle" aria-hidden="true">
														<div class="modal-dialog" role="document">
														  <div class="modal-content">
															<div class="modal-header bg-gradient-secondary text-white">
															  <h5 class="modal-title" id="exampleModalLongTitle">Decline Transaction</h5>
															  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															  </button>
															</div>
															<div class="modal-body">
															<form action="" method="post">
															Decline withdrawal request of <span class="text-danger"><?php echo $swiftbank_ret['withdrawalRequest'];?></span> from <?php echo $swiftbank_ret['user'];?>?
															<br><br>
															<input type="text" class="form-control" name="swiftbank_cmt" placeholder="Comment">
															<input hidden name="swiftbank_id" value="<?php echo $swiftbank_ret['id']; ?>">
															<input hidden value="<?php echo $swiftbank_ret['depositRequest'];?>" name="swiftbank_depositeAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['withdrawalRequest'];?>" name="swiftbank_withdrawalAmount"> 
															<input hidden value="Completed" name="swiftbank_statuse">
															<!--decline request-->
															<input hidden value="Declined" name="swiftbank_declined">
															<input hidden value="" name="swiftbank_declineWithrawal">
															<input hidden value="" name="swiftbank_declineStatuse">
															<!--end-->
															<input hidden value="" name="swiftbank_pending">
															<input hidden value="1" name="swiftbank_status">
															<br>
															<button type="submit" name="swiftbank_decline" class="btn btn-danger btn-sm float-right"><i class="fas fa-times"></i> Yes, Decline</button>
															</form>
															</div>
														  </div>
														</div>
													  </div>
														
	                                                </td>
	                                             </tr>
												</form>
	                                        </tbody>
											<?php $cnt=($cnt ?? 0)+1; }} ?>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!--Row-->

        </div>
        <!---Container Fluid ends-->
     
<?php include('footer.php'); ?>