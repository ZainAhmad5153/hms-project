<?php

$GLOBALS['title'] = "User-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
$GLOBALS['loginId'] = '';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("loginIdFor", $_GET['id']);
    $GLOBALS['loginIdFor'] = $ses->Get("loginIdFor");

    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($_GET['wtd'] === "edit") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $data = array();
            $result = $db->getData("SELECT * FROM users WHERE loginId='" . $GLOBALS['loginIdFor'] . "'");
            
            // Fixed: Proper result checking
            if ($result && !is_string($result) && !is_bool($result)) {
                $data = array();
                while ($row = mysqli_fetch_assoc($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_assoc
                    array_push($data, $row['loginId']);
                    array_push($data, $row['name']);
                    array_push($data, $row['password']);
                }
                formRender($data[0], $data[1], $data[2]);
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to fetch user data";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="adduser.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="adduser.php";</script>';
        }
    } elseif ($_GET['wtd'] === "delete") {
        if ($msg == "true") { // Fixed: Changed = to ==
            $result = $db->delete("DELETE FROM users WHERE loginId='" . $GLOBALS['loginIdFor'] . "'");
            
            // Fixed: Proper result checking
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("User Deleted Successfully.");
                                window.location.href = "adduser.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="adduser.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="adduser.php";</script>';
        }
    } else {
        header("location: adduser.php");
        exit();
    }
} elseif (isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses = new \sessionManager\sessionManager();
            $ses->start();

            $loginIdFor = $ses->Get("loginIdFor");
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") { // Fixed: Changed = to ==
                // Only update password if it's provided and not empty
                if (!empty($_POST['password'])) {
                    $userPass = md5("hms2015" . $_POST['password']);
                    $data = array(
                        'name' => $_POST['name'],
                        'loginId' => $_POST['loginId'],
                        'password' => $userPass,
                    );
                } else {
                    // Update without changing password
                    $data = array(
                        'name' => $_POST['name'],
                        'loginId' => $_POST['loginId'],
                    );
                }

                $result = $db->updateData("users", "loginId", $loginIdFor, $data);
                
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("User Info Updated Successfully.");
                                window.location.href = "adduser.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="adduser.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="adduser.php";</script>';
            }
        }
    }
} else {
    header("location: adduser.php");
    exit();
}

function formRender($loginId, $name, $pass)
{
    // Decode the password if it's MD5 (just show placeholder)
    $passwordPlaceholder = "********";
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update User Info</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>System Admin User Information
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="fees" action="useraction.php?update=1" onsubmit="return checkForm(this);" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <!-- First Row - Login Id and Name -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Login Id</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="email" placeholder="Login Id (Email)" class="form-control" name="loginId" value="<?php echo htmlspecialchars($loginId); ?>" required>
                                            </div>
                                            <small class="text-muted">Use email address as login ID</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                <input type="text" placeholder="Full Name" class="form-control" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Second Row - Password and Confirm Password -->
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
                                
                                <!-- Error Message Row -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label id="lblmsg" class="text-danger"></label>
                                    </div>
                                </div>
                                
                                <!-- Update Button Row -->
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
    function checkForm(form) {
        var password = document.getElementById("password");
        var confirm_password = document.getElementById("rePassword");
        
        // Only validate if password field is not empty (user is changing password)
        if (password.value != "") {
            // Check if passwords match
            if (password.value != confirm_password.value) {
                $("#lblmsg").text("**Passwords Don't Match");
                $("#lblmsg").addClass("text-danger");
                return false;
            }
            
            // Check password length
            if (password.value.length < 4) {
                $("#lblmsg").text("**Password must be at least 4 characters");
                $("#lblmsg").addClass("text-danger");
                return false;
            }
        }
        
        // Check email format for login ID
        var loginId = form.loginId.value;
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(loginId)) {
            $("#lblmsg").text("**Please enter a valid email address as Login ID");
            $("#lblmsg").addClass("text-danger");
            return false;
        }
        
        $("#lblmsg").text("");
        return true;
    }
</script>
<?php } ?>