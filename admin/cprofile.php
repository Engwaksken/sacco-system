<?php
include ('header.php');
// defaults for values that are only set after an action (avoids PHP 8 warnings)
$swift_respnse ??= null;
date_default_timezone_set('Africa/Nairobi');
if(isset($_GET['v'])){//getting user info...
$user_account= $_GET['v'];
$swiftbank_result=mysqli_query($swiftbank_con, "SELECT * FROM users WHERE accno='".swift_esc($user_account)."'");
}
//if($swiftbank_result){
		if(empty($swiftbank_result)) swift_not_found('This customer');
		$swiftbank_row = $swiftbank_result->fetch_array();	
		if(!$swiftbank_row) swift_not_found('This customer');
		$swiftbank_id = htmlspecialchars($swiftbank_row['id'], FILTER_SANITIZE_STRING);
        $swiftbank_fname = htmlspecialchars($swiftbank_row['fname'], FILTER_SANITIZE_STRING);
		$swiftbank_lname = htmlspecialchars($swiftbank_row['lname'], FILTER_SANITIZE_STRING);
		$swiftbank_username = "$swiftbank_fname ' '$swiftbank_lname";
        $swiftbank_accno = htmlspecialchars($swiftbank_row['accno'], FILTER_SANITIZE_STRING);
		$swiftbank_birthdate = htmlspecialchars($swiftbank_row['birthdate'], FILTER_SANITIZE_STRING);
		$swiftbank_gender = htmlspecialchars($swiftbank_row['gender'], FILTER_SANITIZE_STRING);
		$swiftbank_address = htmlspecialchars($swiftbank_row['address'], FILTER_SANITIZE_STRING);
		$swiftbank_occupation = htmlspecialchars($swiftbank_row['occupation'], FILTER_SANITIZE_STRING);
		$swiftbank_contact = htmlspecialchars($swiftbank_row['contact'], FILTER_SANITIZE_STRING);
		$swiftbank_state = htmlspecialchars($swiftbank_row['state'], FILTER_SANITIZE_STRING);
		$swiftbank_email = htmlspecialchars($swiftbank_row['email'], FILTER_SANITIZE_STRING);
		$swiftbank_nok = htmlspecialchars($swiftbank_row['nok'], FILTER_SANITIZE_STRING);
		$swiftbank_nokrelationship = htmlspecialchars($swiftbank_row['nokrelationship'], FILTER_SANITIZE_STRING);
		$file = htmlspecialchars($swiftbank_row['file'], FILTER_SANITIZE_STRING);
		$swiftbank_nokcontact = htmlspecialchars($swiftbank_row['nokcontact'], FILTER_SANITIZE_STRING);
		$swiftbank_bnk = htmlspecialchars($swiftbank_row['bnk'], FILTER_SANITIZE_STRING);
		$swiftbank_bnkno = htmlspecialchars($swiftbank_row['bnkno'], FILTER_SANITIZE_STRING);
		$swiftbank_accname = htmlspecialchars($swiftbank_row['accname'], FILTER_SANITIZE_STRING);
		$swiftbank_posting_date = htmlspecialchars($swiftbank_row['posting_date'], FILTER_SANITIZE_STRING);
		$swiftbank_addedby = htmlspecialchars($swiftbank_row['addedby'], FILTER_SANITIZE_STRING);
		$swiftbank_accofficer = htmlspecialchars($swiftbank_row['accofficer'], FILTER_SANITIZE_STRING);
		$swiftbank_lupdated = htmlspecialchars($swiftbank_row['lupdated'], FILTER_SANITIZE_STRING);
		$swiftbank_lupdateddate = htmlspecialchars($swiftbank_row['lupdateddate'], FILTER_SANITIZE_STRING);
		$swiftbank_user_id = htmlspecialchars($swiftbank_row['user_id'], FILTER_SANITIZE_STRING);
		$swiftbank_sign = htmlspecialchars($swiftbank_row['sign'], FILTER_SANITIZE_STRING);
		$swiftbank_veriphone = htmlspecialchars($swiftbank_row['veriphone'], FILTER_SANITIZE_STRING);
		$swiftbank_mv = '';
		if($swiftbank_veriphone!=''){
			$swiftbank_mv = "<span class='text-success'>Verified</span>";
		}else{
			$swiftbank_mv = "<span class='text-danger'></span>";
		}
		if($file<=0){
			$file = 'user.jpg';
		}
		if($swiftbank_contact<=0){
			$swiftbank_contact = '000 000 000';
		}
		if($swiftbank_accofficer==''){
			$swiftbank_accofficer = 'Nil';
		}
		$swiftbank_bDate = date('l jS F Y', strtotime("$swiftbank_birthdate"));//date of birth...
		$swiftbank_dJoin = date('jS F Y', strtotime("$swiftbank_posting_date"));//date joined...
	//}
	if(isset($_POST['swiftbank_update']))
{	//updating user profile...
	$id = $_POST['swiftbank_user_id'];
	$fname=filter_var($_POST['swiftbank_fname'], FILTER_SANITIZE_STRING);
	$lname=filter_var($_POST['swiftbank_lname'], FILTER_SANITIZE_STRING);
	$birthdate=filter_var($_POST['swiftbank_birthdate'], FILTER_SANITIZE_STRING);
	$gender=filter_var($_POST['swiftbank_gender'], FILTER_SANITIZE_STRING);
	$address=filter_var($_POST['swiftbank_address'], FILTER_SANITIZE_STRING);
	$state=filter_var($_POST['swiftbank_state'], FILTER_SANITIZE_STRING);
	$email=filter_var($_POST['swiftbank_email'], FILTER_SANITIZE_STRING);
	$contact=filter_var($_POST['swiftbank_contact'], FILTER_SANITIZE_STRING);
	$occupation=filter_var($_POST['swiftbank_occupation'], FILTER_SANITIZE_STRING);
	$bnk=filter_var($_POST['swiftbank_bnk'], FILTER_SANITIZE_STRING);
	$bnkno=filter_var($_POST['swiftbank_bnkno'], FILTER_SANITIZE_STRING);
	$accname=filter_var($_POST['swiftbank_accname'], FILTER_SANITIZE_STRING);
	$accno=filter_var($_POST['swiftbank_accno'], FILTER_SANITIZE_STRING);
	$nok=filter_var($_POST['swiftbank_nok'], FILTER_SANITIZE_STRING);
	$nokrelationship=filter_var($_POST['swiftbank_nokrelationship'], FILTER_SANITIZE_STRING);
	$nokcontact=filter_var($_POST['swiftbank_nokcontact'], FILTER_SANITIZE_STRING);
	$accofficer = filter_var($_POST['swiftbank_accofficer'], FILTER_SANITIZE_STRING);
	$lupdated=filter_var($_POST['swiftbank_lupdated'], FILTER_SANITIZE_STRING);
	$lupdateddate=filter_var($_POST['swiftbank_lupdateddate'], FILTER_SANITIZE_STRING);
		$password=md5($_POST['password']);
	$user = "$fname ' '$lname";
	$swiftbank_other_tables = $swiftbank_username;
	$swiftbank_nsg=mysqli_query($swiftbank_con,"UPDATE users SET fname='$fname', lname='$lname', birthdate='$birthdate', gender='$gender', state='$state', email='$email', contact='$contact', occupation='$occupation', bnk='$bnk', bnkno='$bnkno', accname='$accname', accno='$accno', nok='$nok', nokrelationship='$nokrelationship', nokcontact='$nokcontact', address='$address', accofficer='$accofficer', lupdated='$lupdated', lupdateddate='$lupdateddate',password='$password' WHERE id='$id'");
	$swiftbank_uptrans=mysqli_query($swiftbank_con,"UPDATE transactions SET user='$user', email='$accno' WHERE user='$swiftbank_other_tables'");
	$swiftbank_uptrans_eu=mysqli_query($swiftbank_con,"UPDATE transactions SET euser='$user' WHERE euser='$swiftbank_other_tables'");
	$swiftbank_upborr=mysqli_query($swiftbank_con,"UPDATE borrowers SET borrower='$user', accofficer='$accofficer', accno='$accno' WHERE user_id='$id'");
	$swiftbank_upaccof=mysqli_query($swiftbank_con,"UPDATE payment SET accofficer='$accofficer', email='$accno' WHERE user_id='$id'");
	$swiftbank_uppay=mysqli_query($swiftbank_con,"UPDATE payment SET borrower='$user' WHERE user_id='$id'");
	$swiftbank_upmsg=mysqli_query($swiftbank_con,"UPDATE messages SET user='$user' WHERE user='$swiftbank_other_tables'");
	$swiftbank_upfd=mysqli_query($swiftbank_con,"UPDATE fixedd SET user='$user', accno='$accno' WHERE user='$swiftbank_other_tables'");
	$swiftbank_upusacco=mysqli_query($swiftbank_con,"UPDATE sacco SET swift_user='$user', accno='$accno' WHERE user_no='$id'");
	$swiftbank_upmob=mysqli_query($swiftbank_con,"UPDATE mobilev SET accno='$accno' WHERE accno='$accno'");
if($swiftbank_nsg)
{
	$swiftbank_dog_ = true;
	$swiftbank_alert_="Update successful!";
}
//}
//documents...
if(isset($_POST['swiftbank_updocs']))
{	//uploading loan docs...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$fn = $swiftbank_fname;
	$ln = $swiftbank_lname;
	$usern = "$fn ' '$ln";
	$docs_name=filter_var($_POST['swiftbank_docsname'], FILTER_SANITIZE_STRING);
	$usernumb = $swiftbank_id;
	$useracc = $swiftbank_accno;
	$file = swift_save_upload('file', '../user/', 'doc');
	if(!$file){ swift_flash($file === null ? 'Please choose a file to upload.' : $GLOBALS['swift_upload_error'], 'danger'); swift_redirect(); }
	$a=date('Y-m-d');
	$swiftbank_ld=mysqli_query($swiftbank_con,"INSERT INTO userdoccs (usern,docs_name,usernumb,useracc,file,posting_date) values ('$usern','$docs_name','$usernumb','$useracc','$file','$a')");
	if($swiftbank_ld)
		{
	echo '<script>window.location="cprofile?v='.$swiftbank_accno.'";</script>';
		}
}
if(isset($_POST['swiftbank_updatefile']))
{	//updating user photo...
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$accno=filter_var($_POST['swiftbank_accno'], FILTER_SANITIZE_STRING);
	$file = swift_save_upload('file', '../uploads/', 'image');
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
	// Sending messages...
	if(isset($_POST['swiftbank_sendmsg'])){;
	$id = filter_var($_POST['id'], FILTER_SANITIZE_STRING);
	$sendtoemail = filter_var($_POST['swiftbank_sendtoemail'], FILTER_SANITIZE_STRING);
	$sender = filter_var($_POST['swiftbank_sender'], FILTER_SANITIZE_STRING);
	$recipient = filter_var($_POST['swiftbank_recipient'], FILTER_SANITIZE_STRING);
	$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
	$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
	$a=date('Y-m-d');
	$swiftbank_msgs = mysqli_query($swiftbank_con,"INSERT INTO messages(sender,recipient,cc,subject,emailbody,posting_date) values('$sender','$recipient','$cc','$subject','$emailbody','$a')");
	if($swiftbank_msgs)
	{
		$sendtoemail = filter_var($_POST['swiftbank_sendtoemail'], FILTER_SANITIZE_STRING);
		if($sendtoemail == 1){
		$sender = filter_var($_POST['swiftbank_sender'], FILTER_SANITIZE_STRING);
		$recipient = filter_var($_POST['swiftbank_recipient'], FILTER_SANITIZE_STRING);
		$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
		$emailbody = filter_var($_POST['swiftbank_emailbody'], FILTER_SANITIZE_STRING);
		
		$to = $recipient;
		$subject = filter_var($_POST['swiftbank_subject'], FILTER_SANITIZE_STRING);
		$msg = $emailbody;
		$msg = wordwrap($msg,70);
		$headers = "From: noreply@frain.com";
		mail($to, $subject, $msg, $headers);
		$swiftbank_dog_ = true;
		$swiftbank_alert = 'Messages sent successfully';
		}
		else{
			$swiftbank_dog_ = true;
			$swiftbank_alert = 'Message sent successfully';
		}
		}
	}}
$json_url = "http://api.ebulksms.com:8080/sendsms.json";
$xml_url = "http://api.ebulksms.com:8080/sendsms.xml";
$http_get_url = "http://api.ebulksms.com:8080/sendsms";
$username = $swiftbank_syssusername;
$apikey = $swiftbank_syssapi;
$swiftbank_username = $swiftbank_susername;
$swiftbank_apikey = $swiftbank_sapi;

if (isset($_POST['button'])) {
    $username = $swiftbank_susername;
    $apikey = $swiftbank_sapi;
    $sendername = substr($_POST['sender_name'], 0, 11);
    $recipients = $_POST['telephone'];
    $message = $_POST['message'];
    $flash = 0;
    if (get_magic_quotes_gpc()) {
        $message = stripslashes($_POST['message']);
    }
    $message = substr($_POST['message'], 0, 160);
#Use the next line for HTTP POST with JSON
    $result = useJSON($json_url, $username, $apikey, $flash, $sendername, $message, $recipients);

}

function useJSON($url, $username, $apikey, $flash, $sendername, $messagetext, $recipients) {
    $gsm = array();
    $country_code = '234';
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
    $message = array(
        'sender' => $sendername,
        'messagetext' => $messagetext,
        'flash' => "{$flash}",
    );

    $request = array('SMS' => array(
            'auth' => array(
                'username' => $username,
                'apikey' => $apikey
            ),
            'message' => $message,
            'recipients' => $gsm
    ));
    $json_data = json_encode($request);
    if ($json_data) {
        $response = doPostRequest($url, $json_data, array('Content-Type: application/json'));
        $result = json_decode($response);
        return $result->response->status;
    } else {
        return false;
    }
}

function useXML($url, $username, $apikey, $flash, $sendername, $messagetext, $recipients) {
    $country_code = '234';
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
?>

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Member Profile</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
		  
		 

          <div class="row mb-3">
            <!-- Earnings (Monthly) Card Example -->
           
            <!-- Borrower info-->
            <div class="col-xl-4 col-lg-5 ">
              <div class="card">
			  <a class="font-weight-bold" href="#" data-toggle="modal" data-target="#editPhoto">
			  <img src="../uploads/<?php echo $file; ?>" width="100%" id="cphoto">
			  </a>
                <div class="card-header py-4 bg-gradient-info d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white"><?php echo $swiftbank_fname; ?> <?php echo $swiftbank_lname; ?> - <?php echo $swiftbank_accno; ?></h6>
                </div>
                <div>
				
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="#">
                      <div class="small text-gray-500 message-time font-weight-bold">Account Officer: <?php echo $swiftbank_accofficer; ?></div>
					  </a>
					  </div>
					  <div class="customer-message align-items-center">
					  <a class="font-weight-bold" href="#">
					  <div class="small text-gray-500 message-time font-weight-bold">Local Bank: <?php echo $swiftbank_bnk; ?></div>
					  </a>
					  </div>
					  <div class="customer-message align-items-center">
					  <a class="font-weight-bold" href="#">
					  <div class="small text-gray-500 message-time font-weight-bold">Account Number: <?php echo $swiftbank_bnkno; ?></div>
					  </a>
					  </div>
					  <div class="customer-message align-items-center">
					  <a class="font-weight-bold" href="#">
					  <div class="small text-gray-500 message-time font-weight-bold">Account Name: <?php echo $swiftbank_accname; ?></div>
                    </a>
                  </div>
				  
                  <div class="card-footer text-center bg-gradient-primary">
                    <a class="m-0 small text-white card-link" href="sah?sah=<?php echo $swiftbank_id; ?>">Go to Savings <i
                        class="fas fa-chevron-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          
		  
            <!-- Customer info -->
            <div class="col-xl-8 col-lg-7 mb-4">
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center bg-gradient-primary text-white justify-content-between">
                  <h6 class="m-0 font-weight-bold text-white">Last updated: <?php echo $swiftbank_lupdateddate; ?></h6>
				  <a href='#' class='btn btn-sm bg-gradient-primary text-white' data-toggle="modal" data-target="#sendMessage" id="#modalLong"><i class='fas fa-envelope' data-toggle='tooltip' data-placement='top' title='Send Message'></i></a>
				  <a href='#' class='btn btn-sm bg-gradient-primary text-white float-right' data-toggle="modal" data-target="#sendSms" id="#modalLong"><i class='fas fa-mobile' data-toggle='tooltip' data-placement='top' title='Send SMS' ></i></a>
				  <?php if($_SESSION['swiftbank_edcus']=='Yes'): ?>
				  <button type="button" class="m-0 float-right btn bg-gradient-primary text-white btn-sm" data-toggle="modal" data-target="#editProfile"
                    id="#modalLong">Edit Profile <i
                      class="fas fa-chevron-right"></i></button>
					<?php else: ?>
					<?php endif; ?>
                </div>
                <div class="table-responsive">
                <div class="card-body border-top">
				<table class="table align-items-center table-flush table-bordered">
						<tr class="bg-gradient-info text-white">
							<td>Customer info</td><td></td>
							</tr>

						<tr class="border-0">
							<td>Date of birth</td><td><?php echo $swiftbank_bDate; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Gender</td><td><?php echo $swiftbank_gender; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Date joined</td><td><?php echo $swiftbank_dJoin; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Phone</td><td><?php echo $swiftbank_contact; ?> <?php echo $swiftbank_mv; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Email</td><td><?php echo $swiftbank_email; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>District</td><td><?php echo $swiftbank_state; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address</td><td><?php echo $swiftbank_address; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Occupation</td><td><?php echo $swiftbank_occupation; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Documents</td><td><a href="#" data-toggle="modal" data-target="#udocs" id="#modalLong">Manage Documents</a></td>
							</tr>							
							
							<tr class="bg-gradient-info text-white">
							<td>Next of kin</td><td></td>
							</tr>
							
							<tr class="border-0">
							<td>Name</td><td><?php echo $swiftbank_nok; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Relationship</td><td><?php echo $swiftbank_nokrelationship; ?></td>
							</tr>
							
							<tr class="border-0">
							<td>Contact Address</td><td><?php echo $swiftbank_nokcontact; ?></td>
							</tr>
						</table>
					</div>
          <!--Row-->

          </div>
        </div>
		</div>
		</div>
		<?php if($_SESSION['swiftbank_edcus']=='Yes'): ?>
		<!-- Editing user profile -->
          <div class="modal fade" id="editProfile" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Edit Profile</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <form action="" method="post">
				 <table class="table table-bordered">
				 <!---calling last editor--->
				 <input hidden type="text" name="swiftbank_lupdated" value="you" class="form-control">

				<tr class="border-0" hidden>
					<td>ID</td><td><input type="text" name="id" value="<?php echo $swiftbank_id; ?>" class="form-control"></td>
					</tr>   

				<tr class="border-0" hidden>
					<td>User ID</td><td><input type="text" name="swiftbank_user_id" value="<?php echo $swiftbank_id; ?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>Account No.</td><td><input type="text" name="swiftbank_accno" value="<?php echo $swiftbank_accno; ?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>First name</td><td><input type="text" name="swiftbank_fname" value="<?php echo $swiftbank_fname; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Last name</td><td><input type="text" name="swiftbank_lname" value="<?php echo $swiftbank_lname; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Date of birth</td><td><input type="date" name="swiftbank_birthdate" value="<?php echo $swiftbank_birthdate; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Gender</td><td>
					<div class="form-group">
																
						<select name="swiftbank_gender" required class="form-control">
						<option selected="selected"><?php echo $swiftbank_gender; ?></option>
						<option>Male</option>
						<option>Female</option>
						</select>
					</div>
					</td>
					</tr>
					
					<tr class="border-0">
					<td>Address</td><td><input type="text" name="swiftbank_address" value="<?php echo $swiftbank_address; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>District</td><td><input type="text" name="swiftbank_state" value="<?php echo $swiftbank_state; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Email</td><td><input type="text" name="swiftbank_email" value="<?php echo $swiftbank_email; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Contact phone</td><td><input type="text" name="swiftbank_contact" value="<?php echo $swiftbank_contact; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Occupation</td><td><input type="text" name="swiftbank_occupation" value="<?php echo $swiftbank_occupation; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Account Officer</td><td>
					   <div class="form-group">
																
						<select name="swiftbank_accofficer" required class="form-control">
						<option selected="selected"><?php echo $swiftbank_accofficer; ?></option>
						 <?php
						$swiftbank_rets= mysqli_query($swiftbank_con,"SELECT * FROM employees");
						$swiftbank_num=mysqli_fetch_array($swiftbank_rets);
						if($swiftbank_num>0)
						{
						foreach($swiftbank_rets as $swiftbank_rets)
						{	?> 
						<option><?php echo $swiftbank_rets['fname']; ?> <?php echo $swiftbank_rets['lname']; ?></option>
						<?php $cnt=($cnt ?? 0)+1; }} ?>
						</select>
					</div></td>
					</tr>
					
					<tr class="border-0">
					<td>Next of kin</td><td><input type="text" name="swiftbank_nok" value="<?php echo $swiftbank_nok; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Relationship</td><td><input type="text" name="swiftbank_nokrelationship" value="<?php echo $swiftbank_nokrelationship; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Next of kin contact</td><td><input type="text" name="swiftbank_nokcontact" value="<?php echo $swiftbank_nokcontact; ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td>Local Bank</td><td><input type="text" name="swiftbank_bnk" value="<?php echo $swiftbank_bnk; ?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>Account name</td><td><input type="text" name="swiftbank_accname" value="<?php echo $swiftbank_accname; ?>" class="form-control"></td>
					</tr>
						<tr class="border-0">
					<td>Bank Acc. No.</td><td><input type="text" name="swiftbank_bnkno" value="<?php echo $swiftbank_bnkno; ?>" class="form-control"></td>
					</tr>
					<tr class="border-0">
					<td>Password</td><td><input type="password" name="password" value="" class="form-control"></td>
					</tr>
					
					<tr hidden class="border-0">
					<td>Last updated date</td><td><input type="date" name="swiftbank_lupdateddate" value="<?php echo date('Y-m-d'); ?>" class="form-control"></td>
					</tr>
					
					<tr class="border-0">
					<td></td><td><button class="btn btn-primary btn-space" name="swiftbank_update" type="submit"><i class="icon s7-mail"></i>Save Changes</button></td>
					</tr>
					</form>

				</table>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
		<?php else: ?>
		<?php endif; ?>
		
		<?php if($_SESSION['swiftbank_edcus']=='Yes'): ?>
		  <!-- Editing user photo -->
          <div class="modal fade" id="editPhoto" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-info text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle">Update Photo</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				 <form action="" method="post" enctype="multipart/form-data">
				<input type="text" name="id" value="<?php echo $swiftbank_id; ?>" class="form-control" hidden>
				<input type="text" name="swiftbank_accno" value="<?php echo $swiftbank_accno; ?>" class="form-control" hidden>
				<table class="table table-bordered">
				<tr class="border-0">
				<td>
				<img id="blah" src="../img/user.jpg" alt="your image" width="100%" class="float-left mb-3">
				</td>
				<td>
				<label class="btn btn-info btn-block float-left"><i class="fas fa-folder-open"></i> Browse
				<input type="file" name="file" onchange="readURL(this);" accept="image/jpeg, image/png" class="form-control" hidden> 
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
		<?php else: ?>
		<?php endif; ?>
		
		   <!-- Sending message... -->
          <div class="modal fade" id="sendMessage" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle"><i class="fas fa-envelope"></i> Send Message</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
                       <input hidden class="form-control" type="text" name="swiftbank_sender" value="Admin" placeholder="Sender">
					   <input hidden class="form-control" type="text" name="swiftbank_recipient" value="<?php echo $swiftbank_email; ?>">
					   
						<input class="form-control" type="text" name="swiftbank_subject" placeholder="Subject">
					    <br>
						<textarea class="form-control" id="summernote" name="swiftbank_emailbody" rows="6" placeholder="Your message"></textarea>
						<br>
						<div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input lg" name="swiftbank_sendtoemail" value="1" id="customSwitch1">
                        <label class="custom-control-label" for="customSwitch1">Send copy to email</label>
                      </div>
						<br>
						<div class="form-group">
                           <button class="btn btn-primary btn-space btn-block" name="swiftbank_sendmsg" type="submit"><i class="fas fa-envelope"></i> Send</button>
                        </div>
				</form>
				</div>
              </div>
            </div>
          </div>
		  
		  <!-- Sending sms... -->
          <div class="modal fade" id="sendSms" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                  <h5 class="modal-title" id="exampleModalLongTitle"><i class="fas fa-mobile"></i> Send SMS</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
				<form action="" method="post">
				<input hidden class="form-control" type="text" name="username" value="capyrocho@gmail.com">
				<input hidden name="apikey" value="d2737de34cb5e0cedd4380df433db0be8ff86bba">
					   <input hidden class="form-control" type="text" name="telephone" value="<?php echo $swiftbank_contact; ?>">
						<input class="form-control" type="text" name="sender_name" value="<?php echo $swiftbank_title; ?>" placeholder="Sender Name">
					    <br>
						<textarea class="form-control" id="summernote" name="message" rows="4" placeholder="Your message"></textarea>
						<br>
						<div class="form-group">
                           <button class="btn btn-primary btn-space btn-block" name="button" type="submit"><i class="fas fa-envelope"></i> Send</button>
                        </div>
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
                  <h5 class="modal-title" id="exampleModalLongTitle">Customer's Documents</h5>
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
						$swiftbank_usa = $swiftbank_accno;
						$swiftbank_uno = $swiftbank_id;
						$swiftbank_rettss= mysqli_query($swiftbank_con,"SELECT * FROM userdoccs WHERE useracc='$swiftbank_usa' AND usernumb='$swiftbank_uno'");
						$swiftbank_numss=mysqli_fetch_array($swiftbank_rettss);
						if($swiftbank_numss>0)
						{
						foreach($swiftbank_rettss as $swiftbank_rettss)
						{	?>
					<tr class="border-0">
					<td><a href="../user/<?php echo $swiftbank_rettss['file'];?>" download><i class="fas fa-download"></i> <?php echo $swiftbank_rettss['docs_name'];?></a></td>
					<td class='text-center'><a href="../user/<?php echo $swiftbank_rettss['file'];?>" target="_blank" class="btn btn-info btn-sm" data-toggle='tooltip' data-placement='top' title='Preview'><i class='fas fa-eye'></i></a></td>
					</tr>
					<?php $cnt=($cnt ?? 0)+1; }}else{$swift_respnse = 'No document has been submitted';} ?>
					<p class='text-center'><?php echo $swift_respnse; ?></p>
				</table>
				</div>
              </div>
            </div>
          </div>
		  <!---- end docs ---->
		  
        <!---Container Fluid-->
        </div>
	<script  src="js/script.js"></script>
     <?php include('footer.php'); ?>