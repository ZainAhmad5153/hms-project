<?php
session_start();
require('../inc/sessionManager.php');
require('../inc/dbPlayer.php');
require('../inc/handyCam.php');

if(!isset($_SESSION['userGroupId']) || $_SESSION['userGroupId'] != 'UG004') {
    header('Location: ../login.php');
    exit();
}

$studentId = $_SESSION['userIdLoged'];
$studentName = $_SESSION['name'];
$GLOBALS['title'] = "My Attendance - HMS";

$db = new \dbPlayer\dbPlayer();
$db->open();
$handyCam = new \handyCam\handyCam();

$result = $db->getData("SELECT date, isAbsence, isLeave, remark FROM attendence WHERE userId='$studentId' ORDER BY date DESC");
?>

<?php include('../smater.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3><i class="fa fa-calendar-check-o"></i> My Attendance History</h3>
                    <p>Student ID: <?php echo $studentId; ?> | Name: <?php echo $studentName; ?></p>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table id="attendanceTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $found = false;
                                if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                                    $found = true;
                                    while($row = mysqli_fetch_assoc($result)) {
                                        if($row['isAbsence'] == 'Yes') {
                                            $status = 'Absent';
                                            $badge = 'danger';
                                        } elseif($row['isLeave'] == 'Yes') {
                                            $status = 'On Leave';
                                            $badge = 'warning';
                                        } else {
                                            $status = 'Present';
                                            $badge = 'success';
                                        }
                                ?>
                                <tr>
                                    <td><?php echo $handyCam->getAppDate($row['date']); ?></td>
                                    <td><span class="label label-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
                                    <td><?php echo $row['remark'] ?: '-'; ?></td>
                                </tr>
                                <?php } } 
                                if(!$found) { ?>
                                <tr><td colspan="3" class="text-center">No attendance records found</td></tr>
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
    $('#attendanceTable').DataTable({
        "order": [[0, "desc"]],
        "language": {
            "emptyTable": "No attendance records found"
        }
    });
});
</script>