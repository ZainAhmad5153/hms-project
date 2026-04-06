<?php
$GLOBALS['title']="Block-HMS";
$base_url="http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
$GLOBALS['blockId']='';

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    $ses = new \sessionManager\sessionManager();
    $ses->start();
    $ses->Set("BlockIdlFor", $_GET['id']);
    $GLOBALS['blockId'] = $ses->Get("BlockIdlFor");

    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        if($_GET['wtd'] == "edit") {
            $result = $db->getData("SELECT * FROM blocks WHERE blockId='" . $GLOBALS['blockId'] . "'");
            
            if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                formRender($row['blockNo'], $row['blockName'], $row['description']);
            } else {
                echo '<script type="text/javascript"> alert("Block not found!"); window.location.href = "block.php";</script>';
            }
        } 
        elseif($_GET['wtd'] == "delete") {
            $result = $db->delete("DELETE FROM blocks WHERE blockId='" . $GLOBALS['blockId'] . "'");
            
            if($result === true || $result == "true" || (is_numeric($result) && $result > 0)) {
                echo '<script type="text/javascript"> alert("Block Deleted Successfully."); window.location.href = "block.php";</script>';
            } else {
                echo '<script type="text/javascript"> alert("Error: ' . $result . '"); window.location.href = "block.php";</script>';
            }
        } else {
            header("location: block.php");
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '"); window.location.href = "block.php";</script>';
    }
    $db->close();
}
elseif(isset($_GET['update']) && $_GET['update'] == "1") {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnUpdate"])) {
        $ses = new \sessionManager\sessionManager();
        $ses->start();
        
        $BlockIdlFor = $ses->Get("BlockIdlFor");
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        
        if ($msg == "true") {
            $data = array(
                'blockNo' => $_POST['blockNo'],
                'blockName' => $_POST['blockName'],
                'description' => $_POST['description']
            );
            
            $result = $db->updateData("blocks", "blockId", $BlockIdlFor, $data);
            
            if($result === true || $result == "true") {
                echo '<script type="text/javascript"> alert("Block Updated Successfully."); window.location.href = "block.php";</script>';
            } else {
                echo '<script type="text/javascript"> alert("Error: ' . $result . '"); window.location.href = "block.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '"); window.location.href = "block.php";</script>';
        }
        $db->close();
    } else {
        header("location: block.php");
    }
}
else {
    header("location: block.php");
}

function formRender($blockNo, $blockName, $desc)
{ ?>
    <?php include('./../../master.php'); ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Update Block</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-info-circle fa-fw"></i> Hostel Block Information
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <form name="fees" action="blockaction.php?update=1" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Block No <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                                        <input type="text" placeholder="Block No" class="form-control" name="blockNo" value="<?php echo htmlspecialchars($blockNo); ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Block Name <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                        <input type="text" placeholder="Block Name" class="form-control" name="blockName" value="<?php echo htmlspecialchars($blockName); ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                        <textarea rows="1" placeholder="Description" class="form-control" name="description"><?php echo htmlspecialchars($desc); ?></textarea>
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
                                                    <button type="submit" class="btn btn-success btn-block" name="btnUpdate">
                                                        <i class="fa fa-save"></i> Update Block
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <a href="block.php" class="btn btn-default btn-block">Cancel</a>
                                            </div>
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