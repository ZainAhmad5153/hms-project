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
$GLOBALS['title'] = "My Meals - HMS";

$db = new \dbPlayer\dbPlayer();
$db->open();
$handyCam = new \handyCam\handyCam();

$totalResult = $db->getData("SELECT COALESCE(SUM(noOfMeal), 0) as totalMeals FROM meal WHERE userId='$studentId'");
$result = $db->getData("SELECT date, noOfMeal FROM meal WHERE userId='$studentId' ORDER BY date DESC");

$totalMeals = 0;
if($totalResult && !is_string($totalResult) && !is_bool($totalResult)) {
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalMeals = isset($totalRow['totalMeals']) ? (float)$totalRow['totalMeals'] : 0;
}
?>

<?php include('../smater.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-success">
                <div class="panel-heading">Total Meals</div>
                <div class="panel-body text-center">
                    <h1><?php echo $totalMeals; ?></h1>
                    <p>Total meals taken</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3><i class="fa fa-cutlery"></i> My Meal History</h3>
                    <p>Student ID: <?php echo $studentId; ?> | Name: <?php echo $studentName; ?></p>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table id="mealTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Number of Meals</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $found = false;
                                if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                                    $found = true;
                                    while($row = mysqli_fetch_assoc($result)) {
                                ?>
                                <tr>
                                    <td><?php echo $handyCam->getAppDate($row['date']); ?></td>
                                    <td><?php echo $row['noOfMeal']; ?></td>
                                </tr>
                                <?php } } 
                                if(!$found) { ?>
                                <tr><td colspan="2" class="text-center">No meal records found</td></tr>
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
    $('#mealTable').DataTable({
        "order": [[0, "desc"]]
    });
});
</script>