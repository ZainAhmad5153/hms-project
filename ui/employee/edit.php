<?php
$GLOBALS['title'] = "Employee-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/fileUploader.php');
require('./../../inc/handyCam.php');
$GLOBALS['empId'] = '';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("empIdFor", $_GET['id']);
    $GLOBALS['empId'] = $ses->Get("empIdFor");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_GET['wtd'] === "edit") {
        if ($msg == "true") {
            $data = array();
            $result = $db->getData("SELECT * FROM employee WHERE empId='" . $GLOBALS["empId"] . "' AND isActive='Y'");
            
            if ($result && !is_string($result) && !is_bool($result)) {
                $handyCam = new \handyCam\handyCam();
                $data = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    array_push($data, $row['name']);
                    array_push($data, $row['cellNo']);
                    array_push($data, $row['empType']);
                    array_push($data, $row['designation']);
                    array_push($data, $row['gender']);
                    array_push($data, $handyCam->getAppDate($row['dob']));
                    array_push($data, $handyCam->getAppDate($row['doj']));
                    array_push($data, $row['blockNo']);
                    array_push($data, $row['salary']);
                    array_push($data, $row['address']);
                }
                formRender($data);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch employee data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="view.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="view.php";</script>';
        }
    } elseif ($_GET['wtd'] === "delete") {
        if ($msg == "true") {
            $data = array(
                'isActive' => 'N'
            );
            $result = $db->updateData("employee", "empId", $GLOBALS['empId'], $data);
            
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Employee Deleted Successfully.");
                                window.location.href = "view.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");
                                window.location.href = "view.php";
                        </script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");
                                window.location.href = "view.php";
                        </script>';
        }
    } else {
        header("location: view.php");
        exit();
    }
} elseif (isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();

            $empIdFor = $ses->Get("empIdFor");
            
            if (empty($empIdFor)) {
                echo '<script type="text/javascript"> alert("Invalid employee record. Please try again.");window.location="view.php";</script>';
                exit();
            }
            
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") {
                $flup = new fileUploader\fileUploader();
                $perPhoto = $flup->upload("/hms/files/photos/", $_FILES['perPhoto'], $empIdFor);
                
                $sal = floatval($_POST['salary']);
                $handyCam = new \handyCam\handyCam();
                $dob = $handyCam->parseAppDate($_POST['dob']);
                $doj = $handyCam->parseAppDate($_POST['doj']);
                
                $data = array(
                    'name' => $_POST['name'],
                    'empType' => $_POST['empType'],
                    'designation' => $_POST['designation'],
                    'cellNo' => $_POST['cellNo'],
                    'gender' => $_POST['gender'],
                    'dob' => $dob,
                    'doj' => $doj,
                    'address' => $_POST['presentAddress'],
                    'blockNo' => $_POST['blockNo'],
                    'salary' => $sal,
                    'isActive' => 'Y'
                );
                
                if (strpos($perPhoto, 'Error:') === false && !empty($perPhoto)) {
                    $data['perPhoto'] = $perPhoto;
                }
                
                $result = $db->updateData("employee", "empId", $empIdFor, $data);
                
                if ($result === "true") {
                    // Only update password if it's provided
                    if (!empty($_POST['password'])) {
                        $userPass = md5("hms2015" . $_POST['password']);
                        $userData = array(
                            'password' => $userPass
                        );
                        $result = $db->updateData("users", "loginId", $empIdFor, $userData);
                        
                        if ($result === "true") {
                            echo '<script type="text/javascript"> alert("Employee Info Updated Successfully.");
                                window.location.href = "view.php";
                            </script>';
                        } else {
                            echo '<script type="text/javascript"> alert("Employee info updated but password could not be updated.");
                                window.location.href = "view.php";
                            </script>';
                        }
                    } else {
                        echo '<script type="text/javascript"> alert("Employee Info Updated Successfully.");
                                window.location.href = "view.php";
                        </script>';
                    }
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");
                                window.location.href = "view.php";
                        </script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");
                                window.location.href = "view.php";
                        </script>';
            }
        }
    }
} else {
    header("location: view.php");
    exit();
}

