<?php
// Copy this file to dbconnect.php and fill in your own values.
// dbconnect.php is not committed to git.
define('DB_SERVER','localhost');
define('DB_USER','your_db_user');
define('DB_PASS' ,'your_db_password');
// Africa's Talking SMS gateway
define('AT_USERNAME', 'sandbox');
define('AT_APIKEY', 'your_africastalking_api_key');
define('DB_NAME', 'your_db_name');
// Paystack secret key (Paystack dashboard > Settings > API Keys). Needed to confirm card payments.
if (!defined('PAYSTACK_SECRET_KEY')) define('PAYSTACK_SECRET_KEY', 'sk_live_your_secret_key');
$swiftbank_con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);

// Check connection
if (mysqli_connect_errno())
{
echo "Failed to connect to MySQL: " . mysqli_connect_error();
 }

?>
