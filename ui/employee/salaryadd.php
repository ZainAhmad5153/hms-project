<?php

$GLOBALS['title']="Salary-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['output']='';
$GLOBALS['isData']="0"; // Fixed: Initialize as "0"

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$name=$ses->Get("loginId");
$msg="";
$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

// Load employee list
$GLOBALS['output'] = '';
$GLOBALS['isData'] = "0";

if ($msg == "true") { // Fixed: Changed = to ==
    $result = $db->getData("SELECT empId, name FROM employee WHERE isActive='Y' ORDER BY name");
    
    // Fixed: Proper result checking
    if($result && !is_string($result) && !is_bool($result))
    {
        $rowCount = 0;
        while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
            $rowCount++;
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="'.$row['empId'].'">'.htmlspecialchars($row['name']).'</option>';
        }
        
        // If no employees found, show a default option
        if($rowCount == 0) {
            $GLOBALS['output'] = '<option value="">No employees found</option>';
            $GLOBALS['isData'] = "0";
        }
    }
    elseif(is_string($result) && strpos($result, "Can't") !== false)
    {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        $GLOBALS['output'] = '<option value="">Error loading employees</option>';
    }
    else
    {
        echo '<script type="text/javascript"> alert("No employees found or query error");</script>';
        $GLOBALS['output'] = '<option value="">No employees available</option>';
    }
} else {
    echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    $GLOBALS['output'] = '<option value="">Database error</option>';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btnSave"])) {
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();

        if ($msg == "true") { // Fixed: Changed = to ==
            // Check if salary already exists for this employee and month
            $empId = $_POST['empId'];
            $monthyear = $_POST['monthyear'];
            
            $checkResult = $db->getData("SELECT * FROM salary WHERE empId='$empId' AND monthyear='$monthyear'");
            
            if($checkResult && !is_string($checkResult) && !is_bool($checkResult)) {
                if(mysqli_num_rows($checkResult) > 0) {
                    echo '<script type="text/javascript"> alert("Salary already exists for this employee and month!"); window.location="salaryadd.php";</script>';
                } else {
                    $data = array(
                        'empId' => $empId,
                        'monthyear' => $monthyear,
                        'amount' => floatval($_POST['amount']),
                        'addedDate' => date("Y-m-d H:i:s"), // Added time for better tracking
                    );
                    
                    $result = $db->insertData("salary", $data);

                    if(is_numeric($result) && $result > 0) {
                        echo '<script type="text/javascript"> alert("Salary Added Successfully."); window.location="salaryadd.php";</script>';
                    } else {
                        $errorMsg = is_string($result) ? $result : "Failed to insert salary";
                        echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
                    }
                }
            } else {
                $errorMsg = is_string($checkResult) ? $checkResult : "Database query failed";
                echo '<script type="text/javascript"> alert("Error checking existing salary: ' . $errorMsg . '");</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        }
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Salary Add</h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Employee Salary Payment
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form name="bill" action="salaryadd.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Employee Name <span class="text-danger">*</span></label>
                                        <select class="form-control" name="empId" required>
                                            <?php echo $GLOBALS['output']; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Month <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            <input type="text" placeholder="Salary Month (MM-YYYY)" class="form-control datepicker" name="monthyear" required autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Amount <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                            <input type="number" step="0.01" min="0" placeholder="Amount" class="form-control" name="amount" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-10"></div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success" name="btnSave">
                                            <i class="fa fa-2x fa-check"></i> Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.panel-body -->
            </div>
        </div>
        <!-- /.col-lg-12 -->
    </div>
</div>
<!-- /#page-wrapper -->

<?php include('./../../footer.php'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: "MM-yyyy",
            viewMode: "months",
            minViewMode: "months",
            autoclose: true,
            startView: "months"
        });
    });
</script>