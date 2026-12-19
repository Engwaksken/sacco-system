<?php
include ('header.php');
include ('sidebar.php');
?>

    <div id="content-wrapper">
      <div class="container-fluid">
	<div class="container">
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center">MY FIXED DEPOSITS</div>
      <div class="card-body table-responsive">
		<table class="table">
	<thead>
	<tr>
	    <th>Start Date</th>
	    <th>Amount</th>
		<th>Interest</th>
	    <th>Status</th>
		<th>Action</th>
	</tr>
	</thead>
	<tbody>
	<?php 
		$accno = $_SESSION['login'];
		$swiftbank_fdptquery = "SELECT * FROM fixedd WHERE accno='$accno'";
		$swiftbank_fdptresults = mysqli_query($swiftbank_con,$swiftbank_fdptquery);
		while($swiftbank_fdptrow = mysqli_fetch_array($swiftbank_fdptresults)){
		$swiftbank_fdptid = htmlspecialchars($swiftbank_fdptrow['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptuser = htmlspecialchars($swiftbank_fdptrow['user'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptdepositeAmount = htmlspecialchars($swiftbank_fdptrow['depositeAmount'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptperiod = htmlspecialchars($swiftbank_fdptrow['period'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptpreturn = htmlspecialchars($swiftbank_fdptrow['preturn'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptinterest = htmlspecialchars($swiftbank_fdptrow['interest'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptcomment = htmlspecialchars($swiftbank_fdptrow['comment'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptstatus = htmlspecialchars($swiftbank_fdptrow['status'], ENT_QUOTES, 'UTF-8');
		$swiftbank_fdptdate = htmlspecialchars($swiftbank_fdptrow['posting_date'], ENT_QUOTES, 'UTF-8');
		if($swiftbank_fdptid==0){
			$swiftbank_response = 'You have no active Fixed Deposit';
		}
		//counting the days...
		$swiftbank_currentDate = date('Y-m-d');
		$swiftbank_dt = $swiftbank_currentDate;
		$swiftbank_start = strtotime($swiftbank_fdptdate);
		$swiftbank_end = strtotime($swiftbank_dt);
		//getting the number of days since the last transaction...
		$swiftbank_diff = ($swiftbank_end-$swiftbank_start)/60/60/24;
		echo "<tr>";
		echo "<td>".$swiftbank_fdptdate."</td>";
		echo "<td>".$swiftbank_fdptdepositeAmount."</td>";
		echo "<td>".$swiftbank_fdptinterest."</td>";
		echo "<td><i class='fas fa-circle-notch fa-spin'></i> ".$swiftbank_diff."/".$swiftbank_fdptperiod." days</td>";
		echo "<td>
	<!--<a class='btn bg-info text-white btn-sm' href='edex?ee=".$swiftbank_fdptid."'>Liquidate</a>-->
	<a class='btn bg-info text-white btn-sm' href='#'>Liquidate</a>
		</div>
		</div>
		</td>";
		echo "</tr>";
		
	}
	?>
	</tbody>
</table>
		</div>
	</div>
</div>
  <br>
</div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>