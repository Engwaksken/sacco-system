<?php
/**
 * Fixed deposits are no longer liquidated into the savings account.
 * They are paid out directly from Fixed Deposit > Manage Savings,
 * so this page forwards to the customer's fixed savings page with the
 * withdrawal form open.
 */
include ('header.php');
$swiftbank_lid = isset($_GET['lfdpt']) ? (int)$_GET['lfdpt'] : 0;
$swiftbank_lrow = mysqli_fetch_assoc(mysqli_query($swiftbank_con, "SELECT userid FROM fixedd WHERE id='$swiftbank_lid'"));
if ($swiftbank_lrow) {
    swift_redirect('fdaccount?id=' . (int)$swiftbank_lrow['userid'] . '&fd=' . $swiftbank_lid);
}
swift_flash('Fixed deposit not found', 'danger');
swift_redirect('fdptstatus');
