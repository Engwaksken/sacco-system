<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
//approve deposit...
if(isset($_POST['swiftbank_approve'])){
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
	$tbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET depositeAmount='$depositeAmount', withdrawalAmount='$withdrawalAmount', id='$id', interest='$interest', interestr='$interestr', statuse='$statuse', pending='$pending', transby='$transby', tbranch='$tbranch' WHERE id='$id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deposit approved';
	}
}
//declining deposit...
if(isset($_POST['swiftbank_decline'])){
	$id = filter_var($_POST['swiftbank_id'], FILTER_SANITIZE_STRING);
	$pending = filter_var($_POST['swiftbank_declined'], FILTER_SANITIZE_STRING);
	$depositeAmount = filter_var($_POST['swiftbank_declineDeposit'], FILTER_SANITIZE_STRING);
	$comment = filter_var($_POST['swiftbank_comment'], FILTER_SANITIZE_STRING);
	$statuse = filter_var($_POST['swiftbank_declineStatuse'], FILTER_SANITIZE_STRING);
	$sfname = $_SESSION['swiftbank_fname'];
	$slname = $_SESSION['swiftbank_lname'];
	$transby = "$sfname ' '$slname";
	$tbranch = $_SESSION['swiftbank_branch'];
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE transactions SET pending='$pending', depositeAmount='$depositeAmount', comment='$comment', statuse='$statuse', transby='$transby', tbranch='$tbranch' WHERE id='$id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_ = 'Deposit declined';
	}
}
if(isset($_GET['url'])){
$swift_msg = $_GET['url'];
$swiftbank_useralert = mysqli_query($swiftbank_con,"UPDATE otification SET status='0' WHERE type='Dep'");//Updatng status as read...
if($swiftbank_useralert){
	echo '<script>window.location="depositr"</script>';
	}
}

?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Pending Deposit Requests</h1>
            <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a onclick="exportTableToCSV('DepositRequest.csv')" class="btn btn-success btn-sm"><i class="fas fa-download"></i> Export CSV</a></li>
                
            </ol>
            
          </div>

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
						<th>Ref.</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Method</th>
						<th>Date</th>
						<th>Ref.</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                    <tbody>
					
					<?php
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE pending='Pending' ORDER BY id DESC ");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ret as $swiftbank_ret)
						{	
						$swiftbank_transref = $swiftbank_ret['transref'];
						if($swiftbank_transref == ''){
							$swiftbank_transref = 'Waiting';
						}
						?>
	                            <form action="depositr.php?" data-target="#modaldetails" method="post" >
	                                <tr>
	                                       <td hidden><?php echo $swiftbank_ret['id']; ?></td>
													<td><?php echo $swiftbank_ret['user'];?></td>
	                                                <td>
														<?php echo $swiftbank_ret['depositRequest'];?><?php echo $swiftbank_ret['Request'];?>
	                                                </td>
													 <td><?php echo $swiftbank_ret['method'];?></td>
	                                                <td><?php echo $swiftbank_ret['posting_date'];?></td>
													<td><?php echo $swiftbank_transref; ?> <?php echo $swiftbank_ret['euser'];?></td>
	                                                <td>
													<input hidden value="1" name="swiftbank_status">
														<a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Conf<?php echo $swiftbank_ret['id'];?>" id="#modalLong"><i class="fas fa-check"></i></a>
														<a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Dec<?php echo $swiftbank_ret['id'];?>" id="#modalLong"><i class="fas fa-times"></i></a>
														<div class="modal fade" id="Conf<?php echo $swiftbank_ret['id'];?>" tabindex="-1" role="dialog"
														aria-labelledby="exampleModalLongTitle" aria-hidden="true">
														<div class="modal-dialog" role="document">
														  <div class="modal-content">
															<div class="modal-header bg-gradient-secondary text-white">
															  <h5 class="modal-title" id="exampleModalLongTitle">Approve Deposit</h5>
															  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															  </button>
															</div>
															<div class="modal-body">
															<form action="" method="post">
															Confirm deposit of <span class="text-danger"><?php echo $swiftbank_ret['depositRequest'];?></span> from <?php echo $swiftbank_ret['user'];?>?
															<br>
															<input hidden name="swiftbank_id" value="<?php echo $swiftbank_ret['id']; ?>">
															<input hidden value="<?php echo $swiftbank_ret['depositRequest'];?>" name="swiftbank_depositeAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['withdrawalRequest'];?>" name="swiftbank_withdrawalAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['interestr'];?>" name="swiftbank_interest"> 
															<input hidden value="" name="swiftbank_interestr"> 
															<input hidden value="Completed" name="swiftbank_statuse">
															<!--decline request-->
															<input hidden value="Declined" name="swiftbank_declined">
															<input hidden value="" name="swiftbank_declineDeposit">
															<input hidden value="" name="swiftbank_declineStatuse">
															<!--end-->
															<input hidden value="" name="swiftbank_pending">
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
															Decline deposit of <span class="text-danger"><?php echo $swiftbank_ret['depositRequest'];?></span> from <?php echo $swiftbank_ret['user'];?>?
															<br>
															<input class="form-control" name="swiftbank_comment" placeholder="Comment:">
															<input hidden name="swiftbank_id" value="<?php echo $swiftbank_ret['id']; ?>">
															<input hidden value="<?php echo $swiftbank_ret['depositRequest'];?>" name="swiftbank_depositeAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['withdrawalRequest'];?>" name="swiftbank_withdrawalAmount"> 
															<input hidden value="<?php echo $swiftbank_ret['interestr'];?>" name="swiftbank_interest"> 
															<input hidden value="" name="swiftbank_interestr"> 
															<input hidden value="Completed" name="swiftbank_statuse">
															<!--decline request-->
															<input hidden value="Declined" name="swiftbank_declined">
															<input hidden value="" name="swiftbank_declineDeposit">
															<input hidden value="" name="swiftbank_declineStatuse">
															<!--end-->
															<input hidden value="" name="swiftbank_pending">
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