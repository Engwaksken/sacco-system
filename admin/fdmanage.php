<?php
include ('header.php');
date_default_timezone_set('Africa/Nairobi');

// Customers with fixed deposits or a fixed savings package.
$fd_auth = $_SESSION['swiftbank_staffid'];
$o1 = swift_esc($_SESSION['swiftbank_fname'] . " ' '" . $_SESSION['swiftbank_lname']);
$o2 = swift_esc(trim($_SESSION['swiftbank_fname'] . ' ' . $_SESSION['swiftbank_lname']));
$fd_officer = ($fd_auth == '1') ? '' : " AND u.accofficer IN('$o1','$o2')";

$fd_customers = mysqli_query($swiftbank_con, "SELECT u.* FROM users u
    WHERE u.spd!='susp1' $fd_officer AND (
        EXISTS (SELECT 1 FROM fixedd f WHERE f.userid=u.id)
        OR EXISTS (SELECT 1 FROM sacco s WHERE s.user_no=u.id AND LOWER(s.pkg) LIKE '%fixed%'))
    ORDER BY u.id DESC");
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$money = function ($v) use ($swiftbank_syscurrency) { return $swiftbank_syscurrency . number_format((float)$v, 2); };
?>
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Savings <small class="text-muted">(Fixed)</small></h1>
            <div>
              <a class="btn bg-gradient-danger text-white btn-sm" href="fdpt"><i class="fas fa-plus-circle"></i> New Fixed Deposit</a>
              <a class="btn bg-gradient-secondary text-white btn-sm" href="fdptstatus"><i class="fas fa-circle-notch"></i> Track Progress</a>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>Photo</th><th>Customer</th><th>Acc. No.</th><th>Active FDs</th>
                        <th>Principal</th><th>Interest Earned</th>
                        <th class="bg-gradient-success text-white">Available</th><th class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php while ($fd_customers && $u = mysqli_fetch_assoc($fd_customers)):
                        $uid = (int)$u['id'];
                        $n = 0; $principal = 0; $accrued = 0; $available = 0;
                        $r = mysqli_query($swiftbank_con, "SELECT * FROM fixedd WHERE userid='$uid' AND status='Completed'");
                        while ($r && $row = mysqli_fetch_assoc($r)) {
                            $c = swift_fd_calc($row);
                            $n++; $principal += $c['principal']; $accrued += $c['accrued']; $available += $c['available'];
                        }
                        // fixed savings packages
                        $p = mysqli_query($swiftbank_con, "SELECT pkg FROM sacco WHERE user_no='$uid' AND LOWER(pkg) LIKE '%fixed%'");
                        while ($p && $pk = mysqli_fetch_assoc($p)) {
                            $available += swift_pkg_balance($u['accno'], $uid, $pk['pkg']);
                        }
                        $pic = ($u['file'] && $u['file'] !== '0') ? $u['file'] : 'user.jpg';
                    ?>
                      <tr>
                        <td><img id="table-img" src="../uploads/<?php echo $h($pic); ?>"></td>
                        <td><?php echo $h($u['fname'] . ' ' . $u['lname']); ?></td>
                        <td><?php echo $h($u['accno']); ?></td>
                        <td><?php echo $n; ?></td>
                        <td><?php echo $money($principal); ?></td>
                        <td><?php echo $money($accrued); ?></td>
                        <td class="bg-success text-white"><?php echo $money($available); ?></td>
                        <td class="text-center"><a class="btn bg-gradient-success text-white" href="fdaccount?id=<?php echo $uid; ?>"><i class="fas fa-eye"></i></a></td>
                      </tr>
                    <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
<?php include('footer.php'); ?>
