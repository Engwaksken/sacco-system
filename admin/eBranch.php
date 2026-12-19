<?php
include ('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1');
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['eb'])){
$swift_branches= (int)$_GET['eb'];
$swiftbank_expresult=mysqli_query($swiftbank_con, "SELECT * FROM brancches WHERE id=$swift_branches");
}
if(empty($swiftbank_expresult)) swift_not_found('This branch');
if($swiftbank_expresult){
		$swiftbank_exprows = $swiftbank_expresult->fetch_array();	
		if(!$swiftbank_exprows) swift_not_found('This branch');
		$swiftbank_id = htmlspecialchars($swiftbank_exprows['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_branchname = htmlspecialchars($swiftbank_exprows['branchname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_branchcode = htmlspecialchars($swiftbank_exprows['branchcode'], ENT_QUOTES, 'UTF-8');
		$swiftbank_location = htmlspecialchars($swiftbank_exprows['location'], ENT_QUOTES, 'UTF-8');
		$swiftbank_branchmanager = htmlspecialchars($swiftbank_exprows['branchmanager'], ENT_QUOTES, 'UTF-8');
	}
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Branch</h1>
            <ol class="breadcrumb">
              <a href="mBranches" class="m-0 float-right btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Back</a>
            </ol>
          </div>
			
		<form action="mBranches.php" method="post">
          <div class="row mb-3">
            <!-- edit expense -->
            <div class="col-xl-6 col-lg-5 ">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="text" name="swiftbank_id" value="<?php echo $swiftbank_id; ?>" hidden required>
                    <input class='form-control' name="swiftbank_branchname" value="<?php echo $swiftbank_branchname; ?>" placeholder="Branch Name" required>
					<br>
					<input class='form-control' name="swiftbank_branchcode" value="<?php echo $swiftbank_branchcode; ?>" placeholder="Branch Code" required>
					
              </div>
			  </div>
            </div>
          
            <div class="col-xl-6 col-lg-7 mb-4">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="text" name="swiftbank_location" class="form-control" value="<?php echo $swiftbank_location; ?>" id="validationCustom03" placeholder="Location" required>
			  <br>
			  <div class="form-group">
                        <select name="swiftbank_branchmanager" class="form-control" required>
						<option selected="selected"> <?php echo $swiftbank_branchmanager; ?></option>
						<?php 
						$swiftbank_ret= mysqli_query($swiftbank_con,"SELECT * FROM employees");
						$swiftbank_num=mysqli_fetch_array($swiftbank_ret);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_ret as $swiftbank_ret)
						{	?>
                        <option><?php echo $swiftbank_ret['fname']; ?> <?php echo $swiftbank_ret['lname']; ?></option>
                        <?php $cnt=($cnt ?? 0)+1; }} ?>
                        </select>
                    </div>
			  <br>
					<button class="btn btn-secondary  btn-space btn-block" name="swiftbank_update_branch" type="submit"><i class="fas fa-check-circle"></i> Update</button>
			</div>    
			</div>
			</div>
			</div>
		</form>
        <!---Container Fluid-->
		</div>
     <?php include('footer.php'); ?>