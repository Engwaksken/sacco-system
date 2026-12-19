<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['fdpt'])){
$swiftbank_transactions = (int)$_GET['fdpt'];
$swiftbank_biodata= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE id='$swiftbank_transactions'");
}
if(empty($swiftbank_biodata)) swift_not_found('This customer');
if($swiftbank_biodata){
		//getting bio data...
		$swiftbank_biorow = mysqli_fetch_assoc($swiftbank_biodata); 
		if(!$swiftbank_biorow) swift_not_found('This customer');
		$swiftbank_bioid = htmlspecialchars($swiftbank_biorow['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biofname = htmlspecialchars($swiftbank_biorow['fname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biolname = htmlspecialchars($swiftbank_biorow['lname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bioaccno = htmlspecialchars($swiftbank_biorow['accno'], ENT_QUOTES, 'UTF-8');
		$swiftbank_bioemail = htmlspecialchars($swiftbank_biorow['email'], ENT_QUOTES, 'UTF-8');
		$swiftbank_biopic = htmlspecialchars($swiftbank_biorow['file'], ENT_QUOTES, 'UTF-8');
		if($swiftbank_biopic<=0){
			$swiftbank_biopic = 'user.jpg';
		}
	}
	// Cash deposit...
		if(isset($_POST['swiftbank_fdpt']))
		{
		$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
		$user=filter_var($_POST['swiftbank_fdptuser'], FILTER_SANITIZE_STRING);
		$userid=filter_var($_POST['swiftbank_fdptuserid'], FILTER_SANITIZE_STRING);
		$accno=filter_var($_POST['swiftbank_fdptaccno'], FILTER_SANITIZE_STRING);
		$depositeAmount=filter_var($_POST['swiftbank_fdptdepositeAmount'], FILTER_SANITIZE_STRING);
		$period=filter_var($_POST['swiftbank_fdptperiod'], FILTER_SANITIZE_STRING);
		$preturn=filter_var($_POST['swiftbank_fdptreturn'], FILTER_SANITIZE_STRING);
		$interest=$depositeAmount*$preturn/100;
		$comment=filter_var($_POST['swiftbank_fdptcomment'], FILTER_SANITIZE_STRING);
		$posting_date=filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$status=filter_var($_POST['swiftbank_fdptstatus'], FILTER_SANITIZE_STRING);
		$file=filter_var($_POST['swiftbank_fdptfile'], FILTER_SANITIZE_STRING);
		$user = swift_esc($user); $accno = swift_esc($accno); $comment = swift_esc($comment); $file = swift_esc($file);
		$userid = (int)$userid; $depositeAmount = (float)$depositeAmount; $period = (int)$period; $preturn = (float)$preturn;
		if($posting_date == ''){ $posting_date = date('Y-m-d'); }
		$posting_date = swift_esc($posting_date);
		$swiftbanmsg=mysqli_query($swiftbank_con,"INSERT INTO  fixedd(user,userid,accno,depositeAmount,period,preturn,interest,comment,posting_date,status,file) VALUES('$user','$userid','$accno','$depositeAmount','$period','$preturn','$interest','$comment','$posting_date','$status','$file')");
		if($swiftbanmsg)
		{
			swift_flash('Fixed deposit of '.$swiftbank_syscurrency.number_format((float)$depositeAmount, 2).' created for '.stripslashes($user));
			swift_redirect('fdaccount?id='.$userid);
		}
		else
		{
			swift_flash('Could not save fixed deposit: '.mysqli_error($swiftbank_con), 'danger');
			swift_redirect();
		}
		}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">New Fixed Deposit</h1>
            <ol class="breadcrumb">
              <li class=""><a href="fdaccount?id=<?php echo (int)$swiftbank_transactions; ?>" class=" btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Customer's fixed savings</a></li>
            </ol>
          </div>

          <div class="row">
            <!-- Client data-->
            <div class="col-lg-4">
              <div class="card mb-4">
                <img src="../uploads/<?php echo $swiftbank_biopic; ?>" width="100%" >
                <div class="card-header bg-secondary align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?> - <?php echo $swiftbank_bioaccno; ?></h6>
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
					<input hidden type="text" name="swiftbank_fdptuser" value="<?php echo $swiftbank_biofname; ?> <?php echo $swiftbank_biolname; ?>" class="form-control">
					<input hidden type="text" name="swiftbank_fdptuserid" value="<?php echo $swiftbank_bioid; ?>" class="form-control">
					<input hidden type="text" name="swiftbank_fdptaccno" value="<?php echo $swiftbank_bioaccno; ?>" class="form-control">
					<input hidden type="text" name="swiftbank_fdptfile" value="<?php echo $swiftbank_biopic; ?>" class="form-control">
					<input hidden type="text" class="form-control" name="swiftbank_fdptstatus" value="Completed" required>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                         <input type="number" step="any" class="form-control" name="swiftbank_fdptdepositeAmount" placeholder="Deposit Amount" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
						<input type="number" step="any" class="form-control" name="swiftbank_fdptperiod" placeholder="Period in days" required>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <input type="number" step="any" class="form-control" name="swiftbank_fdptreturn" placeholder="Percentage return" required>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <input type="text" class="form-control" name="swiftbank_posting_date" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" placeholder="Start date">
                        </div>
                      </div>
                    </div>
					<div class="col-lg-12 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <textarea class="form-control" id="summernote" name="swiftbank_fdptcomment" rows="2" placeholder="Comment"></textarea>
                        </div>
                      </div>
                    </div>
					<div class="col-lg-12 mb-4">
                      <div class="card text-white">
                        <div class="card-body">
                          <button class="btn btn-danger  btn-space btn-block" name="swiftbank_fdpt" type="submit"><i class="fas fa-hammer"></i> Finish & Submit</button>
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