<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_response ??= null;
include ('sidebar.php');
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
		  <a href="ntickets" class="btn btn-danger btn-sm float-right"><i class="fas fa-envelope"></i> Compose <i class="fas fa-pen"></i></a>
        </ol>

	<div class="container">
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center">MESSAGES</div>
      <div class="card-body">
		<table class="table">
	<thead>
	<tr class="border-0">
	    <th>From</th>
		<th>Subject</th>
		<th>Date</th>
		<th>Action</th>
	</tr>
	</thead>
	<tbody>
	<?php 
	$email=$_SESSION['emailaddress'];
	$ret= mysqli_query($swiftbank_con,"SELECT * FROM messages WHERE recipient='$email' ORDER BY id DESC");
	$num=mysqli_fetch_array($ret);
	if($num>0)
	{
	foreach($ret as $ret)
	{	?>
	<tr>
	    <td><?php echo $ret['sender']; ?></td>
	    <td><?php echo $ret['subject']; ?></td>
	    <td><?php echo $ret['posting_date']; ?></td>
	    <td><a href="message?rm=<?php echo $ret['id']; ?>" class="btn btn-info btn-sm">Open</a></td>
	</tr>
	</tbody>
	<?php $cnt=($cnt ?? 0)+1; }}else{$swiftbank_response = 'You have no messages yet';} ?>
</table>
<p class="text-center"><?php echo $swiftbank_response; ?></p>
		</div>
	</div>
</div>
  <br>
</div>
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>