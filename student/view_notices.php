<?php
session_start();
require('../inc/sessionManager.php');
require('../inc/dbPlayer.php');

if(!isset($_SESSION['userGroupId']) || $_SESSION['userGroupId'] != 'UG004') {
    header('Location: ../login.php');
    exit();
}

$studentName = $_SESSION['name'];
$GLOBALS['title'] = "Notices - HMS";

$db = new \dbPlayer\dbPlayer();
$db->open();

$result = $db->getData("SELECT serial, title, description, DATE_FORMAT(createdDate,'%D %M,%Y %h:%i:%s %p') as date FROM notice ORDER BY serial DESC");
?>

<?php include('../smater.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3><i class="fa fa-bullhorn"></i> All Notices</h3>
                    <p>Welcome, <?php echo $studentName; ?>!</p>
                </div>
                <div class="panel-body">
                    <?php 
                    $found = false;
                    if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                        $found = true;
                        while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-file-text-o"></i> <?php echo $row['title']; ?>
                                <small class="pull-right"><i class="fa fa-calendar"></i> <?php echo $row['date']; ?></small>
                            </h4>
                        </div>
                        <div class="panel-body">
                            <?php echo nl2br($row['description']); ?>
                        </div>
                    </div>
                    <?php } } 
                    if(!$found) { ?>
                    <div class="alert alert-info">No notices available</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>