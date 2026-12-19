<?php
include ('header.php');
include ('sidebar.php');
date_default_timezone_set('Africa/Nairobi');
$adate=date('Y-m-d');
$swiftreply = false;
//Gettining message path...
if(isset($_GET['rm'])){
$swift_msg = (int)$_GET['rm'];
$swift_me = swift_esc($_SESSION['login']); // customers may only open their own messages
$swiftbank_msgresult=mysqli_query($swiftbank_con, "SELECT * FROM messages WHERE id='$swift_msg' AND recipient='$swift_me'");
mysqli_query($swiftbank_con,"UPDATE messages SET status='2' WHERE id='$swift_msg' AND recipient='$swift_me'");//Updatng status as read...
}
if(empty($swiftbank_msgresult)) swift_not_found('This message');
if($swiftbank_msgresult){
		$swiftbank_msgrows = $swiftbank_msgresult->fetch_array();	
		if(!$swiftbank_msgrows) swift_not_found('This message');
		$swiftbank_msg_id = htmlspecialchars($swiftbank_msgrows['id'], ENT_QUOTES, 'UTF-8');
		$swiftbank_user_name = htmlspecialchars($swiftbank_msgrows['user'], ENT_QUOTES, 'UTF-8');
		$swiftbank_msg_subject = htmlspecialchars($swiftbank_msgrows['subject'], ENT_QUOTES, 'UTF-8');
		$swiftbank_msg_recipient = htmlspecialchars($swiftbank_msgrows['recipient'], ENT_QUOTES, 'UTF-8');
		$swiftbank_msg_sender = htmlspecialchars($swiftbank_msgrows['sender'], ENT_QUOTES, 'UTF-8');
		$swiftbank_msg_emailbody = $swiftbank_msgrows['emailbody'];
		$swiftbank_msg_date = htmlspecialchars($swiftbank_msgrows['posting_date'], ENT_QUOTES, 'UTF-8');
	}
	if(isset($_POST['swiftbank_reply'])){//trigger reply path...
		$swiftreply = true;
	}
	if(isset($_POST['swiftbank_send'])){;
		$id = $_POST['id'];
		$sender = filter_var($_POST['swiftbank_sender'], FILTER_SANITIZE_STRING);
		$user = filter_var($_POST['swiftbank_user'], FILTER_SANITIZE_STRING);
		$file = filter_var($_POST['swiftbank_file'], FILTER_SANITIZE_STRING);
		$recipient = filter_var($_POST['swiftbank_recipient'], FILTER_SANITIZE_STRING);
		$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
		$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
		$posting_date = filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$swiftbank_msg = mysqli_query($swiftbank_con,"INSERT INTO messages(sender,user,file,recipient,cc,subject,emailbody,posting_date) values('$sender','$user','$file','$recipient','$cc','$subject','$emailbody','$posting_date')");
		if($swiftbank_msg)
		{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Sent successfully';
		}
		}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <div class="alert bg-light">
		  <a href="ntickets" class="btn btn-danger btn-sm"><i class="fas fa-envelope"></i> Compose <i class="fas fa-pen"></i></a> 
		  <a href="inbox" class="btn btn-danger btn-sm"><i class="fas fa-arrow-left"></i> Messages</a>
        </div>

	<div class="container">
	<?php if($swiftreply == false): ?>
	<!--- reading message --->
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center"><?php echo $swiftbank_msg_subject; ?> - from <?php echo $swiftbank_msg_sender; ?> (<?php echo $swiftbank_msg_date; ?>) </div>
      <div class="card-body">
		<p><?php echo $swiftbank_msg_emailbody; ?></p>
		</div>
	</div>
	<!--- message ends --->
	<br>
	<form action="" method="post">
		<button type="submit" name="swiftbank_reply" class="btn btn-dark btn-space float-right"><i class="fas fa-comments"></i> Reply</button>
	</form>
	<?php else: ?>
	<!--- reply starts --->
	<div class="card mx-auto mt-5">
	<div class="card-header bg-dark text-white text-center"><?php echo $swiftbank_msg_subject; ?> - from <?php echo $swiftbank_msg_sender; ?> (<?php echo $swiftbank_msg_date; ?>) </div>
      <div class="card-body">
		<form action="" method="post">
					<div class="subject" hidden>
                            <div class="form-group row pt-2">
                                <label class="col-md-1 control-label">Sender</label>
                                <div class="col-md-11">
                                    <input class="form-control" type="text" name="swiftbank_sender" value="<?php echo $_SESSION['emailaddress'];?>">
									<input class="form-control" type="text" name="swiftbank_user" value="<?php echo $_SESSION['name'];?> <?php echo $_SESSION['name2'];?>" hidden>
									<input class="form-control" type="text" name="swiftbank_file" value="<?php echo $_SESSION['userphoto'];?>" hidden >
                                </div>
                            </div>
                        </div>
                    <div class="email-compose-fields">
                        <div class="to" hidden>
                            <div class="form-group row pt-0">
                                <label class="col-md-1 control-label">To:</label>
                                        <input type="text" name="swiftbank_recipient" hidden value="1">
                            </div>
                        </div>
                        <div class="to cc">
                            
                        </div>
                        <div class="subject">
                                    <input class="form-control" type="text" value="Re: <?php echo $swiftbank_msg_subject; ?>" name="swiftbank_subject">
                               <br>
                        </div>
                    </div>
                    <div class="email editor">
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <textarea class="form-control" name="swiftbank_emailbody" rows="6" placeholder="Your message"></textarea>
                            </div>
                        </div>
						<input type="text" name="swiftbank_posting_date" value="<?php echo $adate; ?>" hidden> 
						
                           <div class="col-md-12 ">
                                <div class="form-group">
                                <button class="btn btn-dark btn-space float-right" name="swiftbank_send" type="submit"><i class="fas fa-paper-plane"></i> Send</button>
                           </div>
						</form>
					</div>
			</div>
	<?php endif; ?>
	<!--- end reply --->
	</div>
	</div>
	<br>							
      <!-- /.container-fluid -->
<?php include('footer.php'); ?>