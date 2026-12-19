<?php
include ('header.php');
include ('sidebar.php');
?>

    <div id="content-wrapper">
      <div class="container-fluid">
	<div class="container">
	<div class="card mx-auto mt-3">
	<div class="card-header bg-dark text-white text-center">SAVINGS TRANSACTIONS HISTORY</div>
      <div class="card-body table-responsive">
		<table class="table" id="dataTable">
	<thead>
	<tr>
	    <th>Amount</th>
	    <th>Type</th>
	    <th>Method</th>
	    <th>Date</th>
	    <th>Status</th>
	    <th>Ref.</th>
	</tr>
	</thead>
	<tbody>
	<?php 
		$email=$_SESSION['login'];
		$ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE email='$email' ORDER BY id DESC");
		$num=mysqli_fetch_array($ret);
		if($num>0)
		{
		foreach($ret as $ret)
		{	$swiftbank_pDate = $ret['posting_date']; 
			$swiftbank_paydate = date('jS F, Y', strtotime("$swiftbank_pDate"));//?>
				<tr>
	            <td>
	            <span><?php echo $ret['depositRequest'];?></span> <span class="text-danger"><?php echo $ret['withdrawalRequest'];?> </span>
	            </td>
	            <td><?php echo $ret['type'];?> <?php echo $ret['euser'];?> <?php echo $ret['comment'];?></td>
	            <td><?php echo $ret['method'];?></td>
	            <td><?php echo $swiftbank_paydate;?></td>
				<td>
	            <span class="text-success"><?php echo $ret['statuse'];?></span><span class="text-danger"><?php echo $ret['pending'];?></span></div>
	            </td>
	            <td class="text-center">
				<?php if($ret['pending']=='Pending' AND $ret['type']=='Withdrawal'): ?>
				<a href="#" class="btn btn-light btn-sm"><i class="fas fa-fan fa-spin text-warning"></i></a>
				<?php else: ?>
	            <?php if($ret['pending']=='Reversed'): ?>
				<a href="#" class="btn btn-light btn-sm" data-toggle="modal" data-target="#trFa<?php echo $ret['id'];?>" id="#modalLong"><i class="fas fa-times text-danger"></i></a>
				<div class="modal fade" id="trFa<?php echo $ret['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-exclamation-triangle text-danger"></i> Failed</h5>
					  <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					  </button>
					</div>
					<div class="modal-body">
					<form action="" method="post">
					<p class="text-danger"><strong>Transaction failed</strong></p>
					</div>
					<div class="modal-footer">
					</form>
					<button class="btn btn-info" type="button" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
				</div>
				<?php else: ?>
				<?php if($ret['statuse']=='Successful'): ?>
				<a href="#" class="btn btn-light btn-sm" data-toggle="modal" data-target="#trSuc<?php echo $ret['id'];?>" id="#modalLong"><i class="fas fa-check text-success"></i></a>
				<div class="modal fade" id="trSuc<?php echo $ret['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-check-circle text-success"></i> Completed</h5>
					  <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					  </button>
					</div>
					<div class="modal-body">
					<form action="" method="post">
					<p class="text-success"><strong>Transaction successful!</strong><br> 
					Transaction Reference: <?php echo $ret['transref'];?><?php echo $ret['transcode'];?></p>
					</div>
					<div class="modal-footer">
					</form>
					<button class="btn btn-info" type="button" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
				</div>
				<?php else: ?>
				<?php if($ret['pending']=='Processing'): ?>
				<a href="#" class="btn btn-light btn-sm"><i class="fas fa-fan fa-spin text-warning"></i></a>
				<?php else: ?>
				<?php if($ret['statuse']=='Completed'): ?>
				<a href="#" name="receipt" data-toggle="modal" data-target="#trCom<?php echo $ret['id'];?>" id="#modalLong" class="btn btn-light btn-sm"><i class="fas fa-check text-success"></i></a>
	            <div class="modal fade" id="trCom<?php echo $ret['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-check-circle text-success"></i> Completed</h5>
					  <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					  </button>
					</div>
					<div class="modal-body">
					<form action="" method="post">
					<p class="text-success"><strong>Transaction successful!</strong><br> 
					Transaction Reference: <?php echo $ret['transref'];?><?php echo $ret['transcode'];?></p>
					</div>
					<div class="modal-footer">
					</form>
					<button class="btn btn-info" type="button" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
				</div>
				<?php else: ?>
				<?php if($ret['pending']=='Declined'): ?>
	            <a href="#" name="receipt" data-toggle="modal" data-target="#trDec<?php echo $ret['id'];?>" id="#modalLong" class="btn btn-light btn-sm"><i class="fas fa-exclamation-triangle text-warning"></i></a>
	            <div class="modal fade" id="trDec<?php echo $ret['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-exclamation-triangle text-danger"></i> Failed</h5>
					  <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					  </button>
					</div>
					<div class="modal-body">
					<form action="" method="post">
					<p class="text-danger"><strong>Transaction declined:</strong> <?php echo $ret['comment'];?><?php echo $ret['cmt'];?></p>
					</div>
					<div class="modal-footer">
					</form>
					<button class="btn btn-info" type="button" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
				</div>
				<?php else: ?>
				<a href="#" name="receipt" data-toggle="modal" data-target="#tr<?php echo $ret['id'];?>" id="#modalLong" class="btn btn-light btn-sm"><i class="fas fa-pen"></i></a>
	            <div class="modal fade" id="tr<?php echo $ret['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" id="exampleModalLabel">Complete Transaction</h5>
					  <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					  </button>
					</div>
					<div class="modal-body">
					<form action="" method="post">
					<?php if($ret['transref']!=''): ?>
					<p class="text-success">Thanks! Transaction reference already submitted.</p>
					<?php else: ?>
					<input type="text" class="form-control" name="id" value="<?php echo $ret['id'];?>" hidden>
					<input type="text" class="form-control" name="swiftbank_transref" placeholder="Enter Transaction Reference">
					</div>
					<div class="modal-footer">
					<button type="submit" name="swiftbank_subref" class="btn btn-primary">Submit</button>
					<?php endif; ?>
					</form>
					<button class="btn btn-info" type="button" data-dismiss="modal">Close</button>
					</div>
				  </div>
				</div>
				</div>
				<?php endif; ?>
				<?php endif; ?>
				<?php endif; ?>
				<?php endif; ?>
				<?php endif; ?>
				<?php endif; ?>
	            </td>
	            </tr>
				<?php $cnt=($cnt ?? 0)+1; }} ?>
	           </tbody>
              </table>
		</div>
	</div>
</div>
  <br>
</div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>