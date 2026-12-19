<?php
/**
 * JSON feed polled by footer.php: reports new customer accounts, deposits and
 * withdrawals since the ids the browser last saw, plus today's totals.
 */
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (empty($_SESSION['swiftbank_login'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'auth'));
    exit;
}

include('dbconnect.php');
include_once('swift_helpers.php');
date_default_timezone_set('Africa/Nairobi');

$lastUser = isset($_GET['u']) ? (int)$_GET['u'] : 0;
$lastTxn  = isset($_GET['t']) ? (int)$_GET['t'] : 0;
$lastFd   = isset($_GET['f']) ? (int)$_GET['f'] : 0;

function swift_scalar($sql)
{
    global $swiftbank_con;
    $r = mysqli_query($swiftbank_con, $sql);
    if (!$r) { return 0; }
    $row = mysqli_fetch_row($r);
    return $row && $row[0] !== null ? $row[0] : 0;
}

$today = date('Y-m-d');
$out = array(
    'u' => (int)swift_scalar("SELECT MAX(id) FROM users"),
    't' => (int)swift_scalar("SELECT MAX(id) FROM transactions"),
    'f' => (int)swift_scalar("SELECT MAX(id) FROM fixedd"),
    'events' => array(),
    'today' => array(
        'customers'   => (int)swift_scalar("SELECT COUNT(*) FROM users WHERE posting_date='$today'"),
        'deposits'    => (float)swift_scalar("SELECT SUM(depositeAmount) FROM transactions WHERE posting_date='$today' AND statuse='Completed' AND depositeAmount>0 AND savingspkgtype<>'" . SWIFT_FD_PKG . "'"),
        'depositsN'   => (int)swift_scalar("SELECT COUNT(*) FROM transactions WHERE posting_date='$today' AND statuse='Completed' AND depositeAmount>0 AND savingspkgtype<>'" . SWIFT_FD_PKG . "'"),
        'withdrawals' => (float)swift_scalar("SELECT SUM(withdrawalAmount) FROM transactions WHERE posting_date='$today' AND statuse IN('Completed','Withdrawn') AND withdrawalAmount>0"),
        'fixed'       => (float)swift_scalar("SELECT SUM(depositeAmount) FROM fixedd WHERE posting_date='$today'"),
        'pendingDep'  => (int)swift_scalar("SELECT COUNT(*) FROM transactions WHERE pending='Pending' AND depositRequest>0"),
        'pendingWit'  => (int)swift_scalar("SELECT COUNT(*) FROM transactions WHERE type='Withdrawal' AND pending='Pending' AND statuse!='Withdrawn'"),
    ),
);

// Only report events when the browser already has a baseline.
if ($lastUser > 0) {
    $r = mysqli_query($swiftbank_con, "SELECT id, fname, lname, accno FROM users WHERE id>$lastUser ORDER BY id LIMIT 5");
    while ($r && $row = mysqli_fetch_assoc($r)) {
        $out['events'][] = array('kind' => 'account',
            'text' => 'New customer account: ' . $row['fname'] . ' ' . $row['lname'] . ' (' . $row['accno'] . ')');
    }
}
if ($lastTxn > 0) {
    $r = mysqli_query($swiftbank_con, "SELECT id, user, type, depositRequest, withdrawalRequest, statuse FROM transactions WHERE id>$lastTxn ORDER BY id LIMIT 5");
    while ($r && $row = mysqli_fetch_assoc($r)) {
        if ((float)$row['depositRequest'] > 0) {
            $kind = 'deposit';
            $amt  = $row['depositRequest'];
            $what = $row['statuse'] === 'Completed' ? 'New deposit' : 'New deposit request';
        } elseif ((float)$row['withdrawalRequest'] > 0) {
            $kind = 'withdrawal';
            $amt  = $row['withdrawalRequest'];
            $what = in_array($row['statuse'], array('Completed', 'Withdrawn')) ? 'New withdrawal' : 'New withdrawal request';
        } else {
            continue;
        }
        $out['events'][] = array('kind' => $kind,
            'text' => $what . ': ' . trim($row['user']) . ' - ' . number_format((float)$amt, 2));
    }
}
if ($lastFd > 0) {
    $r = mysqli_query($swiftbank_con, "SELECT id, user, depositeAmount FROM fixedd WHERE id>$lastFd ORDER BY id LIMIT 5");
    while ($r && $row = mysqli_fetch_assoc($r)) {
        $out['events'][] = array('kind' => 'deposit',
            'text' => 'New fixed deposit: ' . $row['user'] . ' - ' . number_format((float)$row['depositeAmount'], 2));
    }
}

echo json_encode($out);
