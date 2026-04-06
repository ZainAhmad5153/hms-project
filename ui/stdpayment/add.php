<?php

$GLOBALS['title'] = "Payment-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name = $ses->Get("name");
$loginId = $ses->Get("userIdLoged");
$loginGrp = $ses->Get("userGroupId");

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnSave"])) {
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();

            if ($msg == "true") { // Fixed: Changed = to ==
                $handyCam = new \handyCam\handyCam();
                $userId = "";
                $isApprove = "";
                
                if ($loginGrp === "UG004") {
                    $userId = $loginId;
                    $isApprove = "No";
                } else {
                    $userId = $_POST['person'];
                    $isApprove = "Yes";
                }
                
                // Check if payment already exists for today
                $checkResult = $db->getData("SELECT * FROM stdpayment WHERE userId='" . $userId . "' AND transDate=CURDATE()");
                
                if ($checkResult && !is_string($checkResult) && !is_bool($checkResult) && mysqli_num_rows($checkResult) > 0) {
                    echo '<script type="text/javascript"> alert("Payment already recorded for today!");window.location="add.php";</script>';
                } else {
                    $data = array(
                        'userId' => $userId,
                        'transDate' => $handyCam->parseAppDate($_POST['paydate']),
                        'paymentBy' => $_POST['paidby'],
                        'transNo' => $_POST['transno'],
                        'amount' => floatval($_POST['amount']),
                        'remark' => $_POST['remark'],
                        'isApprove' => $isApprove
                    );
                    $result = $db->insertData("stdpayment", $data);

                    if (is_numeric($result) && $result > 0) {
                        $msg = ($loginGrp === "UG004") ? "Payment Added Successfully. Waiting for approval." : "Payment Added Successfully.";
                        echo '<script type="text/javascript"> alert("' . $msg . '");window.location="add.php";</script>';
                    } elseif (is_string($result) && strpos($result, 'Duplicate') !== false) {
                        echo '<script type="text/javascript"> alert("Payment Already Exists!");window.location="add.php";</script>';
                        getData();
                    } else {
                        $errorMsg = is_string($result) ? $result : "Failed to add payment";
                        echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");window.location="add.php";</script>';
                    }
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="add.php";</script>';
            }
        }
    } else {
        if ($loginGrp == "UG004") {
            $GLOBALS['output'] = '';
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="' . $loginId . '" selected>' . htmlspecialchars($name) . '</option>';
        } else {
            getData();
        }
    }
}

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    $result = $db->getData("SELECT userId, name FROM studentinfo WHERE isActive='Y' ORDER BY name");
    $GLOBALS['output'] = '';
    $GLOBALS['isData'] = "0";
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="' . $row['userId'] . '">' . htmlspecialchars($row['name']) . '</option>';
        }
    } elseif (is_string($result) && strpos($result, "Can't") !== false) {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
    }
    
    // Add default option if no students found
    if ($GLOBALS['isData'] == "0") {
        $GLOBALS['output'] = '<option value="">No students available</option>';
    }
}

if ($loginGrp === "UG004") {
    include('./../../smater.php');
} elseif ($loginGrp === "UG003") {
    include('./../../emaster.php');
} else {
    include('./../../master.php');
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Payment Add</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Student Payment
                </div>
                <div class="panel-body">
                    <form name="payment" action="add.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <!-- First Row - Student Name and Payment Date -->
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Student Name</label>
                                    <?php if ($loginGrp == "UG004"): ?>
                                        <select class="form-control" name="person" disabled>
                                            <?php echo $GLOBALS['output']; ?>
                                        </select>
                                    <?php else: ?>
                                        <select class="form-control" name="person" required>
                                            <?php echo $GLOBALS['output']; ?>
                                        </select>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Payment Date</label>
                                    <div class="input-group date">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        <input type="text" placeholder="Payment Date" class="form-control datepicker" name="paydate" required data-date-format="dd/mm/yyyy">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Paid By</label>
                                    <select class="form-control" name="paidby" required>
                                        <option value="UBL Bank">UBL Bank</option>
                                        <option value="Jazzcash">Jazzcash</option>
                                        <option value="Easypaisa">Easypaisa</option>
                                        <option value="MCB Bank">MCB Bank</option>
                                        <option value="HBL Bank">HBL Bank</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Second Row - Transaction No and Amount -->
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Transaction/Mobile No</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                        <input type="text" placeholder="Transaction or Mobile no" class="form-control" name="transno" required>
                                    </div>
                                    <small class="text-muted">Enter bank transaction ID or mobile number</small>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                        <input type="number" step="0.01" min="0" placeholder="Amount" class="form-control" name="amount" required>
                                    </div>
                                    <small class="text-muted">Enter amount in BDT</small>
                                </div>
                            </div>
                        </div>

                        <!-- Third Row - Remark -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Remark</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                            <input type="text" placeholder="Additional Info (e.g., Monthly fee, Meal cost)" class="form-control" name="remark" required>
                                        </div>
                                        <small class="text-muted">Optional: Add any additional information</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Approval Note for Students -->
                        <?php if ($loginGrp == "UG004"): ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i> <strong>Note:</strong> Your payment will be reviewed by admin and will be visible after approval.
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Save Button -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-5"></div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                            <i class="fa fa-check"></i> Save
                                        </button>
                                    </div>
                                </div>
                                <div class="col-lg-5"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });
        
        // Add validation for amount field
        $('input[name="amount"]').on('change', function() {
            var amount = parseFloat($(this).val());
            if (amount <= 0) {
                $(this).val('');
                alert('Please enter a valid amount greater than 0');
            }
        });
    });
</script>