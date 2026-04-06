<?php

$GLOBALS['title']="Meal-HMS";
$base_url="http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
}
else
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnSave"])) {
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();

            if ($msg == "true") { // Fixed: Changed = to ==
                // First check if meal already exists for today
                $userIdf = $_POST['person'];
                $checkResult = $db->getData("SELECT * FROM meal WHERE userId='".$userIdf."' AND date=CURDATE()");
                
                // Fixed: Proper result checking
                if($checkResult && !is_string($checkResult) && !is_bool($checkResult)) {
                    $rowCount = mysqli_num_rows($checkResult);
                    if($rowCount == 0) {
                        $data = array(
                            'userId' => $_POST['person'],
                            'noOfMeal' => floatval($_POST['noOfMeal']),
                            'date' => date("Y-m-d")
                        );
                        $result = $db->insertData("meal", $data);

                        if(is_numeric($result) && $result > 0) {
                            echo '<script type="text/javascript"> alert("Meal Added Successfully.");window.location="add.php";</script>';
                        } 
                        elseif(is_string($result) && strpos($result, 'Duplicate') !== false) {
                            echo '<script type="text/javascript"> alert("Meal Already Exists!");window.location="add.php"; </script>';
                            getData();
                        } 
                        else {
                            $errorMsg = is_string($result) ? $result : "Unknown error occurred";
                            echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="add.php";</script>';
                        }
                    } else {
                        echo '<script type="text/javascript"> alert("Meal Already Exists for today!");window.location="add.php"; </script>';
                        getData();
                    }
                } else {
                    // Handle error case when check query fails
                    $errorMsg = is_string($checkResult) ? $checkResult : "Database query failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="add.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("' . $msg . '");window.location="add.php";</script>';
            }
        }
    } else {
        getData();
    }
}

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    $data = array();
    $result = $db->getData("SELECT userId,name FROM studentinfo WHERE isActive='Y'");
    $GLOBALS['output'] = '';
    $GLOBALS['isData'] = "0";
    
    // Fixed: Proper result checking
    if($result && !is_string($result) && !is_bool($result))
    {
        while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="'.$row['userId'].'">'.htmlspecialchars($row['name']).'</option>';
        }
    }
    elseif(is_string($result) && strpos($result, "Can't") !== false)
    {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
    }
    
    // Add default option if no students found
    if($GLOBALS['isData'] == "0") {
        $GLOBALS['output'] = '<option value="">No students available</option>';
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Meal Add</h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Student Meal [Today]
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form name="meal" action="add.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Student Name</label>
                                        <select class="form-control" name="person" required="">
                                            <?php echo isset($GLOBALS['output']) ? $GLOBALS['output'] : '<option value="">Loading...</option>'; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>No Of Meal</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-info"></i> </span>
                                            <input type="number" step="0.5" min="0" placeholder="No Of Meal" class="form-control" name="noOfMeal" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-5"></div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success" name="btnSave"><i class="fa fa-2x fa-check"></i>Save</button>
                                    </div>
                                </div>
                                <div class="col-lg-5"></div>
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
        // Add any initialization code here if needed
    });
</script>