<?php

$GLOBALS['title'] = "Deposit-HMS";
$base_url = "http://localhost/hms/";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
$GLOBALS['serial'] = '';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("serialFor", $_GET['id']);
    $GLOBALS['serial'] = $ses->Get("serialFor");

    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_GET['wtd'] === "edit") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $data = array();
            $result = $db->getData("SELECT * FROM deposit WHERE serial='" . $GLOBALS['serial'] . "'");
            
            // Fixed: Proper result checking
            if ($result && !is_string($result) && !is_bool($result)) {
                $data = array();
                while ($row = mysqli_fetch_assoc($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_assoc
                    array_push($data, $row['userId']);
                    array_push($data, $row['amount']);
                }
                formRender($data);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch deposit data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="deposit.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="deposit.php";</script>';
        }
    } elseif ($_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $result = $db->delete("DELETE FROM deposit WHERE serial='" . $GLOBALS['serial'] . "'");
            
            // Fixed: Proper result checking
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Deposit Deleted Successfully.");
                                window.location.href = "deposit.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="deposit.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="deposit.php";</script>';
        }
    } else {
        header("location: deposit.php");
        exit();
    }
} elseif (isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();

            $serialFor = $ses->Get("serialFor");
            
            // Check if serial exists
            if (empty($serialFor)) {
                echo '<script type="text/javascript"> alert("Invalid deposit record. Please try again.");window.location="deposit.php";</script>';
                exit();
            }
            
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") { // Fixed: Changed = to ==
                // Validate amount
                $amount = floatval($_POST['amount']);
                if ($amount <= 0) {
                    echo '<script type="text/javascript"> alert("Please enter a valid amount greater than 0.");window.location="deposit.php";</script>';
                    exit();
                }
                
                $data = array(
                    'amount' => $amount,
                    'depositDate' => date("Y-m-d")
                );

                $result = $db->updateData("deposit", "serial", $serialFor, $data);
                
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Deposit Updated Successfully.");
                                window.location.href = "deposit.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");
                            window.location.href = "deposit.php";
                        </script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");
                        window.location.href = "deposit.php";
                    </script>';
            }
        }
    }
} else {
    header("location: deposit.php");
    exit();
}

function formRender($data)
{
    // Get student name from userId
    $studentName = "";
    if (isset($data[0]) && !empty($data[0])) {
        $db = new \dbPlayer\dbPlayer();
        $db->open();
        $result = $db->getData("SELECT name FROM studentinfo WHERE userId='" . $data[0] . "'");
        if ($result && !is_string($result) && !is_bool($result)) {
            $row = mysqli_fetch_assoc($result);
            $studentName = $row['name'];
        }
    }
    
    $amount = isset($data[1]) ? $data[1] : 0;
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Deposit</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Meal Deposit Update 
                    <?php if ($studentName): ?>
                    [<?php echo htmlspecialchars($studentName); ?>]
                    <?php endif; ?>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="deposit" action="depositaction.php?update=1" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <!-- Student Name Display (Read Only) -->
                                <?php if ($studentName): ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Student Name</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($studentName); ?>" readonly disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Amount Field -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" placeholder="Amount" class="form-control" name="amount" value="<?php echo htmlspecialchars($amount); ?>" required>
                                            </div>
                                            <small class="text-muted">Enter deposit amount in BDT</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Update Button -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-5"></div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-block" name="btnUpdate">
                                                    <i class="fa fa-check"></i> Update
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
</div>

<?php include('./../../footer.php'); ?>
<?php } ?>