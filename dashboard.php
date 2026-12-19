<?php
include ('header.php');
include ('sidebar.php');
?>
    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Hi <?php echo $_SESSION['name']; ?> <?php echo $_SESSION['name2']; ?> <?php echo "Your Account No. is: "; ?> <?php echo $_SESSION['login']; ?></a>
          </li>
          
        </ol>

        <!-- Icon Cards-->
        <div class="row">
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-success o-hidden">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-money-bill-alt"></i>
                </div>
                <div class="mr-10">
				<?php if($accountbalance==0): ?>
				<h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format($accountbalance, 2, '.', ','); ?> </h2></div>
				<?php else: ?>
				<h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format($accountbalance-$ledgersum, 2, '.', ','); ?> </h2></div>
				<?php endif; ?>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="">
                <span class="float-left">Account Balance (Primary) </span>
                <span class="float-right">
                  <i class="fas fa-angle-up"></i>
                </span>
              </a>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-primary o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-calculator"></i>
                </div>
                <div class="mr-10">
				<h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format($accountbalance, 2, '.', ','); ?> </h2></div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="">
                <span class="float-left">Ledger Balance</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
		  <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-hammer"></i>
                </div>
                <div class="mr-10">
				<h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format($fixedsum, 2, '.', ','); ?> </h2>
				</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="">
                <span class="float-left">Fixed Deposit</span>
                <span class="float-right">
                  <i class="fas fa-angle-down"></i>
                </span>
              </a>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-info o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-coins"></i>
                </div>
                <div class="mr-10">
				<h2><?php echo $swiftbank_syscurrency; ?><?php echo number_format($savingsinterest, 2, '.', ','); ?> </h2>
				</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="">
                <span class="float-left">Savings Interest</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
        </div>

        <!-- New deposit / new withdrawal -->
        <?php
          $swift_lastdep = swift_latest_deposit($email);
          $swift_lastwit = swift_latest_withdrawal($email, $swiftbank_userrow['id']);
          $swift_cards = array(
            array('New Deposit', $swift_lastdep, 'No deposits yet', '', 0, 'bg-success', 'fa-arrow-down'),
            array('New Withdrawal', $swift_lastwit, 'No withdrawals yet', 'Total Withdrawal', (float)$withdrawnsum + (float)$transfersent, 'bg-danger', 'fa-arrow-up'),
          );
        ?>
        <div class="row">
          <?php foreach ($swift_cards as $c): ?>
          <div class="col-xl-6 col-sm-6 mb-3">
            <div class="card text-white <?php echo $c[5]; ?> o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw <?php echo $c[6]; ?>"></i></div>
                <div class="mr-10">
                  <div class="small text-uppercase"><?php echo $c[0]; ?></div>
                  <?php if ($c[1]): ?>
                  <h3 class="mb-1"><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$c[1]['amt'], 2, '.', ','); ?></h3>
                  <div class="small"><?php echo swift_short_date($c[1]['posting_date']); ?></div>
                  <?php else: ?>
                  <h3 class="mb-1">-</h3>
                  <div class="small"><?php echo $c[2]; ?></div>
                  <?php endif; ?>
                </div>
              </div>
              <?php if ($c[3] !== ''): ?>
              <div class="card-footer text-white small z-1"><?php echo $c[3]; ?>: <strong><?php echo $swiftbank_syscurrency; ?><?php echo number_format((float)$c[4], 2, '.', ','); ?></strong></div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
		
        <!-- DataTables Example -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Recent Transactions</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                  <tr>
	                <th>Amount</th>
	                <th>Type</th>
	                <th>Method</th>
	                <th>Date</th>
	                <th>Status</th>
	                <th class="text-center">Ref.</th>
                  </tr>
                </thead>
                <tbody>
				<?php 
				$email=$_SESSION['login'];
				$ret= mysqli_query($swiftbank_con,"SELECT * FROM transactions WHERE email='$email' ORDER BY id DESC LIMIT 5");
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
	            <td><?php echo $ret['type'];?> <?php echo $ret['euser'];?></td>
	            <td><?php echo $ret['method'];?></td>
	            <td><?php echo $swiftbank_paydate;?></td>
				<td>
	            <span class="text-success"><?php echo $ret['statuse'];?></span><span class="text-danger"><?php echo $ret['pending'];?></span></div>
	            </td>
	            <td class="text-center">
				<?php if($ret['pending']=='Failed'): ?>
				<a href="" class="btn btn-light btn-sm"><i class="fas fa-exclamation-triangle text-danger"></i></a>
				<?php else: ?>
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
				<?php endif; ?>
				</td>
	            </tr>
				<?php $cnt=$cnt+1; }} ?>
	           </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"></div>
        </div>

      </div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>