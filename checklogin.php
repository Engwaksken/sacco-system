<?php
function check_login()
{
if(strlen($_SESSION['login'])==0)
	{	
		echo '<script>window.location="./";</script>';
		exit;
	}
}
?>