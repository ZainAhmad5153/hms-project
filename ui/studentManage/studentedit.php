<?php
$GLOBALS['title'] = "Student-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');
require('./../../inc/fileUploader.php');
$GLOBALS['userId'] = '';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $handyCam = new \handyCam\handyCam();
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("userIdFor", $_GET['id']);
    $GLOBALS['userId'] = $ses->Get("userIdFor");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_GET['wtd'] === "edit") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $data = array();
            $result = $db->getData("SELECT * FROM studentinfo WHERE userId='" . $GLOBALS["userId"] . "'"); // Fixed: Changed execDataTable to getData
            
            // Fixed: Proper result checking
            if ($result && !is_string($result) && !is_bool($result)) {
                $data = array();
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
                    array_push($data, $row['motherName']);
                    array_push($data, $row['fatherCellNo']);
                    array_push($data, $row['motherCellNo']);
                    array_push($data, $row['localGuardian']);
                    array_push($data, $row['localGuardianCell']);
                    array_push($data, $row['presentAddress']);
                    array_push($data, $row['parmanentAddress']);
                }
                formRender($data);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch student data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="studentlist.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="studentlist.php";</script>';
        }
    } elseif ($_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $serialFor = $ses->Get("userIdFor");
            $data = array(
                'isActive' => 'N'
            );
            $result = $db->updateData("studentinfo", "userId", $serialFor, $data);
            
            if ($result === "true") {
                $data = array(
                    'isVerifed' => 'N'
                );
                $result = $db->updateData("users", "userId", $serialFor, $data);
                echo '<script type="text/javascript"> alert("Student deleted Successfully.");
                                window.location.href = "studentlist.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="studentlist.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="studentlist.php";</script>';
        }
    } elseif ($_GET['wtd'] === "view") {
        $ses->Set("userIdLoged", $_GET['id']);
        header('location: ' . $base_url . 'ui/usr/profile.php');
        exit();
    } else {
        header("location: studentlist.php");
        exit();
    }
} elseif (isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();
            $serialFor = $ses->Get("userIdFor");
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") { // Fixed: Changed = to ==
                $handyCam = new \handyCam\handyCam();
                $flup = new fileUploader\fileUploader();
                $perPhoto = $flup->upload("/hms/files/photos/", $_FILES['perPhoto'], $serialFor);
                
                $data = array(
                    'name' => $_POST['name'],
                    'studentId' => $_POST['stdId'],
                    'cellNo' => $_POST['cellNo'],
                    'email' => $_POST['email'],
                    'nameOfInst' => $_POST['nameOfInst'],
                    'program' => $_POST['program'],
                    'batchNo' => $_POST['batchNo'],
                    'gender' => $_POST['gender'],
                    'dob' => $handyCam->parseAppDate($_POST['dob']),
                    'bloodGroup' => $_POST['bloodGroup'],
                    'nationality' => $_POST['nationality'],
                    'nationalId' => $_POST['nationalId'],
                    'passportNo' => $_POST['passportNo'],
                    'fatherName' => $_POST['fatherName'],
                    'motherName' => $_POST['motherName'],
                    'fatherCellNo' => $_POST['fatherCellNo'],
                    'motherCellNo' => $_POST['motherCellNo'],
                    'localGuardian' => $_POST['localGuardian'],
                    'localGuardianCell' => $_POST['localGuardianCell'],
                    'presentAddress' => $_POST['presentAddress'],
                    'parmanentAddress' => $_POST['parmanentAddress']
                );
                
                if (strpos($perPhoto, 'Error:') === false && !empty($perPhoto)) {
                    $data['perPhoto'] = $perPhoto;
                }
                
                $result = $db->updateData("studentinfo", "userId", $serialFor, $data);
                
                if ($result === "true") {
                    $userPass = md5("hms2015" . $_POST['password']);
                    $userData = array(
                        'loginId' => $_POST['stdId'],
                        'password' => $userPass
                    );
                    $result = $db->updateData("users", "userId", $serialFor, $userData);
                    echo '<script type="text/javascript"> alert("Student updated Successfully.");
                                window.location.href = "studentlist.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="studentlist.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="studentlist.php";</script>';
            }
        }
    }
} else {
    header("location: studentlist.php");
    exit();
}

