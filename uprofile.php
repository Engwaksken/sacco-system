<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swiftbank_dog_ ??= null;
include ('sidebar.php');
require_once('AfricasTalkingGateway.php');
date_default_timezone_set('Africa/Nairobi');
	if(isset($_POST['swiftbank_update']))
	{	//editing user profile...
	$id = $_POST['id'];
	$fname=filter_var($_POST['swiftbank_fname'], FILTER_SANITIZE_STRING);
	$lname=filter_var($_POST['swiftbank_lname'], FILTER_SANITIZE_STRING);
	$birthdate=filter_var($_POST['swiftbank_birthdate'], FILTER_SANITIZE_STRING);
	$gender=filter_var($_POST['swiftbank_gender'], FILTER_SANITIZE_STRING);
	$address=filter_var($_POST['swiftbank_address'], FILTER_SANITIZE_STRING);
	$state=filter_var($_POST['swiftbank_state'], FILTER_SANITIZE_STRING);
	$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$contact=filter_var($_POST['swiftbank_contact'], FILTER_SANITIZE_STRING);
	$occupation=filter_var($_POST['swiftbank_occupation'], FILTER_SANITIZE_STRING);
	$contact1 = $swiftbank_usermob;
	$bnk=filter_var($_POST['swiftbank_bnk'], FILTER_SANITIZE_STRING);
	$bnkno=filter_var($_POST['swiftbank_bnkno'], FILTER_SANITIZE_STRING);
	$accname=filter_var($_POST['swiftbank_accname'], FILTER_SANITIZE_STRING);
	$nok=filter_var($_POST['swiftbank_nok'], FILTER_SANITIZE_STRING);
	$nokrelationship=filter_var($_POST['swiftbank_nokrelationship'], FILTER_SANITIZE_STRING);
	$nokcontact=filter_var($_POST['swiftbank_nokcontact'], FILTER_SANITIZE_STRING);
	$password=md5($_POST['swiftbank_password']);
	$veriphone = '';
	if($contact==$contact1){
	$swiftbank_nsg=mysqli_query($swiftbank_con,"UPDATE users SET fname='$fname', lname='$lname', birthdate='$birthdate', gender='$gender', state='$state', email='$email', contact='$contact', occupation='$occupation', bnk='$bnk', bnkno='$bnkno', accname='$accname', nok='$nok', nokrelationship='$nokrelationship', nokcontact='$nokcontact', address='$address', password='$password' WHERE id='$id'");
	}else{
	$swiftbank_nsg=mysqli_query($swiftbank_con,"UPDATE users SET fname='$fname', lname='$lname', birthdate='$birthdate', gender='$gender', state='$state', email='$email', contact='$contact', occupation='$occupation', bnk='$bnk', bnkno='$bnkno', accname='$accname', nok='$nok', nokrelationship='$nokrelationship', nokcontact='$nokcontact', address='$address', password='$password', veriphone='$veriphone' WHERE id='$id'");
	}
if($swiftbank_nsg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_="Update successful!";
}
}
if(isset($_POST['swiftbank_updatefile']))
{	//updating user photo...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$accno=filter_var($_POST['swiftbank_accno'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', 'uploads/', 'image');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE borrowers SET file='$file' WHERE accno='$accno'");
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE payment SET file='$file' WHERE email='$accno'");
	$swiftbank_msg=mysqli_query($swiftbank_con,"UPDATE users SET file='$file' WHERE id='$id'");
if($swiftbank_msg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_="Passport update successful!";
}
}

	$verimsg = rand ( 10000 , 99999 );
if(isset($_POST['swiftbank_confveriphone'])){
    
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	
	$accno = $_SESSION['login'];
	
	$veriphone = $verimsg;
	
	$swiftverify = mysqli_query($swiftbank_con,"INSERT INTO mobilev (accno,veriphone) values ('$accno','$veriphone')");
    //sending sms
    $username = defined('AT_USERNAME') ? AT_USERNAME : 'sandbox';
    $apikey = defined('AT_APIKEY') ? AT_APIKEY : '';
    
    $recipients = $_POST['swiftbank_veriphone'];

    $gateway =new AfricasTalkingGateway($username, $apikey, "sandbox");
    
    $gateway ->sendMessage($recipients, "Vividfinancetrust:  ".$veriphone);
   
	echo '<script>window.location="mobileVerification";</script>';
}


