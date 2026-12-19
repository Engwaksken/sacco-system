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

// Same result as the removed swift_clean($value):
// encode ' and " as &#39; / &#34;, then strip tags exactly as that filter did
// (php_strip_tags_ex with tag spaces allowed: "a < b" loses everything from "<").
function swift_clean($value)
{
    if (is_array($value) || is_object($value)) return false;
    $s = str_replace(array("'", '"'), array('&#39;', '&#34;'), (string)$value);
    $n = strlen($s); $out = ''; $state = 0; $depth = 0; $br = 0; $lc = '';
    // quotes are already encoded, so the tag-quote tracking of the original never applies
    for ($i = 0; $i < $n; $i++) {
        $c = $s[$i];
        if ($state === 0) {                                  // outside tags
            if ($c === "\0") continue;
            if ($c === '<') { $lc = '<'; $state = 1; continue; }
            if ($c === '>') { if ($depth) { $depth--; continue; } $out .= $c; continue; }
            $out .= $c;
        } elseif ($state === 1) {                            // inside an HTML tag
            if ($c === '<') { $depth++; continue; }
            if ($c === '>') { if ($depth) { $depth--; continue; } $lc = '>'; $state = 0; continue; }
            if ($c === '!' && $i >= 1 && $s[$i - 1] === '<') { $state = 3; $lc = '!'; continue; }
            if ($c === '?' && $i >= 1 && $s[$i - 1] === '<') { $br = 0; $state = 2; continue; }
        } elseif ($state === 2) {                            // inside a processing instruction (<? ... ? >)
            if ($c === '(') { $lc = '('; $br++; continue; }
            if ($c === ')') { $lc = ')'; $br--; continue; }
            if ($c === '>') {
                if ($depth) { $depth--; continue; }
                if (!$br && $i >= 1 && $s[$i - 1] === '?') { $state = 0; }
                continue;
            }
            if (($c === 'l' || $c === 'L') && $i > 4 && ($s[$i-1] === 'm' || $s[$i-1] === 'M') && ($s[$i-2] === 'x' || $s[$i-2] === 'X') && $s[$i-3] === '?' && $s[$i-4] === '<') { $state = 1; continue; }
        } elseif ($state === 3) {                            // inside <! ... >
            if ($c === '>') { if ($depth) { $depth--; continue; } $state = 0; continue; }
            if ($c === '-' && $i >= 2 && $s[$i-1] === '-' && $s[$i-2] === '!') { $state = 4; continue; }
            if (($c === 'e' || $c === 'E') && $i > 6 && stripos(substr($s, $i - 6, 6), 'doctyp') === 0) { $state = 1; continue; }
        } else {                                             // inside <!-- ... -->
            if ($c === '>' && $i >= 2 && $s[$i-1] === '-' && $s[$i-2] === '-') { $state = 0; }
        }
    }
    return $out;
}

// ---------------------------------------------------------------------------
// Paystack card payments. A payment is credited only after the server asks
// Paystack whether it really succeeded, for the right amount and currency.
// The secret key goes in dbconnect.php: define('PAYSTACK_SECRET_KEY', 'sk_live_...');
// ---------------------------------------------------------------------------
define('SWIFT_PAYSTACK_CURRENCY', 'UGX');

// Reference sent to Paystack: our record code plus a random part (Paystack wants unique references).
function swift_paystack_ref($code)
{
    return $code . '-' . bin2hex(random_bytes(4));
}

// Our record code back from a Paystack reference ("CDP123-ab12cd34" -> "CDP123").
function swift_paystack_code($reference)
{
    $reference = (string)$reference;
    $p = strrpos($reference, '-');
    return $p === false ? '' : substr($reference, 0, $p);
}

