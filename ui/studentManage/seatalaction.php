<?php

$GLOBALS['title'] = "Seat-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
$GLOBALS['userId'] = '';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("userIdFor", $_GET['id']);
    $GLOBALS['userId'] = $ses->Get("userIdFor");

    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_GET['wtd'] === "edit") {
        if ($msg == "true") { // Fixed: Changed = to ==
            // Load blocks list
            $result = $db->getData("SELECT blockId, blockNo FROM blocks WHERE isActive='Y' ORDER BY blockNo");
            $GLOBALS['output2'] = '';
            
            if ($result && !is_string($result) && !is_bool($result)) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $GLOBALS['output2'] .= '<option value="' . $row['blockNo'] . '">' . htmlspecialchars($row['blockNo']) . '</option>';
                }
            }
            
            // Load rooms list
            $result = $db->getData("SELECT roomId, roomNo FROM rooms WHERE isActive='Y' ORDER BY roomNo");
            $GLOBALS['output3'] = '';
            
            if ($result && !is_string($result) && !is_bool($result)) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $GLOBALS['output3'] .= '<option value="' . $row['roomNo'] . '">' . htmlspecialchars($row['roomNo']) . '</option>';
                }
            }
            
            // Get current seat allocation data
            $result = $db->getData("SELECT * FROM seataloc WHERE userId='" . $GLOBALS['userId'] . "'");
            
            if ($result && !is_string($result) && !is_bool($result)) {
                $data = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    array_push($data, $row['blockNo']);
                    array_push($data, $row['roomNo']);
                    array_push($data, $row['monthlyRent']);
                }
                
                // Get student name
                $studentResult = $db->getData("SELECT name FROM studentinfo WHERE userId='" . $GLOBALS['userId'] . "'");
                $studentName = "";
                if ($studentResult && !is_string($studentResult) && !is_bool($studentResult)) {
                    $studentRow = mysqli_fetch_assoc($studentResult);
                    $studentName = $studentRow['name'];
                }
                
                formRender($data, $studentName);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch seat data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="seatalocation.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="seatalocation.php";</script>';
        }
    } elseif ($_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $result = $db->delete("DELETE FROM seataloc WHERE userId='" . $GLOBALS['userId'] . "'");
            
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Record Deleted Successfully.");
                                window.location.href = "seatalocation.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="seatalocation.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="seatalocation.php";</script>';
        }
    } else {
        header("location: seatalocation.php");
        exit();
    }
} elseif (isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();

            $userIdFor = $ses->Get("userIdFor");
            
            if (empty($userIdFor)) {
                echo '<script type="text/javascript"> alert("Invalid user. Please try again.");window.location="seatalocation.php";</script>';
                exit();
            }
            
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") { // Fixed: Changed = to ==
                $data = array(
                    'blockNo' => $_POST['blockNo'],
                    'roomNo' => $_POST['roomNo'],
                    'monthlyRent' => floatval($_POST['mrent'])
                );
                
                $result = $db->updateData("seataloc", "userId", $userIdFor, $data);
                
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Seat Allocation Updated Successfully.");
                                window.location.href = "seatalocation.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="seatalocation.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="seatalocation.php";</script>';
            }
        }
    }
} else {
    header("location: seatalocation.php");
    exit();
}

function formRender($data, $studentName = "")
{
    $blockNo = isset($data[0]) ? $data[0] : '';
    $roomNo = isset($data[1]) ? $data[1] : '';
    $monthlyRent = isset($data[2]) ? $data[2] : '';
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Seat</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Update Student Seat Allocation
                    <?php if ($studentName): ?>
                    [<?php echo htmlspecialchars($studentName); ?>]
                    <?php endif; ?>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="seat" action="seatalaction.php?update=1" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <!-- Student Name (Read Only) -->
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
                                
                                <!-- First Row - Block No and Room No -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Block No</label>
                                            <select class="form-control" name="blockNo" required>
                                                <option value="<?php echo $blockNo; ?>" selected><?php echo htmlspecialchars($blockNo); ?></option>
                                                <?php echo $GLOBALS['output2']; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Room No</label>
                                            <select class="form-control" name="roomNo" required>
                                                <option value="<?php echo $roomNo; ?>" selected><?php echo htmlspecialchars($roomNo); ?></option>
                                                <?php echo $GLOBALS['output3']; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Second Row - Monthly Rent -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Monthly Rent</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" placeholder="Monthly Rent" class="form-control" name="mrent" value="<?php echo htmlspecialchars($monthlyRent); ?>" required>
                                            </div>
                                            <small class="text-muted">Enter monthly rent amount in BDT</small>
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