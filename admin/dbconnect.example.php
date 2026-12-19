<?php
// Copy this file to dbconnect.php and fill in your own values.
// dbconnect.php is not committed to git.
define('DB_SERVER','localhost');
define('DB_USER','your_db_user');
define('DB_PASS' ,'your_db_password');
define('DB_NAME', 'your_db_name');
$swiftbank_con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);

// Check connection
if (mysqli_connect_errno())
{
echo "Failed to connect to MySQL: " . mysqli_connect_error();
 }

?>
