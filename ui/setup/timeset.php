<?php

$GLOBALS['title']="Time Set-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['start_time']='';
$GLOBALS['end_time']="";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name=$ses->Get("name");

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$db = new \dbPlayer\dbPlayer();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
    $msg = $db->open();
    
    if ($msg == "true") {
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        
        $checkResult = $db->getData("SELECT COUNT(*) as total FROM timeset");
        
        if(is_string($checkResult)) {
            echo '<script type="text/javascript"> alert("Database error: ' . $checkResult . '");</script>';
        } else {
            $row = mysqli_fetch_assoc($checkResult);
            if($row['total'] > 0) {
                $query = "UPDATE timeset SET inTime = '" . $start_time . "', outTime = '" . $end_time . "'";
                $result = $db->update($query);
                if($result === "true") {
                    echo '<script type="text/javascript"> alert("Time Updated Successfully."); window.location.href = "timeset.php";</script>';
                    exit();
                } else {
                    echo '<script type="text/javascript"> alert("Update Error: ' . $result . '");</script>';
                }
            } else {
                $query = "INSERT INTO timeset (inTime, outTime) VALUES ('" . $start_time . "', '" . $end_time . "')";
                $result = $db->execNonQuery($query);
                if($result === "true") {
                    echo '<script type="text/javascript"> alert("Time Added Successfully."); window.location.href = "timeset.php";</script>';
                    exit();
                } else {
                    echo '<script type="text/javascript"> alert("Insert Error: ' . $result . '");</script>';
                }
            }
            mysqli_free_result($checkResult);
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }
    $db->close();
} else {
    $msg = $db->open();
    
    if ($msg == "true") {
        $result = $db->getData("SELECT inTime, outTime FROM timeset LIMIT 1");
        
        if(is_string($result)) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        } else {
            if(mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $GLOBALS['start_time'] = $row['inTime'];
                $GLOBALS['end_time'] = $row['outTime'];
            } else {
                $GLOBALS['start_time'] = "";
                $GLOBALS['end_time'] = "";
            }
            mysqli_free_result($result);
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }
    $db->close();
}
?>

<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="fa fa-hand-o-right"></i> Time Set</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Time Settings <span id="lblmsg"> (Click On Clock Icon)</span>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="timeset" action="timeset.php" method="post">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>In Time <span class="text-danger">*</span></label>
                                                <div class="input-group bootstrap-timepicker">
                                                    <input type="text" id="timepicker2" name="start_time" placeholder="h:mm AM" class="form-control" value="<?php echo htmlspecialchars($GLOBALS['start_time']); ?>" required>
                                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                                </div>
                                                <small class="text-muted">Example: 09:00 AM</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Out Time <span class="text-danger">*</span></label>
                                                <div class="input-group bootstrap-timepicker">
                                                    <input type="text" id="timepicker1" name="end_time" placeholder="h:mm PM" class="form-control" value="<?php echo htmlspecialchars($GLOBALS['end_time']); ?>" required>
                                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                                </div>
                                                <small class="text-muted">Example: 05:00 PM</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Current Status</label>
                                                <div class="well well-sm text-center" style="margin-bottom: 0;">
                                                    <?php if(!empty($GLOBALS['start_time']) && !empty($GLOBALS['end_time'])): ?>
                                                        <strong class="text-success">
                                                            <i class="fa fa-check-circle"></i> 
                                                            In Time: <?php echo htmlspecialchars($GLOBALS['start_time']); ?> | Out Time: <?php echo htmlspecialchars($GLOBALS['end_time']); ?>
                                                        </strong>
                                                    <?php else: ?>
                                                        <strong class="text-warning">
                                                            <i class="fa fa-warning"></i> 
                                                            No time settings configured yet
                                                        </strong>
                                                    <?php endif; ?>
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
                                                <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                                    <i class="fa fa-save"></i> 
                                                    <?php echo (!empty($GLOBALS['start_time']) && !empty($GLOBALS['end_time'])) ? 'Update Time' : 'Save Time'; ?>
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
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-info-circle"></i> Information
                </div>
                <div class="panel-body">
                    <ul>
                        <li>Set the In Time and Out Time for student attendance tracking.</li>
                        <li>Students must check-in before the In Time and check-out after the Out Time.</li>
                        <li>Use the time picker to select the correct time format (12-hour format with AM/PM).</li>
                        <li>These settings will be used to calculate attendance and late arrivals.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $('#timepicker1').timepicker({
            showMeridian: true,
            defaultTime: false,
            minuteStep: 1,
            template: 'dropdown'
        });
        $('#timepicker2').timepicker({
            showMeridian: true,
            defaultTime: false,
            minuteStep: 1,
            template: 'dropdown'
        });
    });
</script>

<style>
.well-sm {
    padding: 8px 12px;
    margin-bottom: 0;
}
.text-success {
    color: #3c763d;
}
.text-warning {
    color: #8a6d3b;
}
.input-group-addon:first-child {
    min-width: 40px;
}
.btn-block {
    width: 100%;
}
</style>