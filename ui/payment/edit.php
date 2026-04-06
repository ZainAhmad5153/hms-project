<?php
$GLOBALS['title']="Payment-HMS";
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
            echo '<script> alert("Invalid payment record!"); window.location="view.php";</script>';
            exit();
        }
        
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        
        if ($msg == "true") {
            $data = array(
                'paymentTo' => $_POST['paymentTo'],
                'amount' => floatval($_POST['amount']),
                'paymentDate' => date("Y-m-d H:i:s"),
                'paymentBy' => $_POST['paymentBy'],
                'description' => $_POST['description']
            );

            $result = $db->updateData("payment", "serial", $serialFor, $data);
            
            if ($result === "true") {
                echo '<script> alert("Payment Updated Successfully."); window.location="view.php";</script>';
            } else {
                echo '<script> alert("Update failed: ' . addslashes($result) . '"); window.location="view.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="view.php";</script>';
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
            $result = $db->delete("DELETE FROM payment WHERE serial='" . $GLOBALS['serial'] . "'");
            
            if($result === "true") {
                echo '<script> alert("Payment Deleted Successfully."); window.location="view.php";</script>';
            } else {
                echo '<script> alert("Delete failed!"); window.location="view.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="view.php";</script>';
        }
        exit();
    }
    
    // Handle Edit
    if($_GET['wtd'] === "edit")
    {
        if ($msg == "true") {
            $result = $db->getData("SELECT * FROM payment WHERE serial='" . $GLOBALS["serial"] . "'");
            
            if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                
                $paymentTo = isset($row['paymentTo']) ? $row['paymentTo'] : '';
                $amount = isset($row['amount']) ? $row['amount'] : 0;
                $paymentBy = isset($row['paymentBy']) ? $row['paymentBy'] : '';
                $description = isset($row['description']) ? $row['description'] : '';
                
                formRender($paymentTo, $amount, $paymentBy, $description);
            } else {
                echo '<script> alert("Payment record not found!"); window.location="view.php";</script>';
            }
        } else {
            echo '<script> alert("Database error!"); window.location="view.php";</script>';
        }
        exit();
    }
}

header("location: view.php");
exit();

function formRender($paymentTo, $amount, $paymentBy, $desc)
{ 
    ?>
    <?php include('./../../master.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    <i class="fa fa-hand-o-right"></i> Update Payment
                    <a href="view.php" class="btn btn-primary pull-right">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-info-circle fa-fw"></i> Hostel Payment Information
                    </div>
                    <div class="panel-body">
                        <form name="payment" action="edit.php?update=1" method="post">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Payment To <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" class="form-control" name="paymentTo" value="<?php echo htmlspecialchars($paymentTo); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Amount <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="amount" value="<?php echo htmlspecialchars($amount); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Payment By <span class="text-danger">*</span></label>
                                            <select class="form-control" name="paymentBy" required>
                                                <option value="Cash" <?php echo ($paymentBy == "Cash") ? 'selected' : ''; ?>>Cash</option>
                                                <option value="Cheque" <?php echo ($paymentBy == "Cheque") ? 'selected' : ''; ?>>Cheque</option>
                                                <option value="Bank Transfer" <?php echo ($paymentBy == "Bank Transfer") ? 'selected' : ''; ?>>Bank Transfer</option>
                                                <option value="Mobile Banking" <?php echo ($paymentBy == "Mobile Banking") ? 'selected' : ''; ?>>Mobile Banking</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                <textarea rows="3" class="form-control" name="description" placeholder="Enter payment description"><?php echo htmlspecialchars($desc); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <hr>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success" name="btnUpdate">
                                            <i class="fa fa-check"></i> Update Payment
                                        </button>
                                        <a href="view.php" class="btn btn-default">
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
<?php } ?>