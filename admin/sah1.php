<?php
// Old copy of the savings profile; the maintained page is sah.php.
// Original kept in git history (and backed up before this change).
include ('header.php');
swift_redirect('sah?sah=' . (int)($_GET['sah'] ?? 0));
exit;
