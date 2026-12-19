<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
$json_url = "http://api.ebulksms.com:8080/sendsms.json";
$xml_url = "http://api.ebulksms.com:8080/sendsms.xml";
$http_get_url = "http://api.ebulksms.com:8080/sendsms";
$username = $swiftbank_syssusername;
$apikey = $swiftbank_syssapi;
$swiftbank_username = $swiftbank_susername;
$swiftbank_apikey = $swiftbank_sapi;

if (isset($_POST['swiftbank_sendsms'])) {
    $username = $swiftbank_username;
    $apikey = $swiftbank_apikey;
    $sendername = substr($_POST['swiftbank_sender'], 0, 11);
    $recipients = $_POST['swiftbank_recipients'];
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    $flash = 0;
    if (get_magic_quotes_gpc()) {
        $message = stripslashes($_POST['message']);
    }
    $message = substr($_POST['message'], 0, 160);
#Use the next line for HTTP POST with JSON
    $result = useJSON($json_url, $username, $apikey, $flash, $sendername, $message, $recipients);
#Uncomment the next line and comment the one above if you want to use HTTP POST with XML
    //$result = useXML($xml_url, $username, $apikey, $flash, $sendername, $message, $recipients);

#Uncomment the next line and comment the ones above if you want to use simple HTTP GET
    //$result = useHTTPGet($http_get_url, $username, $apikey, $flash, $sendername, $message, $recipients);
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
?>
        <!-- Container Fluid begins-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h6 class="h3 mb-0 text-gray-800"><i class='fas fa-mobile'></i> Send Bulk SMS...</h6>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-arrow-left"></i> Back</a></li>
				  </ol>
          </div>
		  <?php
                if (!empty($_POST)) {
                    if ($result == 'SUCCESS') {?>
                    <div class="alert alert-success alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					Message sent
					</div>
                    <?php
                     }
                    else {?>
					<div class="alert alert-warning alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					Message not sent - <?php echo $result;?>
					</div>
                    <?php
                    }
                }
                ?>
          <!-- Row -->
            <div class="row">
            <!-- Message -->
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <div class="row">
				  <div class="table-responsive p-3">
				  <!----- sms path ----->
				  <form action="" method="post">
					<div class="subject">
                        <div class='input-group mb-3'>
                        <input class="form-control" type="text" name="swiftbank_sender" value="<?php echo $swiftbank_title; ?>" placeholder="Sender Name">
						<select name="swiftbank_recipients" required class="form-control">
                        <option selected="selected">Recipients</option>
                         <option value="<?php 
						$swiftbank_retsms= mysqli_query($swiftbank_con,"SELECT * FROM users WHERE contact!='' AND veriphone!=''");
						$swiftbank_numsms=mysqli_fetch_array($swiftbank_retsms);
						if($swiftbank_numsms>0)
						{
						foreach($swiftbank_retsms as $swiftbank_retsms)
						{	?><?php echo $swiftbank_retsms['contact'];?>,<?php $cnt=$cnt+1; }} ?>">All Customers</option>
						
                         <option value="<?php 
						$swiftbank_bosms= mysqli_query($swiftbank_con,"SELECT * FROM borrowers WHERE status='Approved!'");
						$swiftbank_bossms=mysqli_fetch_array($swiftbank_bosms);
						if($swiftbank_bossms>0)
						{
						foreach($swiftbank_bosms as $swiftbank_bosms)
						{	?><?php echo $swiftbank_bosms['phoneno'];?>,<?php $cnt=$cnt+1; }} ?>">All Borrowers</option>
						
						<option value="<?php 
						$swiftbank_cusms= mysqli_query($swiftbank_con,"SELECT * FROM borrowers WHERE amountpaid<totalPay AND status='Approved!'");
						$swiftbank_cursms=mysqli_fetch_array($swiftbank_cusms);
						if($swiftbank_cursms>0)
						{
						foreach($swiftbank_cusms as $swiftbank_cusms)
						{	?><?php echo $swiftbank_cusms['phoneno'];?>,<?php $cnt=$cnt+1; }} ?>">Ongoing Borrowers</option>
						
						<option value="<?php 
						$swiftbank_esms= mysqli_query($swiftbank_con,"SELECT * FROM employees");
						$swiftbank_emsms=mysqli_fetch_array($swiftbank_esms);
						if($swiftbank_emsms>0)
						{
						foreach($swiftbank_esms as $swiftbank_esms)
						{	?><?php echo $swiftbank_esms['phone'];?>,<?php $cnt=$cnt+1; }} ?>">Employees</option>
                       </select>
                        </div>
                    
                    <div class="email editor">
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <label class="control-label sr-only">Message </label>
                                <textarea class="form-control" name="message" rows="6" placeholder="Your message"></textarea>
                            </div>
                        </div>
                        <div class="email action-send">
                            <div class="col-md-12 ">
                                <div class="form-group">
                                    <button class="btn btn-success btn-space float-right" name="swiftbank_sendsms" type="submit"><i class="fas fa-comment"></i> Send</button>
                                </div>
								</form>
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

        <!---Container Fluid ends-->
      </div>
<?php include('footer.php'); ?>