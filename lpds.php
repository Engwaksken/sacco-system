<?php
include ('header.php');
include ('sidebar.php');
?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="alert alert-success" >
		<h1>Apply for Loan</h1>
          <li class="breadcrumb-item" style="text-align:right; list-style-type:none;">
          </li>
        </ol>

        <!-- Loan products -->
        <hr>
		<?php
			$ret = mysqli_query($swiftbank_con,"SELECT * FROM loanpds ORDER BY id");
			$num=mysqli_fetch_array($ret);
			if($num>0)
			{
			foreach($ret as $ret)
			{	?>
		<div class='alert alert-dark' >
			<p> 
			<img src="uploads/<?php echo $ret['file']; ?>" style="height:80px; width:90px; float:left; margin:10px; border-radius:7px;">
			<strong><?php echo $ret['swiftbank_lpdsname']; ?> (Up to <?php echo $ret['swiftbank_limit']; ?>)</strong><br>
			<?php echo $ret['swiftbank_sdescription']; ?>
			</p>
			<a href="loanApplication?ud=<?php echo $ret['id']; ?>" class="btn btn-dark float-right">Apply Now</a> 
			<br><br>
            </div>

		 <?php $cnt=($cnt ?? 0)+1; }} ?>
		
      </div>
      <!-- /.container-fluid -->

      <!-- Sticky Footer -->
      <footer class="sticky-footer">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright © Your Website 2019</span>
          </div>
        </div>
      </footer>

    </div>
    <!-- /.content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin.min.js"></script>

</body>

</html>