function useJSON($url, $username, $apikey, $flash, $sendername, $messagetext, $recipients) {
    $gsm = array();
    $country_code = '256';
    $arr_recipient = explode(',', $recipients);
    foreach ($arr_recipient as $recipient) {
        $mobilenumber = trim($recipient);
        if (substr($mobilenumber, 0, 1) == '0'){
            $mobilenumber = $country_code . substr($mobilenumber, 1);
        }
        elseif (substr($mobilenumber, 0, 1) == '+'){
            $mobilenumber = substr($mobilenumber, 1);
        }
        $generated_id = uniqid('int_', false);
        $generated_id = substr($generated_id, 0, 30);
        $gsm['gsm'][] = array('msidn' => $mobilenumber, 'msgid' => $generated_id);
    }
    
     $username = defined('AT_USERNAME') ? AT_USERNAME : 'sandbox';
    $apikey = defined('AT_APIKEY') ? AT_APIKEY : '';
    $recipients= $mobilenumber;
  
    $gateway =new AfricasTalkingGateway($username, $apikey, "sandbox");
    $gateway ->sendMessage($recipients, $messagetext);
    
    // $message = array(
    //     'sender' => $sendername,
    //     'messagetext' => $messagetext,
    //     'flash' => "{$flash}",
    // );

    // $request = array('SMS' => array(
    //         'auth' => array(
    //             'username' => $username,
    //             'apikey' => $apikey
    //         ),
    //         'message' => $message,
    //         'recipients' => $gsm
    // ));
    // $json_data = json_encode($request);
    // if ($json_data) {
    //     $response = doPostRequest($url, $json_data, array('Content-Type: application/json'));
    //     $result = json_decode($response);
    //     return $result->response->status;
    // } else {
    //     return false;
    // }
}

/*

function useXML($url, $username, $apikey, $flash, $sendername, $messagetext, $recipients) {
    $country_code = '256';
    $arr_recipient = explode(',', $recipients);
    $count = count($arr_recipient);
    $msg_ids = array();
    $recipients = '';

    $xml = new SimpleXMLElement('<SMS></SMS>');
    $auth = $xml->addChild('auth');
    $auth->addChild('username', $username);
    $auth->addChild('apikey', $apikey);

    $msg = $xml->addChild('message');
    $msg->addChild('sender', $sendername);
    $msg->addChild('messagetext', $messagetext);
    $msg->addChild('flash', $flash);

    $rcpt = $xml->addChild('recipients');
    for ($i = 0; $i < $count; $i++) {
        $generated_id = uniqid('int_', false);
        $generated_id = substr($generated_id, 0, 30);
        $mobilenumber = trim($arr_recipient[$i]);
        if (substr($mobilenumber, 0, 1) == '0') {
            $mobilenumber = $country_code . substr($mobilenumber, 1);
        } elseif (substr($mobilenumber, 0, 1) == '+') {
            $mobilenumber = substr($mobilenumber, 1);
        }
        $gsm = $rcpt->addChild('gsm');
        $gsm->addchild('msidn', $mobilenumber);
        $gsm->addchild('msgid', $generated_id);
    }
    $xmlrequest = $xml->asXML();

    if ($xmlrequest) {
        $result = doPostRequest($url, $xmlrequest, array('Content-Type: application/xml'));
        $xmlresponse = new SimpleXMLElement($result);
        return $xmlresponse->status;
    }
    return false;
}

//Function to connect to SMS sending server using HTTP GET
function useHTTPGet($url, $username, $apikey, $flash, $sendername, $messagetext, $recipients) {
    $query_str = http_build_query(array('username' => $username, 'apikey' => $apikey, 'sender' => $sendername, 'messagetext' => $messagetext, 'flash' => $flash, 'recipients' => $recipients));
    return file_get_contents("{$url}?{$query_str}");
}

//Function to connect to SMS sending server using HTTP POST
function doPostRequest($url, $arr_params, $headers = array('Content-Type: application/x-www-form-urlencoded')) {
    $response = array();
    $final_url_data = $arr_params;
    if (is_array($arr_params)) {
        $final_url_data = http_build_query($arr_params, '', '&');
    }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $final_url_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    curl_setopt($ch, CURLOPT_VERBOSE, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response['body'] = curl_exec($ch);
    $response['code'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $response['body'];
}

*/
//documents...
if(isset($_POST['swiftbank_updocs']))
		{	//uploading loan docs...
						$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
						$fn = $_SESSION['name'];
						$ln = $_SESSION['name2'];
						$usern = "$fn ' '$ln";
						$docs_name=filter_var($_POST['swiftbank_docsname'], FILTER_SANITIZE_STRING);
						$usernumb = $swiftbank_userrow['id'];
						$useracc = $_SESSION['login'];
						$file = swift_save_upload('file', 'user/', 'doc');
						if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
						$a=date('Y-m-d');
						$swiftbank_ld=mysqli_query($swiftbank_con,"INSERT INTO userdoccs (usern,docs_name,usernumb,useracc,file,posting_date) values ('$usern','$docs_name','$usernumb','$useracc','$file','$a')");
					if($swiftbank_ld)
					{
						$swiftbank_dog_ = true;
						$swiftbank_alert_="Document has been added!";
					}
			}
