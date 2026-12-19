    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center bg-success justify-content-center" href="dashboard">
        <div class="sidebar-brand-icon">
          <img src="../uploads/<?php echo $swiftbank_syslogo; ?>">
        </div>
        <div class="sidebar-brand-text mx-3"><?php echo $swiftbank_title; ?></div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="dashboard">
          <i class="fas fa-fw fa-tachometer-alt text-info"></i>
          <span>Dashboard</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
	  <i class="fas fa-fw fa-tree"></i>
        App Modules
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap"
          aria-expanded="true" aria-controls="collapseBootstrap">
          <i class="fas fa-users"></i>
          <span>Manage Customers</span>
        </a>
        <div id="collapseBootstrap" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="customers">Manage Profiles</a>
			<?php if($_SESSION['swiftbank_addcus']=='Yes'): ?>
            <a class="collapse-item" href="adduser">New Account</a>
			<?php else: ?>
			<?php endif; ?>
          </div>
        </div>
      </li>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap2"
          aria-expanded="true" aria-controls="collapseBootstrap2">
          <i class="fas fa-money-bill"></i>
          <span>Savings Account</span>
        </a>
        <div id="collapseBootstrap2" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="transact">Manage Savings (Daily)</a>
			<a class="collapse-item" href="savings_pro">Savings Packages</a>
			<a class="collapse-item" href="prosave">Signup New Package</a>
			<a class="collapse-item" href="depositr">Pending Deposits</a>
			<a class="collapse-item" href="withdrawalr">Pending Withdrawals</a>
            <a class="collapse-item" href="savings">Transactions Log</a>
          </div>
        </div>
      </li>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTable2" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-paper-plane"></i>
          <span>Bank Transfers</span>
        </a>
        <div id="collapseTable2" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
			<a class="collapse-item" href="pending_transfer">Pending</a>
            <a class="collapse-item" href="bank_transfers">Processed</a>
          </div>
        </div>
      </li>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTable1" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-hammer"></i>
          <span>Fixed Deposit</span>
        </a>
        <div id="collapseTable1" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="fdmanage">Manage Savings</a>
            <a class="collapse-item" href="fdpt">New Deposit</a>
			<a class="collapse-item" href="fdptstatus">Track Progress</a>
          </div>
        </div>
      </li>
	   <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap3"
          aria-expanded="true" aria-controls="collapseBootstrap3">
          <i class="fas fa-university"></i>
          <span>Manage Loans</span>
        </a>
        <div id="collapseBootstrap3" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
		  <?php if($_SESSION['swiftbank_addloan']=='Yes'): ?>
            <a class="collapse-item" href="addloan">Add New Loan</a>
			<?php else: ?>
			<?php endif; ?>
            <a class="collapse-item" href="ongoing_loans">Ongoing Loans</a>
            <a class="collapse-item" href="completed_loans">Completed Loans</a>
			<a class="collapse-item" href="pending_loans">Pending Approval</a>
			<a class="collapse-item" href="loanPayment">Pending Payments</a>
			<a class="collapse-item" href="lpayments">Payments Log</a>
			<a class="collapse-item" href="bl">Borrowers Log</a>
          </div>
        </div>
      </li>
	  <li class="nav-item">
        <a class="nav-link" href="lpds">
          <i class="fas fa-fw fa-shopping-cart"></i>
          <span>Loan Products</span>
        </a>
      </li>
	  <?php if($_SESSION['swiftbank_staffid']=='1'): ?>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTablebranch" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-flag"></i>
          <span>Bank Branches</span>
        </a>
        <div id="collapseTablebranch" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="mBranches">Manage Branches</a>
          </div>
        </div>
      </li>
	   <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTablestaff" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-user"></i>
          <span>Manage Staff</span>
        </a>
        <div id="collapseTablestaff" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="employee">Profile/Roles</a>
			<a class="collapse-item" href="emperformance">Performance</a>
			<a class="collapse-item" href="paySlip">Payroll</a>
          </div>
        </div>
      </li>
	  <?php else: ?>
	  <?php endif; ?>
	  <?php if($_SESSION['swiftbank_mgexp']=='Yes'): ?>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTable" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-calculator"></i>
          <span>Manage Expenses</span>
        </a>
        <div id="collapseTable" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="expenses">Manage Expenses</a>
			<a class="collapse-item" href="income_tax">Income Taxes</a>
          </div>
        </div>
      </li>
	  <?php else: ?>
	  <?php endif; ?>
	  <?php if($_SESSION['swiftbank_accmsg']=='Yes'): ?>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTablemsg" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-comments"></i>
          <span>Messaging</span>
        </a>
        <div id="collapseTablemsg" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="messages">Help & Support</a>
			<a class="collapse-item" href="sendSMS">Send Bulk SMS / Email</a>
			<a class="collapse-item" href="sms_settings">SMS Settings</a>
          </div>
        </div>
      </li>
	  <?php else: ?>
	  <?php endif; ?>
      <hr class="sidebar-divider">
      <?php if($_SESSION['swiftbank_genrep']=='Yes'): ?>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePage" aria-expanded="true"
          aria-controls="collapsePage">
          <i class="fas fa-fw fa-chart-area"></i>
          <span>Accounting</span>
        </a>
        <div id="collapsePage" class="collapse" aria-labelledby="headingPage" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
			<a class="collapse-item" href="expenses_report">Expense Report</a>
            <a class="collapse-item" href="instatement">Income Statement</a>
            <a class="collapse-item" href="accounts">Accounts Overview</a>
          </div>
        </div>
      </li>
	  <?php else: ?>
	  <?php endif; ?>
	  <?php if($_SESSION['swiftbank_staffid']=='1'): ?>
	  <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#Pagesettings" aria-expanded="true"
          aria-controls="collapsePage">
          <i class="fas fa-fw fa-cog"></i>
          <span>Settings</span>
        </a>
        <div id="Pagesettings" class="collapse" aria-labelledby="headingPage" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
			<a class="collapse-item" href="states">Manage States</a>
			<a class="collapse-item" href="banks">Manage Banks</a>
			<a class="collapse-item" href="paymentGateways">Payment Gateways</a>
            <a class="collapse-item" href="settings">System Settings</a>
          </div>
        </div>
      </li>
      <hr class="sidebar-divider">
	  <?php else: ?>
	  <?php endif; ?>
    </ul>
    <!-- Sidebar -->