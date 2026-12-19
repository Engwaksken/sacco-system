<?php
include ('header.php');
date_default_timezone_set('Africa/Lagos');
$adate=date('Y-m-d');
$swiftreply = false;
//message path...
if(isset($_GET['ds'])){
$swift_msg = (int)$_GET['ds'];
$swiftbank_msgresult=mysqli_query($swiftbank_con, "SELECT * FROM messages WHERE id='$swift_msg'");
mysqli_query($swiftbank_con,"UPDATE messages SET status='1' WHERE id='$swift_msg'");//Updatng status as read...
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
		$recipient = filter_var($_POST['swiftbank_recipient'], FILTER_SANITIZE_STRING);
		$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
		$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
		$posting_date = filter_var($_POST['swiftbank_posting_date'], FILTER_SANITIZE_STRING);
		$swiftbank_msg = mysqli_query($swiftbank_con,"INSERT INTO messages(sender,recipient,cc,subject,emailbody,posting_date) values('$sender','$recipient','$cc','$subject','$emailbody','$posting_date')");
		if($swiftbank_msg)
		{
		$swiftbank_dog_ = true;
		$swiftbank_alert_ = 'Sent successfully';
		}
		}
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h6 class="h3 mb-0 text-gray-800"><i class='fas fa-comments'></i> <?php echo $swiftbank_msg_subject; ?> | <?php echo $swiftbank_user_name; ?> | <?php echo $swiftbank_msg_date; ?></h6>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="messages" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-arrow-left"></i> Messages</a></li>
				  </ol>
          </div>

          <!-- Row -->
            <div class="row">
            <!-- Manage staff -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
				  <!----- reading message ----->
				  <?php if($swiftreply == false): ?>
				  <?php echo $swiftbank_msg_emailbody; ?>
				  <br>
				  <form action="" method="post">
				  <button type="submit" name="swiftbank_reply" class="btn btn-primary btn-space float-right"><i class="fas fa-reply"></i> Reply</button>
				  </form>
				  <!----- reply path ----->
				  <?php else: ?>
				  <form action="" method="post">
					<div class="subject" hidden>
                            <div class="form-group row pt-2">
                                <label class="col-md-1 control-label">Sender</label>
                                <div class="col-md-11">
                                    <input class="form-control" type="text" name="swiftbank_sender" value="Admin">
                                </div>
                            </div>
                        </div>
                    <div class="email-compose-fields">
                        <div class="to" hidden>
                            <div class="form-group row pt-0">
                                <label class="col-md-1 control-label">To:</label>
                                        <input type="text" name="swiftbank_recipient" hidden value="<?php echo $swiftbank_msg_sender; ?>">
                            </div>
                        </div>
                        <div class="to cc">
                            
                        </div>
                        <div class="subject">
                                <label class="col-md-1 control-label">Subject</label>
                                    <input class="form-control" type="text" value="Re: <?php echo $swiftbank_msg_subject; ?>" name="swiftbank_subject">
                               <br>
                        </div>
                    </div>
                    <div class="email editor">
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <label class="control-label sr-only">Message </label>
                                <textarea class="form-control" name="swiftbank_emailbody" rows="6" placeholder="Your message"></textarea>
                            </div>
                        </div>
						<input type="text" name="swiftbank_posting_date" value="<?php echo $adate; ?>" hidden> 
                        <div class="email action-send">
                            <div class="col-md-12 ">
                                <div class="form-group">
                                    <button class="btn btn-primary btn-space float-right" name="swiftbank_send" type="submit"><i class="fas fa-comment"></i> Send</button>
                                </div>
								</form>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
				</div>
				<!---- end message ----->	
					
                </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!--Row-->

        </div>
        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>