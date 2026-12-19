    <!-- Sidebar -->
    <ul class="sidebar navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="dashboard">
          <i class="fas fa-fw fa-tachometer-alt text-danger"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-money-bill-alt text-success"></i>
          <span>Transactions</span>
        </a>
        <div class="dropdown-menu bg-danger" aria-labelledby="pagesDropdown">
		  <a class="dropdown-item" href="mySavings">My Savings</a>
          <a class="dropdown-item" href="n-deposit">New Deposit</a>
          <a class="dropdown-item" href="n-withdraw">Withdraw Fund</a>
		  <a class="dropdown-item" href="transactions">Transactions Log</a>
        </div>
      </li>
	  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-paper-plane text-danger" ></i>
          <span>Fund Transfer</span>
        </a>
        <div class="dropdown-menu bg-danger" aria-labelledby="pagesDropdown">
          <a class="dropdown-item" href="sendmoney">To Own Bank</a>
          <a class="dropdown-item" href="sendmoney_?tt=bn2104">To Other Banks</a>
        </div>
      </li>
	  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-hammer text-warning" ></i>
          <span>Fixed Deposit</span>
        </a>
        <div class="dropdown-menu bg-danger" aria-labelledby="pagesDropdown">
          <a class="dropdown-item" href="nfp">Submit Request</a>
          <a class="dropdown-item" href="fixed_deposit">Track History</a>
        </div>
      </li>
	  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-university text-secondary" ></i>
          <span>Loan Products</span>
        </a>
        <div class="dropdown-menu bg-danger" aria-labelledby="pagesDropdown">
          <a class="dropdown-item" href="lpds">View Packages</a>
          <a class="dropdown-item" href="loanHistory">My Active Loans</a>
		  <a class="dropdown-item" href="uploads/<?php echo $swiftbank_gform; ?>" download>Guarantor's Form</a>
        </div>
      </li>
	  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-comments text-primary" ></i>
          <span>Help & Support</span>
        </a>
        <div class="dropdown-menu bg-danger" aria-labelledby="pagesDropdown">
          <a class="dropdown-item" href="ntickets">Submit Ticket</a>
          <a class="dropdown-item" href="inbox">View Inbox</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout" data-toggle="modal" data-target="#logoutModal">
          <i class="fas fa-fw fa-power-off text-danger"> </i>
          <span>Logout</span></a>
      </li>
    </ul>