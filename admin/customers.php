<?php 
include ('header.php');
date_default_timezone_set('Africa/Lagos');

$swiftbank_dog_ = false;
$swiftbank_alert_ = "";


if (isset($_GET['url'])) {
    $swift_msg = $_GET['url'];
    $swiftbank_useralert = mysqli_query($swiftbank_con, "UPDATE otification SET status='0' WHERE type='Nu'");
    if ($swiftbank_useralert) {
        echo '<script>window.location="customers"</script>';
    }
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $swiftbank_msg = mysqli_query($swiftbank_con, "DELETE FROM users WHERE id=$id");

    if ($swiftbank_msg) {
        $swiftbank_dog_ = true;
        $swiftbank_alert_ = 'User has been deleted';
        echo '<script>window.location="customers"</script>';
    }
}


if (isset($_GET['suspend'])) {
    $id = intval($_GET['suspend']);
    $spd = 'susp1';

    $swiftbank_msg = mysqli_query($swiftbank_con, "UPDATE users SET spd='$spd' WHERE id=$id");

    if ($swiftbank_msg) {
        $swiftbank_dog_ = true;
        $swiftbank_alert_ = 'User has been suspended';
    }
}
?>


<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Customers</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a onclick="exportTableToCSV('Customers.csv')" class="btn btn-success btn-sm">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="adduser" class="btn bg-gradient-success text-white btn-sm">
                    <i class="fas fa-plus-circle"></i> Register New
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="suspendedAccounts" class="btn bg-gradient-danger text-white btn-sm">
                    <i class="fas fa-ban"></i> Suspended
                </a>
            </li>
        </ol>
    </div>

    <!-- Alert Message -->
    <?php if ($swiftbank_dog_): ?>
        <div class="alert alert-secondary alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            <?php echo $swiftbank_alert_; ?>
        </div>
    <?php endif; ?>

    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="table-responsive p-3">

                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Acc. No.</th>
                                <th>Acc. Officer</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php
                            $swiftbank_auth = $_SESSION['swiftbank_staffid'];
                            $ufname = $_SESSION['swiftbank_fname'];
                            $ulname = $_SESSION['swiftbank_lname'];
                            $swiftbank_accuser = "$ufname $ulname";

                            if ($swiftbank_auth == '1') {
                                $swiftbank_query = "SELECT * FROM users WHERE spd!='susp1' ORDER BY id DESC";
                            } else {
                                $swiftbank_query = "SELECT * FROM users WHERE accofficer='$swiftbank_accuser' AND spd!='susp1' ORDER BY id DESC";
                            }

                            $swiftbank_result = mysqli_query($swiftbank_con, $swiftbank_query);

                            while ($swiftbank_row = mysqli_fetch_assoc($swiftbank_result)) {
                                $swiftbank_id        = htmlspecialchars($swiftbank_row['id']);
                                $swiftbank_fname     = htmlspecialchars($swiftbank_row['fname']);
                                $swiftbank_lname     = htmlspecialchars($swiftbank_row['lname']);
                                $swiftbank_accno     = htmlspecialchars($swiftbank_row['accno']);
                                $swiftbank_contact   = htmlspecialchars($swiftbank_row['contact']);
                                $swiftbank_file      = htmlspecialchars($swiftbank_row['file']);
                                $swiftbank_accofficer= htmlspecialchars($swiftbank_row['accofficer']);
                                $swiftbank_veriphone = htmlspecialchars($swiftbank_row['veriphone']);

                                if (!$swiftbank_file || $swiftbank_file <= 0) $swiftbank_file = 'user.jpg';
                                if (!$swiftbank_contact) $swiftbank_contact = '000 000 0000';
                                if (!$swiftbank_accofficer) $swiftbank_accofficer = 'Nil';

                                $swiftbank_mv = $swiftbank_veriphone 
                                    ? "<i class='fas fa-check text-success' title='Verified'></i>"
                                    : "<i class='fas fa-exclamation-triangle text-warning' title='Unverified'></i>";

                                echo "
                                <tr>
                                    <td><img style='height:45px;width:40px;border-radius:7px;' src='../uploads/$swiftbank_file'></td>
                                    <td>$swiftbank_fname $swiftbank_lname</td>
                                    <td>$swiftbank_accno</td>
                                    <td>$swiftbank_accofficer</td>
                                    <td>$swiftbank_contact $swiftbank_mv</td>
                                    <td>
                                        <div class='dropdown no-arrow'>
                                            <a class='dropdown-toggle bg-gradient-light' href='#' data-toggle='dropdown'>
                                                <i class='fas fa-ellipsis-v fa-sm text-white'></i>
                                            </a>
                                            <div class='dropdown-menu dropdown-menu-right shadow'>
                                                <a class='dropdown-item' href='cprofile?v=$swiftbank_accno'>User Profile</a>
                                                <a class='dropdown-item' data-toggle='modal' data-target='#Sus$swiftbank_id'>Suspend User</a>
                                                <a class='dropdown-item' data-toggle='modal' data-target='#Del$swiftbank_id'>Delete Account</a>
                                            </div>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class='modal fade' id='Del$swiftbank_id'>
                                            <div class='modal-dialog'>
                                                <div class='modal-content'>
                                                    <div class='modal-header bg-gradient-secondary text-white'>
                                                        <h5>Confirm Delete</h5>
                                                        <button class='close' data-dismiss='modal'>&times;</button>
                                                    </div>
                                                    <div class='modal-body'>
                                                        <p class='text-danger text-center'>
                                                            Delete user: $swiftbank_fname $swiftbank_lname?
                                                        </p>
                                                        <a class='btn btn-danger btn-sm float-right' href='customers?delete=$swiftbank_id'>Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Suspend Modal -->
                                        <div class='modal fade' id='Sus$swiftbank_id'>
                                            <div class='modal-dialog'>
                                                <div class='modal-content'>
                                                    <div class='modal-header bg-gradient-secondary text-white'>
                                                        <h5>Confirm Suspension</h5>
                                                        <button class='close' data-dismiss='modal'>&times;</button>
                                                    </div>
                                                    <div class='modal-body'>
                                                        <p class='text-danger text-center'>
                                                            Suspend user: $swiftbank_fname $swiftbank_lname?
                                                        </p>
                                                        <a class='btn btn-danger btn-sm float-right' href='customers?suspend=$swiftbank_id'>Suspend</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>";
                            }
                        ?>
                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

<?php include('footer.php'); ?>
