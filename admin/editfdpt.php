<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['edfdpt'])){
$swiftbank_ed = (int)$_GET['edfdpt'];
$swiftbank_edinfo= mysqli_query($swiftbank_con,"SELECT * FROM fixedd WHERE id='$swiftbank_ed'");
}
if(empty($swiftbank_edinfo)) swift_not_found('This fixed deposit');
if($swiftbank_edinfo){
		//getting bio data...
		$swiftbank_frow = mysqli_fetch_assoc($swiftbank_edinfo); 
		if(!$swiftbank_frow) swift_not_found('This fixed deposit');
		$swiftbank_fid = htmlspecialchars($swiftbank_frow['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fuser = htmlspecialchars($swiftbank_frow['user'], ENT_QUOTES, 'UTF-8');
		$swiftbank_faccno = htmlspecialchars($swiftbank_frow['accno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdepositeAmount = htmlspecialchars($swiftbank_frow['depositeAmount'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fperiod = htmlspecialchars($swiftbank_frow['period'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fpreturn = htmlspecialchars($swiftbank_frow['preturn'], ENT_QUOTES, 'UTF-8');
		$swiftbank_ffile = htmlspecialchars($swiftbank_frow['file'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fcomment = htmlspecialchars($swiftbank_frow['comment'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fposting_date = htmlspecialchars($swiftbank_frow['posting_date'], ENT_QUOTES, 'UTF-8');
		if($swiftbank_ffile<=0){
			$swiftbank_ffile = 'user.jpg';
		}
	}
		//updating deposit...
		if(isset($_POST['swiftbank_updatefdpt']))
		{
		$id = $swiftbank_fid;
		$user=filter_var($_POST['swiftbank_fdptuser'], FILTER_SANITIZE_STRING);
		$accno=filter_var($_POST['swiftbank_fdptaccno'], FILTER_SANITIZE_STRING);
		$depositeAmount=filter_var($_POST['swiftbank_fdptdepositeAmount'], FILTER_SANITIZE_STRING);
		$period=filter_var($_POST['swiftbank_fdptperiod'], FILTER_SANITIZE_STRING);
		$preturn=filter_var($_POST['swiftbank_fdptreturn'], FILTER_SANITIZE_STRING);
		$interest=$depositeAmount*$preturn/100;
		$comment=filter_var($_POST['swiftbank_fdptcomment'], FILTER_SANITIZE_STRING);
		$posting_date=filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$file=filter_var($_POST['swiftbank_fdptfile'], FILTER_SANITIZE_STRING);
		$swiftbankup=mysqli_query($swiftbank_con,"UPDATE  fixedd SET user='$user', accno='$accno', depositeAmount='$depositeAmount', period='$period', preturn='$preturn', interest='$interest', comment='$comment', posting_date='$posting_date', file='$file' WHERE id='$id'");
		if($swiftbankup)
		{
			swift_flash('Fixed deposit updated');
			swift_redirect('fdaccount?id='.(int)$swiftbank_frow['userid']);
		}
	}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Investment Info</h1>
            <ol class="breadcrumb">
              <li class=""><a href="fdptstatus" class=" btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Go to list</a></li>
            </ol>
          </div>

          <div class="row">
            <!-- Client data-->
            <div class="col-lg-4">
              <div class="card mb-4">
                <img src="../uploads/<?php echo $swiftbank_ffile; ?>" width="100%" >
                <div class="card-header bg-secondary align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $swiftbank_fuser; ?> - <?php echo $swiftbank_faccno; ?></h6>
                </div>
              </div>
            </div>
            <!-- Deposit information -->
            <div class="col-lg-8">
              <div class="card sm mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
				<form action="" method="post">
                <div class="card-body">
                  <div class="row">
					<input hidden type="text" name="swiftbank_fdptuser" value="<?php echo $swiftbank_fuser; ?>" class="form-control">
					<input hidden type="text" name="swiftbank_fdptaccno" value="<?php echo $swiftbank_faccno; ?>" class="form-control">
					<input hidden type="text" name="swiftbank_fdptfile" value="<?php echo $swiftbank_ffile; ?>" class="form-control">
					<input hidden type="text" class="form-control" name="swiftbank_fdptstatus" value="Completed" required>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                         <input type="number" step="any" class="form-control" name="swiftbank_fdptdepositeAmount" value="<?php echo $swiftbank_fdepositeAmount; ?>" placeholder="Deposit Amount" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
						<input type="number" step="any" class="form-control" name="swiftbank_fdptperiod" value="<?php echo $swiftbank_fperiod; ?>" placeholder="Period in days" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <input type="number" step="any" class="form-control" name="swiftbank_fdptreturn" value="<?php echo $swiftbank_fpreturn; ?>" placeholder="Percentage return" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <input type="text" class="form-control" name="swiftbank_posting_date" value="<?php echo $swiftbank_fposting_date; ?>" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" placeholder="Start date">
                        </div>
                      </div>
                    </div>
					<div class="col-lg-12 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <textarea class="form-control" id="summernote" name="swiftbank_fdptcomment" rows="2" placeholder="Comment"><?php echo $swiftbank_fcomment; ?></textarea>
                        </div>
                      </div>
                    </div>
					<div class="col-lg-12 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <button class="btn btn-danger  btn-space btn-block" name="swiftbank_updatefdpt" type="submit"><i class="fas fa-pen"></i> Update</button>
                        </div>
                      </div>
                    </div>
					</form>
				</div>
				
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->
		
        <!---Container Fluid-->
		</div>
     <?php include('footer.php'); ?>