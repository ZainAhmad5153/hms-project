<?php

$GLOBALS['title'] = "User-HMS";
$base_url = "http://localhost/hms/";
$GLOBALS['output'] = '';
$GLOBALS['isData'] = "0";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name = $ses->Get("name");
if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    $name = $ses->Get("loginId");
    $msg = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnSave"])) {
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();
            
            if ($msg == "true") {
                // Check if user already exists
                $checkResult = $db->getData("SELECT * FROM users WHERE loginId='" . $_POST['loginId'] . "'");
                if ($checkResult && !is_string($checkResult) && !is_bool($checkResult) && mysqli_num_rows($checkResult) > 0) {
                    echo '<script type="text/javascript"> alert("User with this Login ID already exists!");</script>';
                } else {
                    // Get auto ID with proper error handling
                    $userIds = $db->getAutoId("U");
                    
                    // Check if getAutoId returned a valid result
                    if ($userIds && !is_string($userIds) && !is_bool($userIds) && is_array($userIds) && count($userIds) >= 2) {
                        $userPass = md5("hms2015" . $_POST['password']);
                        $data = array(
                            'userId' => $userIds[1],
                            'userGroupId' => "UG001",
                            'name' => $_POST['name'],
                            'loginId' => $_POST['loginId'],
                            'password' => $userPass,
                            'verifyCode' => "vhms2115",
                            'expireDate' => "2115-01-04",
                            'isVerifed' => 'Y'
                        );
                        $result = $db->insertData("users", $data);
                        
                        if (is_numeric($result) && $result > 0) {
                            // Update auto_id table
                            $id = intval($userIds[0]) + 1;
                            $query = "UPDATE auto_id SET number=" . $id . " WHERE prefix='U'";
                            $updateResult = $db->update($query);
                            
                            echo '<script type="text/javascript"> alert("System User Added Successfully.");window.location="adduser.php";</script>';
                            getData();
                        } else {
                            $errorMsg = is_string($result) ? $result : "Failed to insert user";
                            echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
                        }
                    } else {
                        // Handle error from getAutoId
                        $errorMsg = is_string($userIds) ? $userIds : "Failed to generate user ID";
                        echo '<script type="text/javascript"> alert("Error generating User ID: ' . $errorMsg . '");</script>';
                    }
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
            }
        }
    } else {
        getData();
    }
}

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $result = $db->getData("SELECT * FROM users WHERE userGroupId='UG001' AND isVerifed='Y' ORDER BY name");
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            // Start building the table with proper HTML tags
            $GLOBALS['output'] .= '<div class="table-responsive">';
            $GLOBALS['output'] .= '<table id="userList" class="table table-striped table-bordered table-hover">';
            $GLOBALS['output'] .= '<thead>';
            $GLOBALS['output'] .= '<tr>';
            $GLOBALS['output'] .= '<th>Login ID</th>';
            $GLOBALS['output'] .= '<th>Name</th>';
            $GLOBALS['output'] .= '<th>Action</th>';
            $GLOBALS['output'] .= '</tr>';
            $GLOBALS['output'] .= '</thead>';
            $GLOBALS['output'] .= '<tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData'] = "1";
                
                // Start a new row
                $GLOBALS['output'] .= '<tr>';
                
                // Login ID column
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['loginId']) . '</td>';
                
                // Name column
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                
                // Action column with Edit and Delete buttons
                $GLOBALS['output'] .= '<td>
                                        <div class="btn-group">
                                            <a title="Edit" class="btn btn-success btn-sm" href="useraction.php?id=' . $row['loginId'] . '&wtd=edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>&nbsp;
                                            <a title="Delete" class="btn btn-danger btn-sm" href="useraction.php?id=' . $row['loginId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this user?\');">
                                                <i class="fa fa-trash-o"></i> Delete
                                            </a>
                                        </div>
                                        </td>';
                
                // End the row
                $GLOBALS['output'] .= '</tr>';
            }
            
            // Close the table
            $GLOBALS['output'] .= '</tbody>';
            $GLOBALS['output'] .= '</table>';
            $GLOBALS['output'] .= '</div>';
            
            if ($rowCount == 0) {
                $GLOBALS['isData'] = "0";
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData'] = "0";
        } else {
            echo '<script type="text/javascript"> alert("No users found or query error");</script>';
            $GLOBALS['isData'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData'] = "0";
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>System Admin Users</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Admin User Information
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="fees" action="adduser.php" onsubmit="return checkForm(this);" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <!-- First Row - Login Id and Name -->
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Login Id</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                <input type="email" placeholder="Login Id (Email)" class="form-control" name="loginId" required>
                                            </div>
                                            <small class="text-muted">Use email address as login ID</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-leaf"></i></span>
                                                <input type="text" placeholder="Full Name" class="form-control" name="name" required>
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
                                                <input type="password" id="password" placeholder="Password" class="form-control" name="password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Confirm Password</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-key"></i></span>
                                                <input type="password" id="rePassword" placeholder="Confirm Password" class="form-control" name="rePassword" required>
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
                                
                                <!-- Save Button Row -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-5"></div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                                    <i class="fa fa-check"></i> Save
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-5"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- User List Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Users Found!!!</h3>";
                                echo "<p class='text-center'>Click Save to add new system admin users.</p>";
                            }
                            ?>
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
        // Check if DataTable exists and if the table exists
        if ($.fn.DataTable && $('#userList').length > 0) {
            $('#userList').DataTable({
                "pageLength": 10,
                "order": [[1, "asc"]], // Order by Name column
                "language": {
                    "emptyTable": "No users found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                },
                "columnDefs": [
                    {
                        "targets": [2], // Actions column
                        "orderable": false // Disable sorting on actions column
                    }
                ]
            });
        }
    });

    function checkForm(form) {
        var password = document.getElementById("password");
        var confirm_password = document.getElementById("rePassword");
        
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