?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
		<?php if($swiftbank_userveriphone<='0'): ?>
        <ol class="breadcrumb">
		  <a href="#" class="btn btn-danger btn-sm float-right" data-toggle="modal" data-target="#veriPhone" id="#modalLong"><i class="fas fa-mobile"></i> Verify phone number </a> 
        </ol>
		<?php else: ?>
		<?php endif; ?>
		<!--- alert info --->
		<?php if($swiftbank_dog_ == true): ?>
		<div class="alert alert-success alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
        <?php echo $swiftbank_alert_; ?>
        </div>
		<?php else: ?>
		<?php endif; ?>
	          <div class="row mb-3">
           <?php 
				$email=$_SESSION['login'];
				$ret= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE accno='$email'");
				$num=mysqli_fetch_array($ret);
				if($num>0)
				{
				foreach($ret as $ret)
				if($ret['file']<=0){
				$ret['file'] = 'user.jpg';
				}
				{	?>
            <!-- Account info-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  <a class="font-weight-bold" href="#" data-toggle="modal" data-target="#editPhoto">
			  <img src="uploads/<?php echo $ret['file'];?>" width="100%" id="cphoto">
			  </a>
                <div class="card-header py-4 bg-info d-flex flex-row align-items-center justify-content-between">
                 <p class="text-center"> <h6 class="m-0 font-weight-bold text-white"><?php echo $ret['fname'];?> <?php echo $ret['lname'];?></h6></p>
                </div>
				<a href="#" data-toggle="modal" data-target="#udocs" id="#modalLong">
				<div class="card-header py-4 bg-info d-flex flex-row align-items-center justify-content-between">
                 <p class="text-center"> <h6 class="m-0 font-weight-bold text-white"><i class='fa fa-id-card'></i> My Documents</h6></p>
                </div>
				</a>
                <div>
                </div>
              </div>
            </div>
          
		  
            <!-- Customer info -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center bg-info text-white justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white">My Profile</h6>
				  <button type="button" class="m-0 float-right btn bg-dark text-white btn-sm" data-toggle="modal" data-target="#editProfile"
                    id="#modalLong">Update Profile <i
                      class="fas fa-chevron-right"></i></button>
                </div>
                <div class="table-responsive">
                <div class="card-body border-top">
				
				<table class="table align-items-center table-flush table-striped">
						<tr class="border-0">
							<td>Date of birth:</td><td><?php echo $ret['birthdate'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Gender:</td><td><?php echo $ret['gender'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Date joined:</td><td><?php echo $ret['posting_date'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Phone:</td><td><?php echo $ret['contact'];?> <span class="text-success"><?php echo !empty($ret['veriphone']) ? '<i class="fas fa-check-circle"></i> Verified' : ''; ?></span></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Email:</td><td><?php echo $ret['email'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>District:</td><td><?php echo $ret['state'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address:</td><td><?php echo $ret['address'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Occupation:</td><td><?php echo $ret['occupation'];?></td>
							</tr>
							
							
							<tr class="bg-info text-white">
							<td>Next of kin:</td><td></td>
							</tr>
							
							<tr class="border-0">
							<td>Name:</td><td><?php echo $ret['nok'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Relationship:</td><td><?php echo $ret['nokrelationship'];?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address:</td><td><?php echo $ret['nokcontact'];?></td>
							</tr>
						</table>
						<?php $cnt=($cnt ?? 0)+1; }} ?>
					</div>
          <!--Row-->

          </div>
        </div>
		</div>
		</div>
		
			<!-- Editing user profile -->
          <div class="modal fade" id="editProfile" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Edit Profile</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<?php if($swiftbank_lc >= '1'): ?>
				<p class='text-danger text-center'>Please contact the management to update your profile. Thank you!</p>
				<?php else: ?>
                  <form action="" method="post">
				 <table class="table table-bordered">
				 <!---calling last editor--->
				 <input hidden type="text" name="swiftbank_lupdated" value="you" class="form-control">

				<tr class="border-0" hidden>
					<td>ID</td><td><input type="text" name="id" value="<?php echo $ret['id'];?>" class="form-control"></td>
					</tr>   
	
					<tr class="border-0">
					<td>First name</td><td><input type="text" name="swiftbank_fname" value="<?php echo $ret['fname'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Last name</td><td><input type="text" name="swiftbank_lname" value="<?php echo $ret['lname'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Date of birth</td><td><input type="date" name="swiftbank_birthdate" value="<?php echo $ret['birthdate'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Gender</td><td>
					<div class="form-group">
																
						<select name="swiftbank_gender" required class="form-control">
						<option selected="selected"><?php echo $ret['gender'];?></option>
						<option>Male</option>
						<option>Female</option>
						</select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Address</td><td><input type="text" name="swiftbank_address" value="<?php echo $ret['address'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>District</td><td><input type="text" name="swiftbank_state" value="<?php echo $ret['state'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Email</td><td><input type="text" name="swiftbank_email" value="<?php echo $ret['email'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Contact phone</td><td><input type="number" name="swiftbank_contact" value="<?php echo $ret['contact'];?>" class="form-control" placeholder="Verification required"></td>
					</tr>
					
					<tr class="border-0">
					<td>Occupation</td><td><input type="text" name="swiftbank_occupation" value="<?php echo $ret['occupation'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Next of kin</td><td><input type="text" name="swiftbank_nok" value="<?php echo $ret['nok'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Relationship</td><td><input type="text" name="swiftbank_nokrelationship" value="<?php echo $ret['nokrelationship'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Next of Kin contact No.</td><td><input type="number" name="swiftbank_nokcontact" value="<?php echo $ret['nokcontact'];?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Local Bank</td><td><input type="text" name="swiftbank_bnk" value="<?php echo $ret['bnk'];?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>Account name</td><td><input type="text" name="swiftbank_accname" value="<?php echo $ret['accname'];?>" class="form-control"></td>
					</tr>
						<tr class="border-0">
					<td>Bank Acc. No.</td><td><input type="text" name="swiftbank_bnkno" value="<?php echo $ret['bnkno'];?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>Password</td><td><input type="password" name="swiftbank_password" value="" class="form-control"></td>
					</tr>
					
					<tr hidden class="border-0">
					<td>Last updated date</td><td><input type="date" name="swiftbank_lupdateddate" value="<?php echo date('Y-m-d'); ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td></td><td><button class="btn btn-info btn-space btn-block" name="swiftbank_update" type="submit"><i class="fas fa-check"></i> Save Changes</button></td>
					</tr>
					</form>
					<?php endif; ?>
				</table>
                </div>
                <div class="modal-footer bg-info">
                  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
		  
		<!-- Editing user photo -->
          <div class="modal fade" id="editPhoto" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Update Photo</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post" enctype="multipart/form-data">
				<input type="text" name="id" value="<?php echo $ret['id'];?>" class="form-control" hidden>
				<input type="text" name="swiftbank_accno" value="<?php echo $ret['accno'];?>" class="form-control" hidden>
				<table class="table table-bordered">
				<tr class="border-0">
				<td>
				<img id="blah" src="img/user.jpg" alt="your image" width="100%" class="float-left mb-3">
				</td>
				<td>
				<label class="btn btn-info btn-block float-left"><i class="fas fa-folder-open"></i> Browse
				<input type="file" name="file" onchange="readURL(this);" accept="image/jpeg, image/png" class="form-control" required hidden> 
				</label>
				<button class="btn btn-warning btn-xs btn-block float-left" name="swiftbank_updatefile" type="submit"><i class="fas fa-upload"></i> Upload</button>
				</td>
				</tr>
				</table>
				</form>
				</div>
              </div>
            </div>
          </div>
		  
		  <!------ user docs ------>
		  <div class="modal fade" id="udocs" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">My Documents</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post" enctype="multipart/form-data">
				<div class='input-group mb-3'>
				<input type="text" class="form-control" name="swiftbank_docsname" placeholder="Document Name" required>
				<label class="btn btn-light ml-2"><i class="fas fa-folder-open"></i> Browse
				<input type="file" class="form-control" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" required hidden>
				</label>
				</div>
				<button type="submit" class="btn btn-info btn-block" name="swiftbank_updocs"><i class="fas fa-upload"></i> Upload</button>
				</form>
				<br>
				<table class="table table-bordered">
				<?php 
						$swiftbank_usa = $_SESSION['login'];
						$swiftbank_uno = $swiftbank_userrow['id'];
						$swiftbank_retts= mysqli_query($swiftbank_con,"SELECT * FROM userdoccs WHERE useracc='$swiftbank_usa' AND usernumb='$swiftbank_uno'");
						$swiftbank_numss=mysqli_fetch_array($swiftbank_retts);
						if($swiftbank_numss>0)
						{
						foreach($swiftbank_retts as $swiftbank_retts)
						{	?>
					<tr class="border-0">
					<td><a href="user/<?php echo $swiftbank_retts['file'];?>" download><i class="fas fa-download"></i> <?php echo $swiftbank_retts['docs_name'];?></a></td>
					</tr>
					<?php $cnt=($cnt ?? 0)+1; }} ?>
				</table>
				</div>
              </div>
            </div>
          </div>
		  <!---- end loan docs ---->
		  
      <!-- /.container-fluid -->
<script  src="js/script.js"></script>
<?php include('footer.php'); ?>