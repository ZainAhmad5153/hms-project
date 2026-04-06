<?php
$GLOBALS['title'] = "Profile-HMS";
$page_name = "DashBoard";
require('./../../inc/sessionManager.php');
require('./../../inc/handyCam.php');
require('./../../inc/dbPlayer.php');
$base_url = "http://localhost/hms/";
$ses = new \sessionManager\sessionManager();

$ses->start();

$loginId = $ses->Get("userIdLoged");
$loginGrp = $ses->Get("userGroupId");
if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} elseif ($ses->Get("userGroupId") == "UG003") {
    header('Location: ' . $base_url . 'edashboard.php');
    exit();
} else {
    $name = $ses->Get("name");
    $userIdf = $ses->Get("userIdLoged");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") { // Fixed: Changed = to ==
        $data = array();
        $result = $db->getData("SELECT * FROM studentinfo WHERE userId='" . $userIdf . "'");
        $handyCam = new \handyCam\handyCam();

        // Fixed: Proper result checking
        if ($result && !is_string($result) && !is_bool($result)) {
            while ($row = mysqli_fetch_assoc($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_assoc
                array_push($data, $row['name']);
                array_push($data, $row['studentId']);
                array_push($data, $row['cellNo']);
                array_push($data, $row['email']);
                array_push($data, $row['nameOfInst']);
                array_push($data, $row['program']);
                array_push($data, $row['batchNo']);
                array_push($data, $row['gender']);
                array_push($data, $handyCam->getAppDate($row['dob']));
                array_push($data, $row['bloodGroup']);
                array_push($data, $row['nationality']);
                array_push($data, $row['nationalId']);
                array_push($data, $row['passportNo']);
                array_push($data, $row['fatherName']);
                array_push($data, $row['fatherCellNo']);
                array_push($data, $row['motherName']);
                array_push($data, $row['motherCellNo']);
                array_push($data, $row['localGuardian']);
                array_push($data, $row['localGuardianCell']);
                array_push($data, $row['presentAddress']);
                array_push($data, $row['parmanentAddress']);
                array_push($data, $row['perPhoto']);
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        } else {
            echo '<script type="text/javascript"> alert("No profile data found");</script>';
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }
}

if ($loginGrp === "UG004") {
    include('./../../smater.php');
} elseif ($loginGrp === "UG003") {
    include('./../../emaster.php');
} else {
    include('./../../master.php');
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Profile<i class="fa fa-hand-o-left"></i></h1>
        </div>
    </div>
    <div class="panel panel-info">
        <div class="panel-heading">
            <i class="fa fa-info-circle fa-fw"></i>User Information
        </div>
        <div class="panel-body">
            <?php if (!empty($data)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4 text-center">
                        <?php 
                        $photoPath = './../../files/photos/' . (isset($data[21]) ? $data[21] : 'default.png');
                        if (!file_exists($photoPath)) {
                            $photoPath = './../../dist/images/default-avatar.png';
                        }
                        ?>
                        <img src="<?php echo $photoPath; ?>" alt="Avatar" height="220px" class="img-responsive img-rounded proimg" style="margin: 0 auto;">
                    </div>
                    <div class="col-lg-4"></div>
                </div>
            </div>
            <hr />
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Name:</label>
                            <span class="form-control-static"><?php echo isset($data[0]) ? htmlspecialchars($data[0]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Student Id:</label>
                            <span class="form-control-static"><?php echo isset($data[1]) ? htmlspecialchars($data[1]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Cell NO:</label>
                            <span class="form-control-static"><?php echo isset($data[2]) ? htmlspecialchars($data[2]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Email:</label>
                            <span class="form-control-static"><?php echo isset($data[3]) ? htmlspecialchars($data[3]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Institute:</label>
                            <span class="form-control-static"><?php echo isset($data[4]) ? htmlspecialchars($data[4]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Program:</label>
                            <span class="form-control-static"><?php echo isset($data[5]) ? htmlspecialchars($data[5]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Batch:</label>
                            <span class="form-control-static"><?php echo isset($data[6]) ? htmlspecialchars($data[6]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Gender:</label>
                            <span class="form-control-static"><?php echo isset($data[7]) ? htmlspecialchars($data[7]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Birth Date:</label>
                            <span class="form-control-static"><?php echo isset($data[8]) ? htmlspecialchars($data[8]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Blood Group:</label>
                            <span class="form-control-static"><?php echo isset($data[9]) ? htmlspecialchars($data[9]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Nationality:</label>
                            <span class="form-control-static"><?php echo isset($data[10]) ? htmlspecialchars($data[10]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>National Id:</label>
                            <span class="form-control-static"><?php echo isset($data[11]) ? htmlspecialchars($data[11]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Passport No:</label>
                            <span class="form-control-static"><?php echo isset($data[12]) ? htmlspecialchars($data[12]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Father Name:</label>
                            <span class="form-control-static"><?php echo isset($data[13]) ? htmlspecialchars($data[13]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>F.Cell NO:</label>
                            <span class="form-control-static"><?php echo isset($data[14]) ? htmlspecialchars($data[14]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Mother Name:</label>
                            <span class="form-control-static"><?php echo isset($data[15]) ? htmlspecialchars($data[15]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>M. Cell NO:</label>
                            <span class="form-control-static"><?php echo isset($data[16]) ? htmlspecialchars($data[16]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Local Guardian:</label>
                            <span class="form-control-static"><?php echo isset($data[17]) ? htmlspecialchars($data[17]) : 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>L.G Cell NO:</label>
                            <span class="form-control-static"><?php echo isset($data[18]) ? htmlspecialchars($data[18]) : 'N/A'; ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Present Address:</label>
                            <div class="form-control-static"><?php echo isset($data[19]) ? htmlspecialchars($data[19]) : 'N/A'; ?></div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Permanent Address:</label>
                            <div class="form-control-static"><?php echo isset($data[20]) ? htmlspecialchars($data[20]) : 'N/A'; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-warning text-center">
                        <h4>No Profile Data Found!</h4>
                        <p>Please complete your profile information.</p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="panel-footer">
            <!-- Footer content if needed -->
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>