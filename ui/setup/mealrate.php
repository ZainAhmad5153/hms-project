<?php

$GLOBALS['title'] = "Meal Rate-HMS";
$base_url = "http://localhost/hms/";
$GLOBALS['rate'] = '';
$GLOBALS['note'] = "";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
}

$db = new \dbPlayer\dbPlayer();
$connectionMsg = $db->open();

if ($connectionMsg != "true") {
    echo '<script type="text/javascript"> alert("Database connection error: ' . $connectionMsg . '");</script>';
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
        $rate = (float)$_POST['rate'];
        $note = $_POST['note'];
        
        $checkResult = $db->getData("SELECT id FROM mealrate LIMIT 1");
        
        if (is_string($checkResult)) {
            echo '<script type="text/javascript"> alert("Database error: ' . $checkResult . '");</script>';
        } else {
            if (mysqli_num_rows($checkResult) > 0) {
                $query = "UPDATE mealrate SET rate = " . $rate . ", note = '" . $note . "'";
                $result = $db->update($query);
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Meal Rate Updated Successfully to PKR ' . number_format($rate, 2) . '"); window.location.href = "mealrate.php";</script>';
                    exit();
                } else {
                    echo '<script type="text/javascript"> alert("Update Error: ' . $result . '");</script>';
                }
            } else {
                $query = "INSERT INTO mealrate (rate, note) VALUES (" . $rate . ", '" . $note . "')";
                $result = $db->update($query);
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Meal Rate Added Successfully to PKR ' . number_format($rate, 2) . '"); window.location.href = "mealrate.php";</script>';
                    exit();
                } else {
                    echo '<script type="text/javascript"> alert("Insert Error: ' . $result . '");</script>';
                }
            }
            mysqli_free_result($checkResult);
        }
    } else {
        $result = $db->getData("SELECT rate, note FROM mealrate LIMIT 1");
        
        if (is_string($result)) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        } else {
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $GLOBALS['rate'] = $row['rate'];
                $GLOBALS['note'] = $row['note'];
            } else {
                $GLOBALS['rate'] = "";
                $GLOBALS['note'] = "";
            }
            mysqli_free_result($result);
        }
    }
    $db->close();
}
?>

<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="fa fa-hand-o-right"></i> Meal Rate Settings</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Meal Rate Configuration
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="mealrate" action="mealrate.php" method="post">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Meal Rate (per meal) <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                    <input type="number" step="0.01" min="0" placeholder="Meal Rate" class="form-control" value="<?php echo htmlspecialchars($GLOBALS['rate']); ?>" name="rate" required>
                                                    <span class="input-group-addon">PKR</span>
                                                </div>
                                                <small class="text-muted">Enter the cost per meal in Pakistani Rupees (e.g., 50.00)</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Note / Description</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info-circle"></i></span>
                                                    <textarea rows="2" placeholder="Enter any notes about the meal rate" class="form-control" name="note"><?php echo htmlspecialchars($GLOBALS['note']); ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Current Status</label>
                                                <div class="well well-sm text-center" style="margin-bottom: 0;">
                                                    <?php if (!empty($GLOBALS['rate']) && $GLOBALS['rate'] > 0): ?>
                                                        <strong class="text-success">
                                                            <i class="fa fa-check-circle"></i> 
                                                            Current Meal Rate: PKR <?php echo number_format($GLOBALS['rate'], 2); ?> per meal
                                                        </strong>
                                                    <?php else: ?>
                                                        <strong class="text-warning">
                                                            <i class="fa fa-warning"></i> 
                                                            No meal rate configured yet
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
                                                    <?php echo (!empty($GLOBALS['rate']) && $GLOBALS['rate'] > 0) ? 'Update Rate' : 'Save Rate'; ?>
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
                        <li>This meal rate will be used to calculate the total meal cost for students in Pakistani Rupees (PKR).</li>
                        <li>The rate is applied per meal (breakfast, lunch, dinner).</li>
                        <li>Update this rate whenever there are changes in meal pricing.</li>
                        <?php if (!empty($GLOBALS['rate']) && $GLOBALS['rate'] > 0): ?>
                            <li><strong>Example:</strong> If a student takes 30 meals in a month, the total cost = 30 × PKR <?php echo number_format($GLOBALS['rate'], 2); ?> = PKR <?php echo number_format(30 * $GLOBALS['rate'], 2); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('./../../footer.php'); ?>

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