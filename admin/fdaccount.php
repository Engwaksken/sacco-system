<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');
$swiftbank_transcode = mt_rand();

$fd_uid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$fd_user = mysqli_fetch_assoc(mysqli_query($swiftbank_con, "SELECT * FROM users WHERE id='$fd_uid'"));
if (!$fd_user) {
    swift_flash('Customer not found', 'danger');
    swift_redirect('fdmanage');
}
$fd_name  = trim($fd_user['fname'] . ' ' . $fd_user['lname']);
$fd_accno = $fd_user['accno'];
$fd_pic   = ($fd_user['file'] && $fd_user['file'] !== '0') ? $fd_user['file'] : 'user.jpg';
$fd_self  = 'fdaccount?id=' . $fd_uid;
$staff    = swift_esc(trim($_SESSION['swiftbank_fname'] . ' ' . $_SESSION['swiftbank_lname']));
$tbranch  = swift_esc($_SESSION['swiftbank_branch'] ?? '');
$e_name   = swift_esc($fd_name);
$e_accno  = swift_esc($fd_accno);
$e_pic    = swift_esc($fd_pic);
$today    = date('Y-m-d');

// ---------------------------------------------------------------
// Withdraw directly from a fixed deposit
// ---------------------------------------------------------------
if (isset($_POST['fd_withdraw'])) {
    $fid = (int)$_POST['fd_id'];
    $row = mysqli_fetch_assoc(mysqli_query($swiftbank_con, "SELECT * FROM fixedd WHERE id='$fid' AND userid='$fd_uid' AND status='Completed'"));
    if (!$row) {
        swift_flash('That fixed deposit is not active', 'danger');
        swift_redirect($fd_self);
    }
    $c       = swift_fd_calc($row);
    $amount  = round((float)$_POST['fd_amount'], 2);
    $charges = round(max(0, (float)($_POST['fd_charges'] ?? 0)), 2);
    if ($amount <= 0 || $amount + $charges > $c['available'] + 0.001) {
        swift_flash('Withdrawal refused: available on this deposit is ' . $swiftbank_syscurrency . number_format((float)$c['available'], 2) . ' (amount + charges)', 'danger');
        swift_redirect($fd_self);
    }
    $comment = swift_esc(strip_tags($_POST['fd_comment'] ?? ''));
    if (!$c['matured']) {
        $comment = swift_esc('Premature withdrawal (' . $c['days'] . '/' . $c['period'] . ' days). ') . $comment;
    }
    if ($charges > 0) {
        $comment .= swift_esc(' Charges: ' . number_format((float)$charges, 2));
    }
    $code = "FDW-$swiftbank_transcode";
    $ok = mysqli_query($swiftbank_con, "INSERT INTO transactions(user,email,comment,withdrawalAmount,withdrawalRequest,type,method,statuse,posting_date,file,user_id,transby,transcode,tbranch,savingspkgtype,cum_int,interest)
        VALUES('$e_name','$e_accno','$comment','$amount','$amount','FD Withdrawal','Cash','Completed','$today','$e_pic','$fd_uid','$staff','$code','$tbranch','" . SWIFT_FD_PKG . "','0','0')");
    if ($ok) {
        $newWithdrawn = $c['withdrawn'] + $amount + $charges;
        $left         = $c['principal'] + $c['accrued'] - $newWithdrawn;
        $status       = ($left <= 0.009) ? 'Withdrawn' : 'Completed';
        mysqli_query($swiftbank_con, "UPDATE fixedd SET withdrawalAmount='$newWithdrawn', withdrawalRequest='$amount', status='$status' WHERE id='$fid'");
        mysqli_query($swiftbank_con, "INSERT INTO otification(swift_note,status,user,accno,type,posting_date) VALUES('FD Withdrawal','2','$e_name','$e_accno','Fxd','$today')");
        swift_flash('Paid out ' . $swiftbank_syscurrency . number_format((float)$amount, 2) . ' from fixed deposit' . ($status === 'Withdrawn' ? ' - deposit fully withdrawn' : ''));
    } else {
        swift_flash('Withdrawal failed: ' . mysqli_error($swiftbank_con), 'danger');
    }
    swift_redirect($fd_self);
}

// ---------------------------------------------------------------
// Deposit to / withdraw from a fixed savings package
// ---------------------------------------------------------------
if (isset($_POST['fdpkg_deposit']) || isset($_POST['fdpkg_withdraw'])) {
    $pkg = $_POST['fdpkg_name'] ?? '';
    $own = mysqli_fetch_row(mysqli_query($swiftbank_con, "SELECT COUNT(*) FROM sacco WHERE user_no='$fd_uid' AND pkg='" . swift_esc($pkg) . "'"));
    if (!swift_is_fixed_pkg($pkg) || !$own[0]) {
        swift_flash('Unknown fixed savings package', 'danger');
        swift_redirect($fd_self);
    }
    $epkg    = swift_esc($pkg);
    $amount  = round((float)$_POST['fdpkg_amount'], 2);
    $comment = swift_esc(strip_tags($_POST['fdpkg_comment'] ?? ''));
    if ($amount <= 0) {
        swift_flash('Enter an amount greater than zero', 'danger');
        swift_redirect($fd_self);
    }
    if (isset($_POST['fdpkg_deposit'])) {
        $code = "DR-$swiftbank_transcode";
        $ok = mysqli_query($swiftbank_con, "INSERT INTO transactions(user,email,comment,depositeAmount,depositRequest,type,method,statuse,posting_date,cum_int,file,user_id,transby,transcode,tbranch,savingspkgtype)
            VALUES('$e_name','$e_accno','$comment','$amount','$amount','Deposit (Desk)','Cash','Completed','$today','0','$e_pic','$fd_uid','$staff','$code','$tbranch','$epkg')");
        $msg = 'Deposited ' . $swiftbank_syscurrency . number_format((float)$amount, 2) . ' to ' . $pkg;
    } else {
        $bal = swift_pkg_balance($fd_accno, $fd_uid, $pkg);
        if ($amount > $bal) {
            swift_flash('Withdrawal refused: ' . $pkg . ' balance is ' . $swiftbank_syscurrency . number_format((float)$bal, 2), 'danger');
            swift_redirect($fd_self);
        }
        $code = "WTR-$swiftbank_transcode";
        $ok = mysqli_query($swiftbank_con, "INSERT INTO transactions(user,email,comment,withdrawalAmount,withdrawalRequest,type,method,statuse,posting_date,cum_int,file,user_id,transby,transcode,tbranch,savingspkgtype)
            VALUES('$e_name','$e_accno','$comment','$amount','$amount','Withdrawal (Desk)','Cash','Completed','$today','0','$e_pic','$fd_uid','$staff','$code','$tbranch','$epkg')");
        $msg = 'Paid out ' . $swiftbank_syscurrency . number_format((float)$amount, 2) . ' from ' . $pkg;
    }
    swift_flash($ok ? $msg : 'Transaction failed: ' . mysqli_error($swiftbank_con), $ok ? 'success' : 'danger');
    swift_redirect($fd_self);
}

// ---------------------------------------------------------------
// Data for the page
// ---------------------------------------------------------------
$fds = array();
$tot = array('principal' => 0, 'accrued' => 0, 'available' => 0);
$r = mysqli_query($swiftbank_con, "SELECT * FROM fixedd WHERE userid='$fd_uid' ORDER BY (status='Completed') DESC, id DESC");
while ($r && $row = mysqli_fetch_assoc($r)) {
    $row['calc'] = swift_fd_calc($row);
    if ($row['status'] === 'Completed') {
        $tot['principal'] += $row['calc']['principal'];
        $tot['accrued']   += $row['calc']['accrued'];
        $tot['available'] += $row['calc']['available'];
    }
    $fds[] = $row;
}
$pkgs = array();
$r = mysqli_query($swiftbank_con, "SELECT * FROM sacco WHERE user_no='$fd_uid' AND LOWER(pkg) LIKE '%fixed%' ORDER BY id DESC");
while ($r && $row = mysqli_fetch_assoc($r)) {
    $row['balance'] = swift_pkg_balance($fd_accno, $fd_uid, $row['pkg']);
    $tot['available'] += $row['balance'];
    $pkgs[] = $row;
}
$autoOpen = isset($_GET['fd']) ? (int)$_GET['fd'] : 0;
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$money = function ($v) use ($swiftbank_syscurrency) { return $swiftbank_syscurrency . number_format((float)$v, 2); };
?>
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Fixed Savings - <?php echo $h($fd_name); ?></h1>
            <div>
              <a href="newfdpt?fdpt=<?php echo $fd_uid; ?>" class="btn bg-gradient-success text-white btn-sm"><i class="fas fa-plus-circle"></i> New Fixed Deposit</a>
              <a href="fdmanage" class="btn bg-gradient-danger text-white btn-sm"><i class="fas fa-reply"></i> Back</a>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-3">
              <div class="card mb-4">
                <img src="../uploads/<?php echo $h($fd_pic); ?>" width="100%">
                <div class="card-header bg-secondary">
                  <h6 class="m-0 font-weight-bold text-light"><?php echo $h($fd_name); ?> - <?php echo $h($fd_accno); ?></h6>
                </div>
                <div class="card-body small">
                  Phone: <?php echo $h($fd_user['contact']); ?><br>
                  <a href="cprofile?v=<?php echo $h($fd_accno); ?>">Go to profile &raquo;</a>
                </div>
              </div>
            </div>

            <div class="col-lg-9">
              <div class="row">
                <div class="col-md-4 mb-4"><div class="card bg-gradient-danger text-white"><div class="card-body">Active Principal<h4><?php echo $money($tot['principal']); ?></h4></div></div></div>
                <div class="col-md-4 mb-4"><div class="card bg-gradient-primary text-white"><div class="card-body">Interest Earned So Far<h4><?php echo $money($tot['accrued']); ?></h4></div></div></div>
                <div class="col-md-4 mb-4"><div class="card bg-gradient-success text-white"><div class="card-body">Available to Withdraw<h4><?php echo $money($tot['available']); ?></h4></div></div></div>
              </div>

              <div class="card mb-4">
                <div class="card-header bg-gradient-secondary"><h6 class="m-0 font-weight-bold text-light">FIXED DEPOSITS</h6></div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr><th>Start</th><th>Principal</th><th>Rate / Period</th><th>Progress</th><th>Interest</th><th>Withdrawn</th><th>Available</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$fds): ?>
                      <tr><td colspan="8" class="text-center text-muted">No fixed deposits yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($fds as $fd): $c = $fd['calc']; $active = $fd['status'] === 'Completed'; ?>
                      <tr>
                        <td><?php echo $h(date('jS M, Y', strtotime($fd['posting_date']))); ?></td>
                        <td><?php echo $money($c['principal']); ?></td>
                        <td><?php echo $h($c['rate']); ?>% / <?php echo $c['period']; ?> days</td>
                        <td>
                          <?php if ($active): ?>
                            <span class="text-<?php echo $c['matured'] ? 'success' : 'danger'; ?>"><?php echo min($c['days'], $c['period']); ?>/<?php echo $c['period']; ?> days<?php echo $c['matured'] ? ' - matured' : ''; ?></span>
                          <?php else: ?>
                            <span class="badge badge-secondary">Withdrawn</span>
                          <?php endif; ?>
                        </td>
                        <td><?php echo $money($c['accrued']); ?> <small class="text-muted">of <?php echo $money($c['interest']); ?></small></td>
                        <td><?php echo $money($c['withdrawn']); ?></td>
                        <td><strong><?php echo $active ? $money($c['available']) : '-'; ?></strong></td>
                        <td>
                          <?php if ($active): ?>
                          <button class="btn btn-sm bg-gradient-danger text-white" data-toggle="modal" data-target="#fdw<?php echo (int)$fd['id']; ?>"><i class="fas fa-minus"></i> Withdraw</button>
                          <a class="btn btn-sm bg-gradient-secondary text-white" href="editfdpt?edfdpt=<?php echo (int)$fd['id']; ?>">Edit</a>
                          <div class="modal fade" id="fdw<?php echo (int)$fd['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document"><div class="modal-content">
                              <div class="modal-header bg-gradient-danger text-white">
                                <h5 class="modal-title">WITHDRAW FROM FIXED DEPOSIT</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <?php if (!$c['matured']): ?>
                                  <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Premature withdrawal: only the interest earned so far (<?php echo $money($c['accrued']); ?>) is paid.</p>
                                <?php else: ?>
                                  <p class="text-success">Matured - full interest earned.</p>
                                <?php endif; ?>
                                <p>Available: <strong><?php echo $money($c['available']); ?></strong></p>
                                <form method="post" action="">
                                  <input type="hidden" name="fd_id" value="<?php echo (int)$fd['id']; ?>">
                                  <label>Amount to pay out</label>
                                  <input type="number" step="0.01" min="0.01" max="<?php echo number_format((float)$c['available'], 2, '.', ''); ?>" value="<?php echo number_format((float)$c['available'], 2, '.', ''); ?>" class="form-control" name="fd_amount" required>
                                  <br>
                                  <label>Charges / deductions (optional)</label>
                                  <input type="number" step="0.01" min="0" class="form-control" name="fd_charges" value="0">
                                  <br>
                                  <input type="text" class="form-control" name="fd_comment" placeholder="Comment (optional)">
                                  <br>
                                  <button class="btn btn-danger btn-block" name="fd_withdraw" type="submit"><i class="fas fa-check-circle"></i> Confirm Withdrawal</button>
                                </form>
                              </div>
                            </div></div>
                          </div>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>

              <?php if ($pkgs): ?>
              <div class="card mb-4">
                <div class="card-header bg-gradient-secondary"><h6 class="m-0 font-weight-bold text-light">FIXED SAVINGS PACKAGES</h6></div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light"><tr><th>Package</th><th>Opened</th><th>Balance</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($pkgs as $i => $pk): ?>
                      <tr>
                        <td><?php echo $h($pk['pkg']); ?></td>
                        <td><?php echo $h($pk['posting_date']); ?></td>
                        <td><strong><?php echo $money($pk['balance']); ?></strong></td>
                        <td>
                          <button class="btn btn-sm bg-gradient-success text-white" data-toggle="modal" data-target="#pkd<?php echo $i; ?>"><i class="fas fa-plus"></i> Deposit</button>
                          <button class="btn btn-sm bg-gradient-danger text-white" data-toggle="modal" data-target="#pkw<?php echo $i; ?>"><i class="fas fa-minus"></i> Withdraw</button>
                          <?php foreach (array('d' => 'deposit', 'w' => 'withdraw') as $k => $act): ?>
                          <div class="modal fade" id="pk<?php echo $k . $i; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document"><div class="modal-content">
                              <div class="modal-header bg-gradient-<?php echo $k === 'd' ? 'success' : 'danger'; ?> text-white">
                                <h5 class="modal-title"><?php echo strtoupper($act); ?> - <?php echo $h($pk['pkg']); ?></h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <form method="post" action="">
                                  <input type="hidden" name="fdpkg_name" value="<?php echo $h($pk['pkg']); ?>">
                                  <input type="number" step="0.01" min="0.01" <?php echo $k === 'w' ? 'max="' . number_format(max(0, $pk['balance']), 2, '.', '') . '"' : ''; ?> class="form-control" name="fdpkg_amount" placeholder="Amount" required>
                                  <br>
                                  <input type="text" class="form-control" name="fdpkg_comment" placeholder="Comment (optional)">
                                  <br>
                                  <button class="btn btn-<?php echo $k === 'd' ? 'success' : 'danger'; ?> btn-block" name="fdpkg_<?php echo $act; ?>" type="submit"><i class="fas fa-check-circle"></i> Confirm</button>
                                </form>
                              </div>
                            </div></div>
                          </div>
                          <?php endforeach; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <?php endif; ?>

              <div class="card mb-4">
                <div class="card-header bg-gradient-secondary"><h6 class="m-0 font-weight-bold text-light">FIXED SAVINGS HISTORY</h6></div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light"><tr><th>Date</th><th>Transaction</th><th>Amount</th><th>Ref.</th><th>By</th></tr></thead>
                    <tbody>
                    <?php
                    $r = mysqli_query($swiftbank_con, "SELECT * FROM transactions WHERE email='$e_accno' AND (savingspkgtype='" . SWIFT_FD_PKG . "' OR LOWER(savingspkgtype) LIKE '%fixed%' OR type='FD Liquidation') ORDER BY id DESC LIMIT 100");
                    $any = false;
                    while ($r && $t = mysqli_fetch_assoc($r)): $any = true;
                        $dep = (float)$t['depositeAmount']; $wit = (float)$t['withdrawalAmount']; ?>
                      <tr>
                        <td><?php echo $h(date('jS M, Y', strtotime($t['posting_date']))); ?></td>
                        <td><?php echo $h($t['type']); ?> <small class="text-muted"><?php echo $h($t['savingspkgtype']); ?></small></td>
                        <td class="<?php echo $wit > 0 ? 'text-danger' : 'text-success'; ?>"><?php echo $wit > 0 ? '-' . $money($wit) : $money($dep); ?></td>
                        <td><?php echo $h($t['transcode']); ?></td>
                        <td><?php echo $h($t['transby']); ?></td>
                      </tr>
                    <?php endwhile; if (!$any): ?>
                      <tr><td colspan="5" class="text-center text-muted">No fixed savings transactions yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
<?php if ($autoOpen): ?>
<script>window.addEventListener('load', function () { $('#fdw<?php echo $autoOpen; ?>').modal('show'); });</script>
<?php endif; ?>
<?php include('footer.php'); ?>
