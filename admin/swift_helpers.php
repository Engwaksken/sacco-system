<?php
/**
 * Shared helpers: flash messages, redirect-after-post, fixed-savings rules
 * and fixed deposit calculations.
 */

if (!function_exists('swift_esc')) {

// Escape a value for use inside a quoted SQL string.
function swift_esc($value)
{
    global $swiftbank_con;
    return mysqli_real_escape_string($swiftbank_con, trim((string)$value));
}

// Queue a message that is shown (as a toast) on the next page load.
function swift_flash($message, $type = 'success')
{
    $_SESSION['swift_flash'] = array('msg' => $message, 'type' => $type);
}

// Redirect after a successful POST so the page reloads with fresh data
// and a browser refresh does not submit the form a second time.
function swift_redirect($url = null)
{
    if ($url === null || $url === '') {
        $url = $_SERVER['REQUEST_URI'];
    }
    if (!headers_sent()) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Location: ' . $url);
    } else {
        echo '<script>window.location.replace(' . json_encode($url) . ');</script>';
    }
    exit;
}

// Savings packages whose name contains "fixed" belong to the Fixed Deposit
// module and are kept out of Manage Savings.
function swift_is_fixed_pkg($name)
{
    return stripos((string)$name, 'fixed') !== false;
}

// SQL condition: the package column is NOT a fixed package.
function swift_not_fixed_sql($column)
{
    return "LOWER($column) NOT LIKE '%fixed%'";
}

// Tag stored in transactions.savingspkgtype for fixed deposit movements.
// It compares greater than '1', so it never counts in the primary balance.
define('SWIFT_FD_PKG', 'Fixed Deposit');

// Balance of one savings package (same rules as the savings pages).
function swift_pkg_balance($accno, $uid, $pkg)
{
    global $swiftbank_con;
    $a = swift_esc($accno); $p = swift_esc($pkg); $u = (int)$uid;
    $r1 = mysqli_fetch_row(mysqli_query($swiftbank_con, "SELECT SUM(depositeAmount) FROM transactions WHERE email='$a' AND savingspkgtype='$p'"));
    $r2 = mysqli_fetch_row(mysqli_query($swiftbank_con, "SELECT SUM(withdrawalAmount) FROM transactions WHERE user_id='$u' AND savingspkgtype='$p' AND statuse='Completed'"));
    $r3 = mysqli_fetch_row(mysqli_query($swiftbank_con, "SELECT SUM(sent) FROM transactions WHERE email='$a' AND savingspkgtype='$p'"));
    $r4 = mysqli_fetch_row(mysqli_query($swiftbank_con, "SELECT SUM(swift_amt) FROM otification WHERE accno='$a' AND savingspkgtype='$p'"));
    return (float)$r1[0] - (float)$r2[0] - (float)$r3[0] - (float)$r4[0];
}

/**
 * Savings interest on the primary (daily/regular) account.
 *
 * Walks the account history in date order, keeps the running balance and
 * accrues  balance x annual rate / 365  for every day the balance was held,
 * up to today. Interest already withdrawn is subtracted.
 * Returns: earned, withdrawn, available, since_last (interest accrued since
 * the last balance change) and balance.
 */
function swift_primary_interest($accno, $userId, $annualRate)
{
    global $swiftbank_con;
    $a   = swift_esc($accno);
    $uid = (int)$userId;
    $events = array();

    $q = mysqli_query($swiftbank_con, "SELECT posting_date, depositeAmount, withdrawalAmount, sent, savingspkgtype, statuse, email, user_id
        FROM transactions WHERE email='$a' OR user_id='$uid'");
    while ($q && $r = mysqli_fetch_assoc($q)) {
        $d = $r['posting_date'];
        if (!$d) { continue; }
        $primary = ($r['savingspkgtype'] <= '1');   // same rule as the balance queries
        $amt = 0.0;
        if ($r['email'] === (string)$accno && $primary) { $amt += (float)$r['depositeAmount']; }
        if ($r['email'] === (string)$accno)             { $amt -= (float)$r['sent']; }
        if ((string)$r['user_id'] === (string)$uid && $primary && $r['statuse'] === 'Completed') {
            $amt -= (float)$r['withdrawalAmount'];
        }
        if ($amt != 0) { $events[] = array($d, $amt); }
    }
    $q = mysqli_query($swiftbank_con, "SELECT posting_date, swift_amt FROM otification WHERE accno='$a' AND savingspkgtype<='1'");
    while ($q && $r = mysqli_fetch_assoc($q)) {
        if ($r['posting_date'] && (float)$r['swift_amt'] != 0) {
            $events[] = array($r['posting_date'], -(float)$r['swift_amt']);
        }
    }
    usort($events, function ($x, $y) { return strcmp($x[0], $y[0]); });

    $daily   = (float)$annualRate / 100 / 365;
    $balance = 0.0;
    $earned  = 0.0;
    $prev    = null;
    foreach ($events as $e) {
        $t = strtotime($e[0]);
        if ($prev !== null && $t > $prev && $balance > 0) {
            $earned += $balance * $daily * floor(($t - $prev) / 86400);
        }
        $balance += $e[1];
        $prev = ($prev === null || $t > $prev) ? $t : $prev;
    }
    $sinceLast = 0.0;
    $today = strtotime(date('Y-m-d'));
    if ($prev !== null && $today > $prev && $balance > 0) {
        $sinceLast = $balance * $daily * floor(($today - $prev) / 86400);
        $earned += $sinceLast;
    }

    $w = mysqli_query($swiftbank_con, "SELECT SUM(with_int) FROM transactions WHERE email='$a' AND savingspkgtype<='1' AND statuse='Withdrawn'");
    $wr = $w ? mysqli_fetch_row($w) : array(0);
    $withdrawn = (float)$wr[0];

    return array(
        'earned'     => round($earned, 2),
        'withdrawn'  => round($withdrawn, 2),
        'available'  => round(max(0, $earned - $withdrawn), 2),
        'since_last' => round($sinceLast, 2),
        'balance'    => round($balance, 2),
    );
}

/**
 * Work out where a fixed deposit stands today.
 * - interest is earned evenly over the period and stops at maturity
 * - partial withdrawals are kept in fixedd.withdrawalAmount
 */
function swift_fd_calc($row)
{
    $principal = (float)$row['depositeAmount'];
    $rate      = (float)$row['preturn'];
    $period    = max(1, (int)$row['period']);
    $interest  = $principal * $rate / 100;
    $start     = strtotime($row['posting_date']);
    $days      = $start ? (int)floor((strtotime(date('Y-m-d')) - $start) / 86400) : 0;
    $days      = max(0, $days);
    $earnDays  = min($days, $period);
    $daily     = $interest / $period;
    $accrued   = round($daily * $earnDays, 2);
    $withdrawn = (float)$row['withdrawalAmount'];
    $available = round(max(0, $principal + $accrued - $withdrawn), 2);

    return array(
        'principal' => $principal,
        'rate'      => $rate,
        'period'    => $period,
        'interest'  => round($interest, 2),
        'days'      => $days,
        'daily'     => round($daily, 2),
        'accrued'   => $accrued,
        'withdrawn' => $withdrawn,
        'available' => $available,
        'matured'   => $days >= $period,
    );
}

}
