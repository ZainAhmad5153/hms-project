<?php

$GLOBALS['title']="Attendence-HMS";
$base_url="http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$loginId=$ses->Get("userIdLoged");
$loginGrp=$ses->Get("userGroupId");
$display="";
$displaytable="none";
$GLOBALS['isData']="0";
$GLOBALS['isData1']="0";

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
}
else
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            getTableData($_POST['person'], $db);
            $displaytable = "";
        }
    }

    if($loginGrp == "UG004") {
        getTableData($loginId, $db);
        $display = "none";
        $displaytable = "";
    }

    $result = $db->getData("SELECT userId,name FROM studentinfo WHERE isActive='Y'");
    $GLOBALS['output1'] = '';
    
    // Fixed: Proper result checking
    if($result && !is_string($result) && !is_bool($result))
    {
        while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
            $GLOBALS['isData1'] = "1";
            $GLOBALS['output1'] .= '<option value="'.$row['userId'].'">'.htmlspecialchars($row['name']).'</option>';
        }
    }
    elseif(is_string($result) && strpos($result, "Can't") !== false)
    {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
    }
    
    // Add default option if no students found
    if($GLOBALS['isData1'] == "0") {
        $GLOBALS['output1'] = '<option value="">No students available</option>';
    }
}

function getTableData($userId, $db)
{
    // Fixed: Changed $msg to $db connection check
    $msg = $db->open();
    if ($msg == "true") { // Fixed: Changed = to ==
        $handyCam = new \handyCam\handyCam();
        $data = array();

        $query = "SELECT a.serial,b.name,a.date,a.isAbsence ,a.isLeave,a.remark FROM attendence as a,studentinfo as b where a.userId='".$userId."' and a.userId=b.userId and b.isActive='Y'";
        $result = $db->getData($query);
        $GLOBALS['output'] = '';
        
        // Fixed: Proper result checking
        if($result && !is_string($result) && !is_bool($result))
        {
            $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="attendenceList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Attend Date</th>
                                            <th>Is Absence</th>
                                            <th>Is Leave</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= "<tr>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['name']) . "</td>";
                $GLOBALS['output'] .= "<td>" . $handyCam->getAppDate($row['date']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['isAbsence']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['isLeave']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['remark']) . "</td>";
                $GLOBALS['output'] .= "</tr>";
            }
            
            $GLOBALS['output'] .= '</tbody>
                                </table>
                            </div>';
            
            // If no rows found, set isData to 0
            if($rowCount == 0) {
                $GLOBALS['isData'] = "0";
            }
        }
        elseif(is_string($result) && strpos($result, "Can't") !== false)
        {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData'] = "0";
        }
        else
        {
            echo '<script type="text/javascript"> alert("No attendance data found or query error");</script>';
            $GLOBALS['isData'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData'] = "0";
    }
}

// Include appropriate master file based on user group
if($loginGrp === "UG004") {
    include('./../../smater.php');
}
elseif($loginGrp === "UG003") {
    include('./../../emaster.php');
}
else {
    include('./../../master.php');
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Attendence View</h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i><i class="fa fa-hand-o-right"></i> Student Attendence View
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form name="attendence" action="view.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <div class="row" style="display:<?php echo isset($display) ? $display : ''; ?>">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Student Name</label>
                                        <select class="form-control" name="person" required="">
                                            <?php echo isset($GLOBALS['output1']) ? $GLOBALS['output1'] : '<option value="">Loading...</option>'; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-success" name="btnUpdate"><i class="fa fa-check-circle-o"></i>View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="row" style="display:<?php echo isset($displaytable) ? $displaytable : 'none'; ?>">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if(isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h1 class='text-warning'>Attendance Data Not Found!!!</h1>";
                            }
                            ?>
                        </div>
                    </div>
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
        // Check if DataTable exists and if the table exists before initializing
        if($.fn.dataTable && $('#attendenceList').length > 0) {
            $('#attendenceList').dataTable();
        }
    });
</script>