// Asks Paystack about a payment. Returns array('ok' => bool, 'why' => reason when not ok).
function swift_paystack_verify($reference, $expectedAmount)
{
    $key = defined('PAYSTACK_SECRET_KEY') ? trim((string)PAYSTACK_SECRET_KEY) : '';
    if ($key === '') return array('ok' => false, 'why' => 'not_configured');
    if (!function_exists('curl_init')) return array('ok' => false, 'why' => 'unreachable');
    $ch = curl_init((defined('SWIFT_PAYSTACK_API') ? SWIFT_PAYSTACK_API : 'https://api.paystack.co') . '/transaction/verify/' . rawurlencode((string)$reference)); // override only for testing
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $key, 'Accept: application/json'));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($body === false || $code === 0 || $code >= 500) return array('ok' => false, 'why' => 'unreachable');
    $j = json_decode((string)$body, true);
    $d = (is_array($j) && !empty($j['status']) && isset($j['data']) && is_array($j['data'])) ? $j['data'] : null;
    if (!$d || ($d['status'] ?? '') !== 'success' || ($d['reference'] ?? '') !== (string)$reference) return array('ok' => false, 'why' => 'not_paid');
    if (strtoupper((string)($d['currency'] ?? '')) !== SWIFT_PAYSTACK_CURRENCY) return array('ok' => false, 'why' => 'currency');
    if ((int)($d['amount'] ?? 0) < (int)round((float)$expectedAmount * 100)) return array('ok' => false, 'why' => 'amount');
    return array('ok' => true, 'why' => '');
}

// Message for a payment that could not be confirmed.
function swift_paystack_message($why)
{
    switch ($why) {
        case 'not_configured': return 'The card payment could not be confirmed automatically because Paystack is not fully set up (secret key missing). Nothing was credited yet; please contact the office.';
        case 'unreachable':    return 'Paystack could not be reached to confirm the card payment. Nothing was credited yet; please try the link again later.';
        case 'amount':         return 'Paystack reports a different amount for this card payment, so nothing was credited.';
        case 'currency':       return 'Paystack reports a different currency for this card payment, so nothing was credited.';
        default:               return 'Paystack has not confirmed this card payment, so nothing was credited.';
    }
}

// A customer's primary account balance, worked out the same way as on the customer dashboard:
// deposits - completed withdrawals - money sent - transaction fees.
function swift_account_balance($accno, $userId)
{
    global $swiftbank_con;
    $a = swift_esc($accno); $u = swift_esc($userId);
    $one = function ($sql) use ($swiftbank_con) {
        $r = mysqli_query($swiftbank_con, $sql); $x = $r ? mysqli_fetch_row($r) : null; return (float)($x[0] ?? 0);
    };
    return $one("SELECT SUM(depositeAmount) FROM transactions WHERE email='$a' AND savingspkgtype<='1'")
         - $one("SELECT SUM(withdrawalAmount) FROM transactions WHERE email='$a' AND savingspkgtype<='1' AND statuse='Completed'")
         - $one("SELECT SUM(sent) FROM transactions WHERE sender='$u'")
         - $one("SELECT SUM(swift_amt) FROM otification WHERE accno='$a' AND savingspkgtype<='1'");
}

// Stops a staff page the signed-in staff member may not open (the menu hiding a link is not enough).
function swift_require_perm($allowed)
{
    if (!$allowed) {
        swift_flash('You do not have permission to open that page.', 'warning');
        swift_redirect('dashboard');
    }
}

