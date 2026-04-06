<?php
$GLOBALS['title']="Salary-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['serial']='';

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

// Handle Update
if(isset($_GET['update']) && $_GET['update'] == "1")
{
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnUpdate"])) {
        $serialFor = $ses->Get("serialFor");
        
        if(empty($serialFor)) {
            echo '<script> alert("Invalid salary record!"); window.location="salaryview.php";</script>';
            exit();
        }
        
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        
        if ($msg == "true") {
            $data = array(
                'monthyear' => $_POST['monthyear'],
                'amount' => floatval($_POST['amount']),
                'addedDate' => date("Y-m-d H:i:s"),
            );

            $result = $db->updateData("salary", "serial", $serialFor, $data);
            
            if ($result === "true") {
                echo '<script> alert("Salary Updated Successfully."); window.location="salaryview.php";</script>';
            } else {
                echo '<script> alert("Update failed: ' . addslashes($result) . '"); window.location="salaryview.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="salaryview.php";</script>';
        }
    }
    exit();
}

// Handle Edit and Delete
if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses->Set("serialFor", $_GET['id']);
    $GLOBALS['serial'] = $ses->Get("serialFor");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    // Handle Delete
    if($_GET['wtd'] === "delete")
    {
        if ($msg == "true") {
            $result = $db->delete("DELETE FROM salary WHERE serial='" . $GLOBALS['serial'] . "'");
            
            if($result === "true") {
                echo '<script> alert("Salary Deleted Successfully."); window.location="salaryview.php";</script>';
            } else {
                echo '<script> alert("Delete failed!"); window.location="salaryview.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="salaryview.php";</script>';
        }
        exit();
    }
    
    // Handle Edit
    if($_GET['wtd'] === "edit")
    {
        if ($msg == "true") {
            $result = $db->getData("SELECT * FROM salary WHERE serial='" . $GLOBALS["serial"] . "'");
            
            if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                
                // Get employee name
                $empResult = $db->getData("SELECT name FROM employee WHERE empId='" . $row['empId'] . "'");
                $employeeName = "";
                if($empResult && !is_string($empResult) && !is_bool($empResult) && mysqli_num_rows($empResult) > 0) {
                    $empRow = mysqli_fetch_assoc($empResult);
                    $employeeName = $empRow['name'];
                }
                
                // Initialize data array with all required keys
                $data = array(
                    'empId' => isset($row['empId']) ? $row['empId'] : '',
                    'empName' => $employeeName,
                    'monthyear' => isset($row['monthyear']) ? $row['monthyear'] : '',
                    'amount' => isset($row['amount']) ? $row['amount'] : '',
                    'addedDate' => isset($row['addedDate']) ? $row['addedDate'] : ''
                );
                formRender($data);
            } else {
                echo '<script> alert("Salary record not found!"); window.location="salaryview.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="salaryview.php";</script>';
        }
        exit();
    }
}

header("location: salaryview.php");
exit();

function formRender($data)
{ 
    // Set default values if keys don't exist
    $empId = isset($data['empId']) ? $data['empId'] : '';
    $empName = isset($data['empName']) ? $data['empName'] : '';
    $monthyear = isset($data['monthyear']) ? $data['monthyear'] : '';
    $amount = isset($data['amount']) ? $data['amount'] : '';
    $addedDate = isset($data['addedDate']) ? $data['addedDate'] : '';
    
    ?>
    <?php include('./../../master.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header titlehms">
                    <i class="fa fa-hand-o-right"></i> Update Salary
                    <a href="salaryview.php" class="btn btn-primary pull-right">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-info-circle fa-fw"></i> Update Employee Salary
                    </div>
                    <div class="panel-body">
                        <form name="salary" action="salaryedit.php?update=1" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Employee ID</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($empId); ?>" readonly disabled>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Employee Name</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($empName); ?>" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Salary Month <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control datepicker" name="monthyear" value="<?php echo htmlspecialchars($monthyear); ?>" required placeholder="January-2024">
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Amount <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" class="form-control" name="amount" value="<?php echo htmlspecialchars($amount); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Previous Payment Date</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($addedDate); ?>" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <hr>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success" name="btnUpdate">
                                            <i class="fa fa-check"></i> Update Salary
                                        </button>
                                        <a href="salaryview.php" class="btn btn-default">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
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
                format: "MM-yyyy",
                viewMode: "months",
                minViewMode: "months",
                autoclose: true
            });
        });
    </script>
<?php } ?>