function formRender($data)
{
    // Ensure data array has all required elements
    for ($i = 0; $i <= 9; $i++) {
        if (!isset($data[$i])) {
            $data[$i] = '';
        }
    }
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Employee</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Update Employee Information
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="employee" action="edit.php?update=1" onsubmit="return checkForm(this);" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <!-- First Row - Full Name -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="text" placeholder="Full Name" class="form-control" name="name" value="<?php echo htmlspecialchars($data[0]); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Second Row - Cell No, Employee Type, Designation -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Cell No (As Login Id)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-mobile-phone"></i></span>
                                                <input type="text" placeholder="Mobile No" class="form-control" name="cellNo" value="<?php echo htmlspecialchars($data[1]); ?>" required>
                                            </div>
                                            <small class="text-muted">Used as login ID</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Employee Type</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-tag"></i></span>
                                                <input type="text" placeholder="Employee Type (e.g., Full Time, Part Time)" class="form-control" name="empType" value="<?php echo htmlspecialchars($data[2]); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Designation</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-briefcase"></i></span>
                                                <input type="text" placeholder="Designation" class="form-control" name="designation" value="<?php echo htmlspecialchars($data[3]); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Third Row - Gender, Date of Birth, Join Date -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Gender</label>
                                            <select class="form-control" name="gender" required>
                                                <option value="Male" <?php echo ($data[4] == "Male") ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($data[4] == "Female") ? 'selected' : ''; ?>>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Date Of Birth</label>
                                            <div class="input-group date">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                <input type="text" placeholder="Date Of Birth" class="form-control datepicker" name="dob" value="<?php echo htmlspecialchars($data[5]); ?>" required data-date-format="dd/mm/yyyy">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Join Date</label>
                                            <div class="input-group date">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                <input type="text" placeholder="Join Date" class="form-control datepicker" name="doj" value="<?php echo htmlspecialchars($data[6]); ?>" required data-date-format="dd/mm/yyyy">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Fourth Row - Block No, Salary, Photo -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Block No</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-building"></i></span>
                                                <input type="text" placeholder="Block No" class="form-control" name="blockNo" value="<?php echo htmlspecialchars($data[7]); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Salary</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" placeholder="Salary" class="form-control" name="salary" value="<?php echo htmlspecialchars($data[8]); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Photo</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control" name="perPhoto">
                                            </div>
                                            <small class="text-muted">Leave blank to keep current photo</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Fifth Row - Address -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-road"></i></span>
                                                <textarea rows="3" placeholder="Address" class="form-control" name="presentAddress" required><?php echo htmlspecialchars($data[9]); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Sixth Row - Password and Confirm Password -->
                                <div class="row">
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
                                                <input type="password" id="rePassword" placeholder="Confirm new password" class="form-control" name="rePassword">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Error Message -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label id="lblmsg" class="text-danger"></label>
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

<script type="text/javascript">
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });
    });
    
    function checkForm(form) {
        var password = document.getElementById("password");
        var confirm_password = document.getElementById("rePassword");
        
        // Only validate if password field is not empty (user is changing password)
        if (password.value != "") {
            if (password.value != confirm_password.value) {
                $("#lblmsg").text("**Passwords Don't Match");
                $("#lblmsg").addClass("text-danger");
                return false;
            }
            
            if (password.value.length < 4) {
                $("#lblmsg").text("**Password must be at least 4 characters");
                $("#lblmsg").addClass("text-danger");
                return false;
            }
        }
        
        // Validate salary
        var salary = parseFloat(form.salary.value);
        if (isNaN(salary) || salary <= 0) {
            $("#lblmsg").text("**Please enter a valid salary amount");
            $("#lblmsg").addClass("text-danger");
            return false;
        }
        
        $("#lblmsg").text("");
        return true;
    }
</script>
<?php } ?>