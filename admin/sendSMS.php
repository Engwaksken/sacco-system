<?php
include ('header.php');
swift_require_perm($_SESSION['swiftbank_staffid'] == '1' || ($_SESSION['swiftbank_accmsg'] ?? '') == 'Yes');
date_default_timezone_set('Africa/Nairobi');
$json_url = "http://api.ebulksms.com:8080/sendsms.json";

// SMS is only offered when the gateway username and API key are set (SMS Settings).
$swift_sms_ready = trim((string)$swiftbank_susername) !== '' && trim((string)$swiftbank_sapi) !== '';

// Recipient groups: phone numbers for SMS, email addresses for email.
function swift_bulk_recipients($group, $channel)
{
    global $swiftbank_con;
    $sms = ($channel === 'sms');
    switch ($group) {
        case 'customers':
            $sql = $sms ? "SELECT contact AS v FROM users WHERE contact!='' AND veriphone!='' AND spd!='susp1'"
                        : "SELECT email AS v FROM users WHERE email!='' AND spd!='susp1'";
            break;
        case 'borrowers':
            $sql = $sms ? "SELECT phoneno AS v FROM borrowers WHERE status='Approved!' AND phoneno!=''"
                        : "SELECT u.email AS v FROM borrowers b JOIN users u ON u.accno=b.accno WHERE b.status='Approved!' AND u.email!=''";
            break;
        case 'ongoing':
            $sql = $sms ? "SELECT phoneno AS v FROM borrowers WHERE status='Approved!' AND (amountPaid+0)<(totalPay+0) AND phoneno!=''"
                        : "SELECT u.email AS v FROM borrowers b JOIN users u ON u.accno=b.accno WHERE b.status='Approved!' AND (b.amountPaid+0)<(b.totalPay+0) AND u.email!=''";
            break;
        case 'employees':
            $sql = $sms ? "SELECT phone AS v FROM employees WHERE phone!=''"
                        : "SELECT email AS v FROM employees WHERE email!=''";
            break;
        default:
            return array();
    }
    $out = array();
    $r = mysqli_query($swiftbank_con, $sql);
    while ($r && $row = mysqli_fetch_assoc($r)) {
        $v = trim($row['v']);
        if ($sms ? (preg_match('/^\+?\d{9,15}$/', preg_replace('/[\s-]/', '', $v)) && trim(preg_replace('/\D/', '', $v), '0') !== '') : filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $out[strtolower($sms ? preg_replace('/[\s-]/', '', $v) : $v)] = $sms ? preg_replace('/[\s-]/', '', $v) : $v;
        }
    }
    return array_values($out);
}

$swift_groups = array('customers' => 'All Customers', 'borrowers' => 'All Borrowers', 'ongoing' => 'Ongoing Borrowers', 'employees' => 'Employees');

// Sticky form values (kept when sending fails).
$f_channel = $_POST['swift_channel'] ?? ($swift_sms_ready ? 'sms' : 'email');
if (!$swift_sms_ready) { $f_channel = 'email'; }
$f_group   = $_POST['swift_group'] ?? 'customers';
$f_sender  = $_POST['swiftbank_sender'] ?? html_entity_decode($swiftbank_title, ENT_QUOTES);
$f_subject = $_POST['swift_subject'] ?? '';
$f_message = $_POST['message'] ?? '';
$swift_error = '';
$swift_offer_email = false;

