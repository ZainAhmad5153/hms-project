<?php

$GLOBALS['title'] = "Payment-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$loginId = $ses->Get("userIdLoged");
$loginGrp = $ses->Get("userGroupId");
$display = "";
$displaytable = "none";
$GLOBALS['isData'] = "0";

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    // Handle approval
    if (isset($_GET['id']) && isset($_GET['wtd']) && $_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $result = $db->update("UPDATE stdpayment SET isApprove='Yes' WHERE serial='" . $_GET['id'] . "'");
            
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Payment Approved Successfully.");
                                window.location.href = "approvallist.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Approval operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location.href = "approvallist.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location.href = "approvallist.php";</script>';
        }
    }
    
    // Get pending payments
    if ($msg == "true") { // Fixed: Changed = to ==
        $handyCam = new \handyCam\handyCam();
        $query = "SELECT a.serial, b.name, a.transDate, a.paymentBy, a.transNo, a.amount, a.remark 
                  FROM stdpayment as a, studentinfo as b 
                  WHERE a.userId = b.userId AND a.isApprove='No' AND b.isActive='Y' 
                  ORDER BY a.transDate DESC";
        
        $result = $db->getData($query);
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output'] .= '<div class="table-responsive">';
            $GLOBALS['output'] .= '<table id="paymentList" class="table table-striped table-bordered table-hover">';
            $GLOBALS['output'] .= '<thead>';
            $GLOBALS['output'] .= '<tr>';
            $GLOBALS['output'] .= '<th>Name</th>';
            $GLOBALS['output'] .= '<th>Payment Date</th>';
            $GLOBALS['output'] .= '<th>Paid By</th>';
            $GLOBALS['output'] .= '<th>Transaction/Mobile No</th>';
            $GLOBALS['output'] .= '<th>Amount</th>';
            $GLOBALS['output'] .= '<th>Remark</th>';
            $GLOBALS['output'] .= '<th>Action</th>';
            $GLOBALS['output'] .= '</tr>';
            $GLOBALS['output'] .= '</thead>';
            $GLOBALS['output'] .= '<tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_assoc
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= '<tr>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                $GLOBALS['output'] .= '<td>' . $handyCam->getAppDate($row['transDate']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['paymentBy']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['transNo']) . '</td>';
                $GLOBALS['output'] .= '<td>' . number_format($row['amount'], 2) . ' /- </td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['remark']) . '</td>';
                $GLOBALS['output'] .= '<td>
                                        <div class="btn-group">
                                            <a title="Approve" class="btn btn-success btn-sm" href="approvallist.php?id=' . $row['serial'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to approve this payment?\');">
                                                <i class="fa fa-check"></i> Approve
                                            </a>
                                        </div>
                                        </td>';
                $GLOBALS['output'] .= '</tr>';
            }
            
            $GLOBALS['output'] .= '</tbody>';
            $GLOBALS['output'] .= '</table>';
            $GLOBALS['output'] .= '</div>';
            
            if ($rowCount == 0) {
                $GLOBALS['isData'] = "0";
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData'] = "0";
        } else {
            $GLOBALS['isData'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData'] = "0";
    }
}

include('./../../master.php');
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Payment Approval List</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i><i class="fa fa-hand-o-right"></i> Student Payment Approval List
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Pending Payments Found!!!</h3>";
                                echo "<p class='text-center'>All payments have been approved.</p>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        if ($.fn.DataTable && $('#paymentList').length > 0) {
            $('#paymentList').DataTable({
                "pageLength": 10,
                "order": [[1, "desc"]], // Order by payment date
                "language": {
                    "emptyTable": "No pending payments found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                },
                "columnDefs": [
                    {
                        "targets": [6], // Actions column
                        "orderable": false
                    }
                ]
            });
        }
    });
</script>