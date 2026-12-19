<?php 
ob_start();
session_start();
include('dbconnect.php');
include_once('swift_helpers.php');
include("checklogin.php");
check_login();

// -----------------------------
// System Settings
// -----------------------------
$swiftbank_sysset = mysqli_query($swiftbank_con, "SELECT * FROM settings LIMIT 1");

if ($swiftbank_sysset && mysqli_num_rows($swiftbank_sysset) > 0) {
    $swiftbank_sysrow = mysqli_fetch_assoc($swiftbank_sysset);

    $swiftbank_sysid       = $swiftbank_sysrow['id'];
    $swiftbank_gform       = htmlspecialchars($swiftbank_sysrow['gform'], ENT_QUOTES, 'UTF-8');
    $swiftbank_title       = htmlspecialchars($swiftbank_sysrow['title'], ENT_QUOTES, 'UTF-8');
    $swiftbank_sysfooter   = htmlspecialchars($swiftbank_sysrow['footer'], ENT_QUOTES, 'UTF-8');
    $swiftbank_syscurrency = htmlspecialchars($swiftbank_sysrow['currency'], ENT_QUOTES, 'UTF-8');
    $swiftbank_susername   = htmlspecialchars($swiftbank_sysrow['susername'], ENT_QUOTES, 'UTF-8');
    $swiftbank_sapi        = htmlspecialchars($swiftbank_sysrow['sapi'], ENT_QUOTES, 'UTF-8');
    $swiftbank_syslogo     = htmlspecialchars($swiftbank_sysrow['file'], ENT_QUOTES, 'UTF-8');
    $swiftbank_syssusername= htmlspecialchars($swiftbank_sysrow['susername'], ENT_QUOTES, 'UTF-8');
    $swiftbank_syssapi     = htmlspecialchars($swiftbank_sysrow['sapi'], ENT_QUOTES, 'UTF-8');
}

// -----------------------------
// Payment Gateway (PayStack)
// -----------------------------
$swiftbank_sysgates = mysqli_query($swiftbank_con, "SELECT * FROM gatesways WHERE gway='Card (PayStack)' LIMIT 1");

if ($swiftbank_sysgates && mysqli_num_rows($swiftbank_sysgates) > 0) {
    $swiftbank_gatesrow = mysqli_fetch_assoc($swiftbank_sysgates);

    $swiftbank_gatesid     = $swiftbank_gatesrow['id'];
    $swiftbank_gatesname   = $swiftbank_gatesrow['gway'];
    $swiftbank_gatesstatus = $swiftbank_gatesrow['status'];
    $swiftbank_gateskey    = $swiftbank_gatesrow['pub_key'];
    $swiftbank_gatesemail  = $swiftbank_gatesrow['reg_email'];
}

// -----------------------------
// Unread Messages
// -----------------------------
$resultmsgs = mysqli_query($swiftbank_con, "SELECT COUNT(*) AS recipient FROM `messages` WHERE recipient='1' AND status<'1'");
$swiftbank_mymsg = 0;
if ($resultmsgs && mysqli_num_rows($resultmsgs) > 0) {
    $row = mysqli_fetch_assoc($resultmsgs);
    $swiftbank_mymsg = intval($row['recipient']);
}

// -----------------------------
// Notifications
// -----------------------------
$resultnotes = mysqli_query($swiftbank_con, "SELECT COUNT(*) AS swift_note FROM `otification` WHERE status='1' AND type!='PtoP' AND type!='Fxd'");
$swiftbank_mynotifications = 0;
if ($resultnotes && mysqli_num_rows($resultnotes) > 0) {
    $row = mysqli_fetch_assoc($resultnotes);
    $swiftbank_mynotifications = intval($row['swift_note']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="../uploads/<?php echo $swiftbank_syslogo; ?>" rel="icon">
  <title>Rokhrate - Dashboard</title>
  <script>var SWIFT_CURRENCY = <?php echo json_encode(html_entity_decode(isset($swiftbank_syscurrency) ? $swiftbank_syscurrency : '', ENT_QUOTES, 'UTF-8')); ?>;</script>
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <!----- custom styles ------>
  <link href="css/custom_styles.css" rel="stylesheet">
     <script  src="js/function.js"></script>
<script  src="js/function1.js"></script>
<script  src="js/export.js"></script>
  
      <style>
      #loader {
        transition: all 0.3s ease-in-out;
        opacity: 1;
        visibility: visible;
        position: fixed;
        height: 100vh;
        width: 100%;
        background: green;
        z-index: 90000;
      }

      #loader.fadeOut {
        opacity: 0;
        visibility: hidden;
      }

      .spinner {
        width: 80px;
        height: 80px;
        position: absolute;
        top: calc(50% - 20px);
        left: calc(50% - 20px);
        background-color: #fff;
        border-radius: 100%;
        -webkit-animation: sk-scaleout 1.0s infinite ease-in-out;
        animation: sk-scaleout 1.0s infinite ease-in-out;
      }

      @-webkit-keyframes sk-scaleout {
        0% { -webkit-transform: scale(0) }
        100% {
          -webkit-transform: scale(1.0);
          opacity: 0;
        }
      }

      @keyframes sk-scaleout {
        0% {
          -webkit-transform: scale(0);
          transform: scale(0);
        } 100% {
          -webkit-transform: scale(1.0);
          transform: scale(1.0);
          opacity: 0;
        }
      }
    </style>
</head>

<body id="page-top">
<script src='js/submit_reset_loader.js' type='text/javascript'></script>
<!-- @Page Loader -->
    <!-- =================================================== -->
    <div id='loader'>
      <div class="spinner"></div>
    </div>

    <script>
      window.addEventListener('load', function load() {
        const loader = document.getElementById('loader');
        setTimeout(function() {
          loader.classList.add('fadeOut');
        }, 300);
      });
    </script>
	
  <div id="wrapper">
  <!---- sidebar ---->
<?php
include ('sidebar.php');
?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
	  <!---- header ----->
<?php
include ('topbar.php');
?>
