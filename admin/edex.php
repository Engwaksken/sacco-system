<?php
include ('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1' || ($_SESSION['swiftbank_mgexp'] ?? '') == 'Yes');
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['ee'])){
$swift_expenses= (int)$_GET['ee'];
$swiftbank_expresult=mysqli_query($swiftbank_con, "SELECT * FROM expenses WHERE id=$swift_expenses");
}
if(empty($swiftbank_expresult)) swift_not_found('This expense');
if($swiftbank_expresult){
		$swiftbank_exprows = $swiftbank_expresult->fetch_array();	
		if(!$swiftbank_exprows) swift_not_found('This expense');
		$swiftbank_exp_id = htmlspecialchars($swiftbank_exprows['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_category = htmlspecialchars($swiftbank_exprows['category'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_description = htmlspecialchars($swiftbank_exprows['description'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_amt = htmlspecialchars($swiftbank_exprows['amt'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_date = htmlspecialchars($swiftbank_exprows['expense_date'], ENT_QUOTES, 'UTF-8');
	}
if(isset($_GET['ei'])){
$swift_itax= $_GET['ei'];
$swiftbank_taxresult=mysqli_query($swiftbank_con, "SELECT * FROM expenses WHERE id=$swift_itax");
}
if($swiftbank_taxresult){
		$swiftbank_exprows = $swiftbank_taxresult->fetch_array();	
		$swiftbank_exp_id = htmlspecialchars($swiftbank_exprows['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_category = htmlspecialchars($swiftbank_exprows['category'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_description = htmlspecialchars($swiftbank_exprows['description'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_amt = htmlspecialchars($swiftbank_exprows['amt'], ENT_QUOTES, 'UTF-8');
		$swiftbank_exp_date = htmlspecialchars($swiftbank_exprows['expense_date'], ENT_QUOTES, 'UTF-8');
	}
?>

        <!-- Container Fluid-->
		<?php if($swift_expenses>=1): ?>
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Expense</h1>
            <ol class="breadcrumb">
              <a href="expenses" class="m-0 float-right btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Back</a>
            </ol>
          </div>
			
		<form action="expenses.php" method="post">
          <div class="row mb-3">
            <!-- edit expense -->
            <div class="col-xl-6 col-lg-5 ">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="text" name="swiftbank_id" value="<?php echo $swiftbank_exp_id; ?>" hidden required>
                    <select name="swiftbank_category" required class="form-control">
                        <option selected="selected"><?php echo $swiftbank_exp_category; ?></option>
                         <option>Office Supplies</option>
                        <option>Insurance</option>
						<option>Maintenance</option>
						<option>Depreciation</option>
						<option>Rent</option>
						<option>Advertising</option>
						<option>Salaries & Wages</option>
						<option>Utilities</option>
						<option>Travel</option>
                       </select>
					<br>
					<textarea type="text" name="swiftbank_description" class="form-control" id="validationCustom03" rows="4" placeholder="Description" required><?php echo $swiftbank_exp_description; ?></textarea>
					
              </div>
			  </div>
            </div>
          
            <div class="col-xl-6 col-lg-7 mb-4">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="number" step="any" name="swiftbank_amt" class="form-control" value="<?php echo $swiftbank_exp_amt; ?>" id="validationCustom03" placeholder="Amount" required>
			  <br>
			  <input type="date" class="form-control" value="<?php echo $swiftbank_exp_date; ?>" name="swiftbank_expense_date" >
			  <br>
					<button class="btn btn-secondary  btn-space btn-block" name="swiftbank_update_expense" type="submit"><i class="fas fa-check-circle"></i> Update</button>
			</div>    
			</div>
			</div>
			</div>
		</form>
        <!---Container Fluid-->
		</div>
		<?php else: ?>
		<?php endif; ?>
		<?php if($swift_itax>=1): ?>
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Income Tax</h1>
            <ol class="breadcrumb">
              <a href="income_tax" class="m-0 float-right btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Back</a>
            </ol>
          </div>
			
		<form action="income_tax.php" method="post">
          <div class="row mb-3">
            <!-- edit expense -->
            <div class="col-xl-6 col-lg-5 ">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="text" name="swiftbank_id" value="<?php echo $swiftbank_exp_id; ?>" hidden required>
                    <select name="swiftbank_category" required class="form-control">
                        <option selected="selected"><?php echo $swiftbank_exp_category; ?></option>
                         <option>Office Supplies</option>
                        <option>Insurance</option>
						<option>Maintenance</option>
						<option>Depreciation</option>
						<option>Rent</option>
						<option>Advertising</option>
						<option>Salaries & Wages</option>
						<option>Utilities</option>
						<option>Travel</option>
                       </select>
					<br>
					<textarea type="text" name="swiftbank_description" class="form-control" id="validationCustom03" rows="4" placeholder="Description" required><?php echo $swiftbank_exp_description; ?></textarea>
					
              </div>
			  </div>
            </div>
          
            <div class="col-xl-6 col-lg-7 mb-4">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="number" step="any" name="swiftbank_amt" class="form-control" value="<?php echo $swiftbank_exp_amt; ?>" id="validationCustom03" placeholder="Amount" required>
			  <br>
			  <input type="date" class="form-control" value="<?php echo $swiftbank_exp_date; ?>" name="swiftbank_expense_date" >
			  <br>
					<button class="btn btn-secondary  btn-space btn-block" name="swiftbank_update_expense" type="submit"><i class="fas fa-check-circle"></i> Update</button>
			</div>    
			</div>
			</div>
			</div>
		</form>
        <!---Container Fluid-->
		</div>
		<?php else: ?>
		<?php endif; ?>
     <?php include('footer.php'); ?>