if (isset($_POST['swiftbank_sendsms'])) {
    $message = trim(strip_tags($f_message));
    $list = isset($swift_groups[$f_group]) ? swift_bulk_recipients($f_group, $f_channel) : array();
    @set_time_limit(300);

    if ($message === '') {
        $swift_error = 'Please type a message.';
    } elseif (!$list) {
        $swift_error = 'No ' . ($f_channel === 'sms' ? 'phone numbers' : 'email addresses') . ' found for ' . $swift_groups[$f_group] . '.';
        if ($f_channel === 'sms') { $swift_offer_email = true; }
    } elseif ($f_channel === 'sms') {
        $sendername = substr($f_sender, 0, 11);
        $result = useJSON($json_url, $swiftbank_susername, $swiftbank_sapi, 0, $sendername, substr($message, 0, 160), implode(',', $list));
        if ($result == 'SUCCESS') {
            swift_flash('SMS sent to ' . count($list) . ' ' . $swift_groups[$f_group] . '.');
            swift_redirect();
        }
        $swift_error = 'SMS not sent' . ($result ? ' - ' . $result : ' - the SMS gateway did not respond') . '. You can send this message by email instead.';
        $swift_offer_email = true;
    } else {
        $subject = trim(strip_tags($f_subject)) !== '' ? trim(strip_tags($f_subject)) : html_entity_decode($swiftbank_title, ENT_QUOTES);
        $host = preg_replace('/^www\./i', '', preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
        $fromName = preg_replace('/[\r\n"]+/', ' ', html_entity_decode($swiftbank_title, ENT_QUOTES));
        $headers = "From: \"$fromName\" <noreply@$host>\r\n"
                 . "MIME-Version: 1.0\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";
        $subjectHdr = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $body = wordwrap($message, 70);
        $sent = 0;
        foreach ($list as $to) {          // one email per person, so addresses stay private
            if (@mail($to, $subjectHdr, $body, $headers)) { $sent++; }
        }
        if ($sent > 0) {
            swift_flash("Email sent to $sent of " . count($list) . ' ' . $swift_groups[$f_group] . '.', $sent < count($list) ? 'warning' : 'success');
            swift_redirect();
        }
        $swift_error = 'Email could not be sent. The server\'s mail function is not working - ask your host to enable PHP mail.';
    }
    if ($swift_offer_email) { $f_channel = 'email'; }
}

// Recipient counts for the dropdown.
$swift_counts = array();
foreach ($swift_groups as $k => $label) {
    $swift_counts[$k] = array(count(swift_bulk_recipients($k, 'sms')), count(swift_bulk_recipients($k, 'email')));
}
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };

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
        return isset($result->response->status) ? $result->response->status : false;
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
            <h6 class="h3 mb-0 text-gray-800"><i class='fas fa-bullhorn'></i> Send Bulk SMS / Email</h6>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-arrow-left"></i> Back</a></li>
            </ol>
          </div>

          <?php if ($swift_error): ?>
          <div class="alert alert-warning alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $h($swift_error); ?>
            <?php if ($swift_offer_email): ?><br><strong>Email is now selected below - check the message and press Send.</strong><?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if (!$swift_sms_ready): ?>
          <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle"></i> SMS is not set up, so messages will be sent by email.
            <?php if ($_SESSION['swiftbank_staffid'] == '1'): ?><a href="sms_settings">Set up SMS</a><?php endif; ?>
          </div>
          <?php endif; ?>

          <div class="row">
            <div class="col-lg-12">
              <div class="card sm mb-4">
                <div class="card-body">
                  <form action="" method="post" id="bulkForm">
                    <div class="form-group">
                      <label class="d-block font-weight-bold">Send by</label>
                      <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chSms" name="swift_channel" value="sms" class="custom-control-input" <?php echo $f_channel === 'sms' ? 'checked' : ''; ?> <?php echo $swift_sms_ready ? '' : 'disabled'; ?>>
                        <label class="custom-control-label" for="chSms"><i class="fas fa-mobile-alt"></i> SMS<?php echo $swift_sms_ready ? '' : ' (not set up)'; ?></label>
                      </div>
                      <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chEmail" name="swift_channel" value="email" class="custom-control-input" <?php echo $f_channel === 'email' ? 'checked' : ''; ?>>
                        <label class="custom-control-label" for="chEmail"><i class="fas fa-envelope"></i> Email</label>
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6 sms-only">
                        <label>Sender name <small class="text-muted">(max 11 characters)</small></label>
                        <input class="form-control" type="text" name="swiftbank_sender" maxlength="11" value="<?php echo $h(substr($f_sender, 0, 11)); ?>">
                      </div>
                      <div class="form-group col-md-6 email-only">
                        <label>Subject</label>
                        <input class="form-control" type="text" name="swift_subject" value="<?php echo $h($f_subject); ?>" placeholder="<?php echo $h(html_entity_decode($swiftbank_title, ENT_QUOTES)); ?>">
                      </div>
                      <div class="form-group col-md-6">
                        <label>Recipients</label>
                        <select name="swift_group" class="form-control" required>
                          <?php foreach ($swift_groups as $k => $label): ?>
                          <option value="<?php echo $k; ?>" data-sms="<?php echo $swift_counts[$k][0]; ?>" data-email="<?php echo $swift_counts[$k][1]; ?>" <?php echo $f_group === $k ? 'selected' : ''; ?>><?php echo $label; ?></option>
                          <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted" id="recipCount"></small>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Message</label>
                      <textarea class="form-control" name="message" id="bulkMsg" rows="6" placeholder="Your message" required><?php echo $h($f_message); ?></textarea>
                      <small class="form-text text-muted sms-only" id="smsCount"></small>
                    </div>

                    <button class="btn btn-success float-right" name="swiftbank_sendsms" type="submit"><i class="fas fa-paper-plane"></i> Send</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <!---Container Fluid ends-->
      </div>
<script>
(function () {
  var form = document.getElementById('bulkForm');
  function channel() { var c = form.querySelector('input[name=swift_channel]:checked'); return c ? c.value : 'email'; }
  function refresh() {
    var ch = channel();
    form.querySelectorAll('.sms-only').forEach(function (el) { el.style.display = ch === 'sms' ? '' : 'none'; });
    form.querySelectorAll('.email-only').forEach(function (el) { el.style.display = ch === 'email' ? '' : 'none'; });
    var opt = form.swift_group.options[form.swift_group.selectedIndex];
    var n = opt.getAttribute(ch === 'sms' ? 'data-sms' : 'data-email');
    document.getElementById('recipCount').textContent = n + (ch === 'sms' ? ' phone number(s)' : ' email address(es)') + ' will receive this message.';
    var len = document.getElementById('bulkMsg').value.length;
    document.getElementById('smsCount').textContent = len + '/160 characters' + (len > 160 ? ' - only the first 160 will be sent by SMS' : '');
  }
  form.addEventListener('change', refresh);
  document.getElementById('bulkMsg').addEventListener('input', refresh);
  refresh();
})();
</script>
<?php include('footer.php'); ?>
