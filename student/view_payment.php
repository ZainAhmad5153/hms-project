<?php
session_start();
require('../inc/sessionManager.php');
require('../inc/dbPlayer.php');

if(!isset($_SESSION['userGroupId']) || $_SESSION['userGroupId'] != 'UG004') {
    header('Location: ../login.php');
    exit();
}

$studentId = $_SESSION['userIdLoged'];
$studentName = $_SESSION['name'];
$GLOBALS['title'] = "Payment Status - HMS";

$db = new \dbPlayer\dbPlayer();
$db->open();

// Check if payment_records table exists
$tableCheck = $db->getData("SHOW TABLES LIKE 'stdpayment'");
$paymentTableExists = ($tableCheck && !is_string($tableCheck) && !is_bool($tableCheck) && mysqli_num_rows($tableCheck) > 0);

$totalPaid = 0;
$totalDue = 0;
$payments = null;

if($paymentTableExists) {
    $summaryQuery = "SELECT 
                        COALESCE(SUM(CASE WHEN isApprove='Yes' THEN amount ELSE 0 END), 0) as paid,
                        COALESCE(SUM(CASE WHEN isApprove='No' THEN amount ELSE 0 END), 0) as due
                     FROM stdpayment WHERE userId='$studentId'";
    $summaryResult = $db->getData($summaryQuery);
    if($summaryResult && !is_string($summaryResult) && !is_bool($summaryResult)) {
        $data = mysqli_fetch_assoc($summaryResult);
        $totalPaid = $data['paid'];
        $totalDue = $data['due'];
    }
    
    $payments = $db->getData("SELECT transDate, paymentBy, amount, isApprove FROM stdpayment WHERE userId='$studentId' ORDER BY transDate DESC");
}
?>

<?php include('../smater.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">Total Paid</div>
                <div class="panel-body text-center">
                    <h1 class="text-success">PKR <?php echo number_format($totalPaid, 0); ?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-danger">
                <div class="panel-heading">Total Due</div>
                <div class="panel-body text-center">
                    <h1 class="text-danger">PKR <?php echo number_format($totalDue, 0); ?></h1>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3><i class="fa fa-history"></i> Payment History</h3>
                    <p>Student ID: <?php echo $studentId; ?> | Name: <?php echo $studentName; ?></p>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table id="paymentTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $found = false;
                                if($payments && !is_string($payments) && !is_bool($payments) && mysqli_num_rows($payments) > 0) {
                                    $found = true;
                                    while($row = mysqli_fetch_assoc($payments)) {
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($row['transDate'])); ?></td>
                                    <td><?php echo $row['paymentBy']; ?></td>
                                    <td>PKR <?php echo number_format($row['amount'], 0); ?></td>
                                    <td><?php echo $row['isApprove'] == 'Yes' ? '<span class="label label-success">Paid</span>' : '<span class="label label-danger">Due</span>'; ?></td>
                                </tr>
                                <?php } } 
                                if(!$found) { ?>
                                <tr><td colspan="4" class="text-center">No payment records found</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>

<script>
$(document).ready(function() {
    $('#paymentTable').DataTable({
        "order": [[0, "desc"]]
    });
});
</script>