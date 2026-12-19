<!-- TopBar --> 
<nav class="navbar navbar-expand navbar-light bg-gradient-success topbar mb-4 static-top">
  <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
    <i class="fa fa-bars"></i>
  </button>
  <ul class="navbar-nav ml-auto">
    <!-- Search Dropdown -->
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-search fa-fw"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
        aria-labelledby="searchDropdown">
        <form action='searchAccount.php' method='post' class="navbar-search">
          <div class="input-group">
            <input type="number" name="swiftbank_search_word" class="form-control bg-light border-1 small" placeholder="Search Account..."
              aria-label="Search" aria-describedby="basic-addon2" style="border-color: #3f51b5;">
            <div class="input-group-append">
              <button class="btn btn-primary" type="submit" name="swiftbank_sa">
                <i class="fas fa-search fa-sm"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>

    <!-- Notifications -->
    <li class="nav-item dropdown no-arrow mx-1">
      <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        <span class="badge badge-danger badge-counter"><?php echo $swiftbank_mynotifications; ?></span>
      </a>
      <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header bg-gradient-success border-0">
          Notifications
        </h6>
        <?php 
          $ret = mysqli_query($swiftbank_con, "SELECT * FROM otification WHERE status='1' AND type!='PtoP' AND type!='Fxd' ORDER BY id DESC LIMIT 6");
          if ($ret && mysqli_num_rows($ret) > 0) {
            while ($row = mysqli_fetch_assoc($ret)) {
              $author = $row['user'];
              $action = 'from';
              $swift_url = $row['id'];
              $swiftbank_urls = '';
              $swift_ico = '';

              switch($row['type']){
                  case 'Trans':
                      $swift_ico = '<div class="icon-circle bg-danger"><i class="fas fa-donate text-white"></i></div>';
                      $swiftbank_urls = "withdrawalr.php?url=$swift_url";
                      break;
                  case 'Loan':
                      $swift_ico = '<div class="icon-circle bg-warning"><i class="fas fa-university text-white"></i></div>';
                      $swiftbank_urls = "pending_loans.php?url=$swift_url";
                      break;
                  case 'Fxd':
                      $swift_ico = '<div class="icon-circle bg-success"><i class="fas fa-hammer text-white"></i></div>';
                      break;
                  case 'Bt':
                      $swift_ico = '<div class="icon-circle bg-secondary"><i class="fas fa-paper-plane text-white"></i></div>';
                      break;
                  case 'Nu':
                      $swift_ico = '<div class="icon-circle bg-info"><i class="fas fa-user-plus text-white"></i></div>';
                      $swiftbank_urls = "customers.php?url=$swift_url";
                      break;
                  case 'Lp':
                      $swift_ico = '<div class="icon-circle bg-primary"><i class="fas fa-money-bill-alt text-white"></i></div>';
                      $swiftbank_urls = "loanPayment.php?url=$swift_url";
                      break;
                  case 'PtoP':
                      $swift_ico = '<div class="icon-circle bg-gradient-dark"><i class="fas fa-users text-white"></i></div>';
                      $action = $author = '';
                      break;
                  case 'Dep':
                      $swift_ico = '<div class="icon-circle bg-gradient-primary"><i class="fas fa-money-bill-alt text-white"></i></div>';
                      $swiftbank_urls = "depositr.php?url=$swift_url";
                      break;
              }
        ?>
        <a class="dropdown-item d-flex align-items-center" href="<?php echo $swiftbank_urls; ?>">
          <div class="mr-3"><?php echo $swift_ico; ?></div>
          <div>
            <div class="small text-gray-500"><?php echo $row['posting_date']; ?></div>
            <?php echo $row['swift_note']; ?> <?php echo $action; ?> <?php echo $author; ?>
          </div>
        </a>
        <?php } } ?>
        <a class="dropdown-item text-center small text-gray-500" href="#">Show All Notifications</a>
      </div>
    </li>

    <!-- Messages -->
    <li class="nav-item dropdown no-arrow mx-1">
      <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-comments fa-fw"></i>
        <span class="badge badge-warning badge-counter"><?php echo $swiftbank_mymsg; ?></span>
      </a>
      <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="messagesDropdown">
        <h6 class="dropdown-header bg-gradient-primary border-0">
          Help & Support
        </h6>
        <?php
          $ret = mysqli_query($swiftbank_con, "SELECT * FROM messages WHERE recipient='1' AND status<'1' ORDER BY id DESC");
          if ($ret && mysqli_num_rows($ret) > 0) {
            while ($row = mysqli_fetch_assoc($ret)) {
              $swiftbank_userp = $row['file'] && $row['file'] != '' ? $row['file'] : 'user.jpg';
              $swiftbank_mdate = date('jS F, Y', strtotime($row['posting_date']));
        ?>
        <a class="dropdown-item d-flex align-items-center" href="msgd?ds=<?php echo $row['id']; ?>">
          <div class="dropdown-list-image mr-3">
            <img class="rounded-circle" src="../uploads/<?php echo $swiftbank_userp; ?>" id="table-img" alt="">
            <div class="status-indicator bg-success"></div>
          </div>
          <div class="font-weight-bold">
            <div class="text-truncate"><?php echo $row['subject']; ?></div>
            <div class="small text-gray-500"><?php echo $row['user']; ?> · <?php echo $swiftbank_mdate; ?></div>
          </div>
        </a>
        <?php } } ?>
        <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
      </div>
    </li>

    <div class="topbar-divider d-none d-sm-block"></div>

    <!-- User Info -->
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
        <img class="img-profile rounded-circle" src="../uploads/<?php echo $_SESSION['swiftbank_userphoto']; ?>" style="max-width: 60px">
        <span class="ml-2 d-none d-lg-inline text-white small"><?php echo $_SESSION['swiftbank_fname']; ?></span>
      </a>
      <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="myprofile?mp=<?php echo $_SESSION['swiftbank_id']; ?>">
          <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
          Profile
        </a>
        <?php if($_SESSION['swiftbank_staffid']=='1'): ?>
        <a class="dropdown-item" href="settings">
          <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
          Settings
        </a>
        <?php endif; ?>
        <a class="dropdown-item" href="paySlip">
          <i class="fas fa-leaf fa-sm fa-fw mr-2 text-gray-400"></i>
          Payroll
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="logout">
          <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
          Logout
        </a>
      </div>
    </li>
  </ul>
</nav>
<!-- Topbar -->