// Shows a "not found" message where a page's record is missing (wrong or old link), then stops.
function swift_not_found($what)
{
    echo '<div class="container-fluid" id="container-wrapper"><div class="alert alert-warning mt-4" role="alert">'
       . '<i class="fas fa-exclamation-triangle"></i> ' . htmlspecialchars($what, ENT_QUOTES, 'UTF-8')
       . ' was not found. It may have been deleted, or the link may be wrong.</div>'
       . '<a href="javascript:history.back()" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>';
    extract($GLOBALS, EXTR_SKIP); // the footer uses the page's variables (footer text, live updates)
    include 'footer.php';
    exit;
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

/**
 * Save an uploaded file safely.
 *   $kind = 'image' : jpg, jpeg, png, gif, webp
 *   $kind = 'doc'   : the image types plus pdf, doc, docx
 * The extension AND the file's real content must match, the size must be
 * under $maxMb, and the stored name is cleaned (no path tricks, no .php).
 * Returns the stored file name, null when no file was chosen, or false when
 * the file was refused ($GLOBALS['swift_upload_error'] says why).
 */
function swift_save_upload($field, $folder, $kind = 'image', $maxMb = 5)
{
    $GLOBALS['swift_upload_error'] = '';
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE || $_FILES[$field]['name'] === '') {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        $GLOBALS['swift_upload_error'] = 'The file did not upload correctly. Please try again.';
        return false;
    }
    if ($f['size'] > $maxMb * 1024 * 1024) {
        $GLOBALS['swift_upload_error'] = "The file is too large (maximum {$maxMb} MB).";
        return false;
    }

    $images = array('jpg', 'jpeg', 'png', 'gif', 'webp');
    $docs   = array('pdf', 'doc', 'docx');
    $allowed = ($kind === 'doc') ? array_merge($images, $docs) : $images;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        $GLOBALS['swift_upload_error'] = 'File type not allowed. Allowed: ' . strtoupper(implode(', ', $allowed)) . '.';
        return false;
    }

    // Check the content really is what the extension says.
    $head = (string)file_get_contents($f['tmp_name'], false, null, 0, 8);
    $ok = false;
    if (in_array($ext, $images, true)) {
        $info = @getimagesize($f['tmp_name']);
        $ok = $info && in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP), true);
    } elseif ($ext === 'pdf') {
        $ok = strncmp($head, '%PDF', 4) === 0;
    } elseif ($ext === 'docx') {
        $ok = strncmp($head, "PK\x03\x04", 4) === 0;
    } elseif ($ext === 'doc') {
        $ok = strncmp($head, "\xD0\xCF\x11\xE0", 4) === 0;
    }
    // Refuse anything carrying PHP code, whatever it claims to be.
    $body = (string)file_get_contents($f['tmp_name'], false, null, 0, 1024 * 1024);
    if (stripos($body, '<?php') !== false || stripos($body, '<?=') !== false) {
        $ok = false;
    }
    if (!$ok) {
        $GLOBALS['swift_upload_error'] = 'The file content does not match its type (.' . $ext . ').';
        return false;
    }

    $base = preg_replace('/[^A-Za-z0-9_-]+/', '_', pathinfo($f['name'], PATHINFO_FILENAME));
    $base = substr(trim($base, '_'), 0, 60);
    $name = rand(1000, 100000) . '-' . ($base !== '' ? $base : 'file') . '.' . $ext;
    $folder = rtrim($folder, '/') . '/';
    if (!move_uploaded_file($f['tmp_name'], $folder . $name)) {
        $GLOBALS['swift_upload_error'] = 'The file could not be saved on the server.';
        return false;
    }
    return $name;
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
 * Latest real deposit on the primary account (desk, card, approved online).
 * Transfers from other customers and old FD liquidations are skipped;
 * they still count in the totals and the balance.
 * Returns array('amt' => ..., 'posting_date' => ...) or null.
 */
function swift_latest_deposit($accno)
{
    global $swiftbank_con;
    $a = swift_esc($accno);
    $r = mysqli_query($swiftbank_con, "SELECT depositeAmount AS amt, posting_date FROM transactions
        WHERE email='$a' AND savingspkgtype<='1' AND depositeAmount>0 AND statuse='Completed' AND pending<>'Reversed'
          AND type NOT LIKE 'Transfer from%' AND type<>'FD Liquidation'
        ORDER BY posting_date DESC, id DESC LIMIT 1");
    return $r ? mysqli_fetch_assoc($r) : null;
}

/**
 * Latest money out of the primary account: completed cash withdrawals and
 * bank transfers staff marked Successful. Transfers to other customers are
 * skipped; they still count in the totals and the balance.
 * Returns array('amt' => ..., 'posting_date' => ...) or null.
 */
function swift_latest_withdrawal($accno, $userId)
{
    global $swiftbank_con;
    $a = swift_esc($accno);
    $u = (int)$userId;
    $r = mysqli_query($swiftbank_con, "SELECT posting_date, CASE WHEN sent>0 THEN sent ELSE withdrawalAmount END AS amt FROM transactions
        WHERE (user_id='$u' AND savingspkgtype<='1' AND statuse='Completed' AND withdrawalAmount>0)
           OR (email='$a' AND tid<>'' AND sent>0 AND statuse='Successful')
        ORDER BY posting_date DESC, id DESC LIMIT 1");
    return $r ? mysqli_fetch_assoc($r) : null;
}

// "Today" badge or a short date, for the New Deposit / New Withdrawal cards.
function swift_short_date($date)
{
    if ($date == date('Y-m-d')) {
        return '<span class="badge badge-light">Today</span>';
    }
    return htmlspecialchars(date('jS M, Y', strtotime($date)), ENT_QUOTES, 'UTF-8');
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
