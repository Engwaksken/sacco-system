<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
if(isset($_GET['elpds'])){
$swift_lpds= (int)$_GET['elpds'];
$swiftbank_lpdsresult=mysqli_query($swiftbank_con, "SELECT * FROM loanpds WHERE id=$swift_lpds");
}
if(empty($swiftbank_lpdsresult)) swift_not_found('This loan product');
if($swiftbank_lpdsresult){
		$swiftbank_lpdsrows = $swiftbank_lpdsresult->fetch_array();	
		if(!$swiftbank_lpdsrows) swift_not_found('This loan product');
		$swiftbank_lpds_id = htmlspecialchars($swiftbank_lpdsrows['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lpds_name = htmlspecialchars($swiftbank_lpdsrows['swiftbank_lpdsname'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lpds_description = htmlspecialchars($swiftbank_lpdsrows['swiftbank_sdescription'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lpds_limit = htmlspecialchars($swiftbank_lpdsrows['swiftbank_limit'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lpds_int = (float)$swiftbank_lpdsrows['swiftbank_lpdsint'];
		$swiftbank_lpds_method = htmlspecialchars($swiftbank_lpdsrows['swiftbank_lpdsmethod'], ENT_QUOTES, 'UTF-8');
		$swiftbank_lpds_file= htmlspecialchars($swiftbank_lpdsrows['file'], ENT_QUOTES, 'UTF-8');
		if($swiftbank_lpds_method == 'Declining'){
			$swiftbank_lpds_int = $swiftbank_lpds_int/12;
		}else{
			$swiftbank_lpds_int = $swiftbank_lpds_int/17.826;
		}
	}

?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Loan Product</h1>
            <ol class="breadcrumb">
              <a href="lpds" class="m-0 float-right btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Back</a>
            </ol>
          </div>
			
		<form action="lpds.php" method="post" enctype="multipart/form-data">
          <div class="row mb-3">
            <div class="col-xl-6 col-lg-7 mb-4">
              <div class="card">
			  <div class="card-body border-top">
			  <input type="text" name="swiftbank_lpdsname" class="form-control" value="<?php echo $swiftbank_lpds_name; ?>" id="validationCustom03" placeholder="Product Name" required>
			  <br>
			  <textarea type="text" rows="5" name="swiftbank_sdescription" class="form-control" id="validationCustom03" placeholder="Short Description" required><?php echo $swiftbank_lpds_description; ?></textarea>
			</div>    
			</div>
			</div>
			
            <div class="col-xl-6 col-lg-5 ">
              <div class="card">
			  <div class="card-body border-top">
			   <input type="number" name="swiftbank_limit" value="<?php echo $swiftbank_lpds_limit; ?>" class="form-control" id="validationCustom03" placeholder="Request Limit" required>
			   <br>
				<div class="input-group mb-3">
					<div class="input-group-prepend"><span class="input-group-text">  </span></div>
					<input type="number" step="any" name="swiftbank_lpdsint" value="<?php echo $swiftbank_lpds_int; ?>" class="form-control" id="validationCustom03" placeholder="Interest Rate" required>
				<div class="input-group-append"><span class="input-group-text">%</span></div>
			 </div>
			  <input type="text" name="swiftbank_id" value="<?php echo $swiftbank_lpds_id; ?>" hidden required>
                    <select name="swiftbank_lpdsmethod" required class="form-control">
                        <option selected="selected"><?php echo $swiftbank_lpds_method; ?></option>
                         <option>Declining</option>
                        <option>Flat Rate</option>
                       </select>
					<br>
				
					<button class="btn btn-primary  btn-space btn-block" name="swiftbank_update_lpds" type="submit"><i class="fas fa-check-circle"></i> Save</button>	
              </div>
			  </div>
            </div>
          
			</div>
		</form>
        <!---Container Fluid-->
		</div>
     <?php include('footer.php'); ?>