function formRender($data)
{
    // Ensure data array has required elements
    for ($i = 0; $i <= 20; $i++) {
        if (!isset($data[$i])) {
            $data[$i] = '';
        }
    }
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Student</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Update Student Information
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="student" action="studentedit.php?update=1" onsubmit="return checkForm(this);" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Full Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                    <input type="text" placeholder="Full Name" class="form-control" name="name" value="<?php echo htmlspecialchars($data[0]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Student Id (As Login Id)</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <input type="text" placeholder="Student Id" class="form-control" name="stdId" value="<?php echo htmlspecialchars($data[1]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Cell No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-mobile-phone"></i></span>
                                                    <input type="text" placeholder="Mobile No" class="form-control" name="cellNo" value="<?php echo htmlspecialchars($data[2]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                                    <input type="email" placeholder="Email" class="form-control" name="email" value="<?php echo htmlspecialchars($data[3]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-key"></i></span>
                                                    <input type="password" id="password" placeholder="Leave blank to keep current password" class="form-control" name="password">
                                                </div>
                                                <small class="text-muted">Leave blank to keep current password</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Confirm Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-key"></i></span>
                                                    <input type="password" id="rePassword" placeholder="Confirm password" class="form-control" name="rePassword">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Photo</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" name="perPhoto">
                                                </div>
                                                <small class="text-muted">Leave blank to keep current photo</small>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Name Of Institute</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-building"></i></span>
                                                    <input type="text" placeholder="Name Of Institute" class="form-control" name="nameOfInst" value="<?php echo htmlspecialchars($data[4]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Program</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-book"></i></span>
                                                    <input type="text" placeholder="Program" class="form-control" name="program" value="<?php echo htmlspecialchars($data[5]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Batch No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                                    <input type="text" placeholder="Batch No" class="form-control" name="batchNo" value="<?php echo htmlspecialchars($data[6]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Gender</label>
                                                <select class="form-control" name="gender" required>
                                                    <option value="Male" <?php echo ($data[7] == "Male") ? 'selected' : ''; ?>>Male</option>
                                                    <option value="Female" <?php echo ($data[7] == "Female") ? 'selected' : ''; ?>>Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Date Of Birth</label>
                                                <div class="input-group date">
                                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                    <input type="text" placeholder="Date Of Birth" class="form-control datepicker" name="dob" value="<?php echo htmlspecialchars($data[8]); ?>" required data-date-format="dd/mm/yyyy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Blood Group</label>
                                                <select class="form-control" name="bloodGroup" required>
                                                    <option value="A(+)" <?php echo ($data[9] == "A(+)") ? 'selected' : ''; ?>>A(+)</option>
                                                    <option value="A(-)" <?php echo ($data[9] == "A(-)") ? 'selected' : ''; ?>>A(-)</option>
                                                    <option value="B(+)" <?php echo ($data[9] == "B(+)") ? 'selected' : ''; ?>>B(+)</option>
                                                    <option value="B(-)" <?php echo ($data[9] == "B(-)") ? 'selected' : ''; ?>>B(-)</option>
                                                    <option value="AB(+)" <?php echo ($data[9] == "AB(+)") ? 'selected' : ''; ?>>AB(+)</option>
                                                    <option value="AB(-)" <?php echo ($data[9] == "AB(-)") ? 'selected' : ''; ?>>AB(-)</option>
                                                    <option value="O(+)" <?php echo ($data[9] == "O(+)") ? 'selected' : ''; ?>>O(+)</option>
                                                    <option value="O(-)" <?php echo ($data[9] == "O(-)") ? 'selected' : ''; ?>>O(-)</option>
                                                    <option value="Unknown" <?php echo ($data[9] == "Unknown" || empty($data[9])) ? 'selected' : ''; ?>>Unknown</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Nationality</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <input type="text" placeholder="Nationality" class="form-control" name="nationality" value="<?php echo htmlspecialchars($data[10]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>National ID</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <input type="text" placeholder="National Id" class="form-control" name="nationalId" value="<?php echo htmlspecialchars($data[11]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Passport No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <input type="text" placeholder="Passport No" class="form-control" name="passportNo" value="<?php echo htmlspecialchars($data[12]); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Father Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                    <input type="text" placeholder="Father Name" class="form-control" name="fatherName" value="<?php echo htmlspecialchars($data[13]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Father Cell No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-mobile-phone"></i></span>
                                                    <input type="text" placeholder="Mobile No" class="form-control" name="fatherCellNo" value="<?php echo htmlspecialchars($data[15]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Mother Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                    <input type="text" placeholder="Mother Name" class="form-control" name="motherName" value="<?php echo htmlspecialchars($data[14]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Mother Cell No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-mobile-phone"></i></span>
                                                    <input type="text" placeholder="Mobile No" class="form-control" name="motherCellNo" value="<?php echo htmlspecialchars($data[16]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Local Guardian</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                    <input type="text" placeholder="Guardian Name" class="form-control" name="localGuardian" value="<?php echo htmlspecialchars($data[17]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Local Guardian Cell No</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-mobile-phone"></i></span>
                                                    <input type="text" placeholder="Mobile No" class="form-control" name="localGuardianCell" value="<?php echo htmlspecialchars($data[18]); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Present Address</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-road"></i></span>
                                                    <textarea rows="3" placeholder="Address" class="form-control" name="presentAddress" required><?php echo htmlspecialchars($data[19]); ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Permanent Address</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-road"></i></span>
                                                    <textarea rows="3" placeholder="Permanent Address" class="form-control" name="parmanentAddress" required><?php echo htmlspecialchars($data[20]); ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <label id="lblmsg" class="text-danger"></label>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-5"></div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success" name="btnUpdate"><i class="fa fa-2x fa-check"></i> Update</button>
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

<script type="text/javascript">
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    
    function checkForm(form) {
        var password = document.getElementById("password");
        var confirm_password = document.getElementById("rePassword");
        
        // Only validate if password field is not empty
        if(password.value != "" && password.value != confirm_password.value) {
            $("#lblmsg").text("**Passwords Don't Match");
            $("#lblmsg").addClass("text-danger");
            return false;
        }
        
        $("#lblmsg").text("");
        return true;
    }
</script>
<?php } ?>