<?php

$GLOBALS['title']="Meal-HMS";
$base_url="http://localhost/hms/";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$GLOBALS['serial']='';

// Check if the user is logged in
$ses = new \sessionManager\sessionManager();
$ses->start();
if($ses->isExpired()) {
    header('Location: '.$base_url.'login.php');
    exit();
}

if (isset($_GET['id']) && isset($_GET['wtd'])) { // Fixed: Added isset for wtd
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("serialFor", $_GET['id']);
    $GLOBALS['serial'] = $ses->Get("serialFor");

    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if($_GET['wtd'] === "edit") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $data = array();
            $result = $db->getData("SELECT a.serial,b.name,a.userId,a.noOfMeal,a.date FROM meal as a,studentinfo as b where a.serial='".$GLOBALS['serial']."' and a.userId=b.userId");
            $handyCam = new \handyCam\handyCam();
            
            // Fixed: Proper result checking
            if($result && !is_string($result) && !is_bool($result)) {
                $data = array();
                while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
                    array_push($data, $row['name'] . '[' . $row['userId'] . ']');
                    array_push($data, $row['noOfMeal']);
                    array_push($data, $handyCam->getAppDate($row['date']));
                }
                formRender($data);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch meal data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="view.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="view.php";</script>';
        }
    } 
    elseif($_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $result = $db->delete("delete from meal where serial='".$GLOBALS['serial']."'");
            
            // Fixed: Proper result checking
            if($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Meal Deleted Successfully.");
                                window.location.href = "view.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="view.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="view.php";</script>';
        }
    } else {
        header("location: view.php");
        exit();
    }
} 
elseif(isset($_GET['update']) && $_GET['update'] == "1") { // Fixed: Added isset check
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();
            
            $serialFor = $ses->Get("serialFor");
            if(empty($serialFor)) {
                echo '<script type="text/javascript"> alert("Invalid meal record. Please select a meal to update.");window.location="view.php";</script>';
                exit();
            }
            
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") { // Fixed: Changed = to ==
                $handyCam = new \handyCam\handyCam();
                $data = array(
                    'noOfMeal' => floatval($_POST['noOfMeal']), // Added floatval for safety
                    'date' => $handyCam->parseAppDate($_POST['date'])
                );
                
                $result = $db->updateData("meal", "serial", $serialFor, $data);
                
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Meal Updated Successfully.");
                                window.location.href = "view.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="view.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="view.php";</script>';
            }
        }
    }
} else {
    header("location: view.php");
    exit();
}

function formRender($data)
{
    // Ensure data array has expected elements
    $studentInfo = isset($data[0]) ? $data[0] : 'Unknown Student';
    $noOfMeal = isset($data[1]) ? $data[1] : '';
    $date = isset($data[2]) ? $data[2] : '';
    ?>
    <?php include('./../../master.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Meal</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-info-circle fa-fw"></i>Meal Update [<?php echo htmlspecialchars($studentInfo); ?>]
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <form name="deposit" action="edit.php?update=1" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Student Name</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                        <input type="text" placeholder="" class="form-control" name="" value="<?php echo htmlspecialchars($studentInfo); ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>No Of Meal</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-cutlery"></i></span>
                                                        <input type="number" step="0.5" min="0" placeholder="No Of meal" class="form-control" name="noOfMeal" value="<?php echo htmlspecialchars($noOfMeal); ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Date</label>
                                                    <div class="input-group date" id='dp1'>
                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                        <input type="text" placeholder="Date" class="form-control datepicker" name="date" value="<?php echo htmlspecialchars($date); ?>" required data-date-format="dd/mm/yyyy">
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
                                                    <button type="submit" class="btn btn-success" name="btnUpdate"><i class="fa fa-2x fa-check"></i>Update</button>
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
        </div>
    </div>
    <?php include('./../../footer.php'); ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        });
    </script>
<?php } ?>