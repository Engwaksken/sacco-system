<?php
function check_login()
{
if(strlen($_SESSION['swiftbank_login'])==0)
	{	
		echo '<script>window.location="./";</script>';
		exit;
	}
}
?>