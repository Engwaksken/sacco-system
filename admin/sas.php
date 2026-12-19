<?php
// Old copy of the savings profile reached from t.php with a token; it now opens
// the maintained page (sah.php) for the same customer. Original kept in git history.
include ('header.php');
$swift_tkn = swift_esc($_GET['token'] ?? '');
$swift_u = $swift_tkn !== '' ? mysqli_query($swiftbank_con, "SELECT id FROM users WHERE tkn='$swift_tkn' LIMIT 1") : false;
$swift_row = $swift_u ? mysqli_fetch_assoc($swift_u) : null;
if (!$swift_row) swift_not_found('This customer');
swift_redirect('sah?sah=' . (int)$swift_row['id']);
exit;
