<?php
$GLOBALS['title']="Notice-HMS";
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
        $serialFor = $ses->Get("serial");
        
        if(empty($serialFor)) {
            echo '<script> alert("Invalid notice record!"); window.location="create.php";</script>';
            exit();
        }
        
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        
        if ($msg == "true") {
            $data = array(
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'createdDate' => date("Y-m-d H:i:s")
            );

            $result = $db->updateData("notice", "serial", $serialFor, $data);
            
            if ($result === "true") {
                echo '<script> alert("Notice Updated Successfully."); window.location="create.php";</script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Update failed";
                echo '<script> alert("Error: ' . addslashes($errorMsg) . '"); window.location="create.php";</script>';
            }
        } else {
            echo '<script> alert("Database connection error!"); window.location="create.php";</script>';
        }
    }
    exit();
}

// Handle Edit and Delete
if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses->Set("serial", $_GET['id']);
    $GLOBALS['serial'] = $ses->Get("serial");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    // Handle Delete
    if($_GET['wtd'] === "delete")
    {
        if ($msg == "true") {
            $result = $db->delete("DELETE FROM notice WHERE serial='" . $GLOBALS['serial'] . "'");
            
            if($result === "true") {
                echo '<script> alert("Notice Deleted Successfully."); window.location="create.php";</script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete failed";
                echo '<script> alert("Error: ' . addslashes($errorMsg) . '"); window.location="create.php";</script>';
            }
        } else {
            echo '<script> alert("Database connection error!"); window.location="create.php";</script>';
        }
        exit();
    }
    
    // Handle Edit
    if($_GET['wtd'] === "edit")
    {
        if ($msg == "true") {
            $result = $db->getData("SELECT * FROM notice WHERE serial='" . $GLOBALS["serial"] . "'");
            
            if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                
                $title = isset($row['title']) ? $row['title'] : '';
                $description = isset($row['description']) ? $row['description'] : '';
                
                formRender($title, $description);
            } else {
                echo '<script> alert("Notice record not found!"); window.location="create.php";</script>';
            }
        } else {
            echo '<script> alert("Database connection error!"); window.location="create.php";</script>';
        }
        exit();
    }
}

header("location: create.php");
exit();

function formRender($title, $desc)
{ 
    ?>
    <?php include('./../../master.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    <i class="fa fa-hand-o-right"></i> Update Notice
                    <a href="create.php" class="btn btn-primary pull-right">
                        <i class="fa fa-arrow-left"></i> Back to Notices
                    </a>
                </h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-edit fa-fw"></i> Edit Notice Information
                    </div>
                    <div class="panel-body">
                        <form name="notice" action="noticeaction.php?update=1" method="post">
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <label>Notice Title <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-info-circle"></i></span>
                                            <input type="text" placeholder="Notice Title" class="form-control" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <label>Description <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-align-left"></i></span>
                                            <textarea rows="6" placeholder="Notice Description" class="form-control" name="description" required><?php echo htmlspecialchars($desc); ?></textarea>
                                        </div>
                                        <small class="text-muted">You can use multiple lines for detailed description.</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-8">
                                    <hr>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success" name="btnUpdate">
                                            <i class="fa fa-check"></i> Update Notice
                                        </button>
                                        <a href="create.php" class="btn btn-default">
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
    
    <script type="text/javascript">
        $(document).ready(function() {
            // Add any JavaScript initialization here if needed
            console.log("Notice edit form loaded");
        });
    </script>
<?php } ?>