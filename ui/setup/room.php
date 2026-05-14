<?php

$GLOBALS['title']="Room-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['output']='';
$GLOBALS['isData']="0";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name=$ses->Get("name");

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$editData = null;
if(isset($_GET['edit']) && !empty($_GET['edit'])) {
    $editId = $_GET['edit'];
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        $result = $db->getData("SELECT * FROM rooms WHERE roomId = '$editId'");
        if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
            $editData = mysqli_fetch_assoc($result);
        }
        mysqli_free_result($result);
    }
    $db->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
            $editId = $_POST['edit_id'];
            $data = array(
                'roomNo' => $_POST['roomNo'],
                'blockId' => $_POST['blockId'],
                'description' => $_POST['description'],
                'noOfSeat' => $_POST['noOfSeat']
            );
            $result = $db->updateData("rooms", "roomId", $editId, $data);
            
            if($result == "true" || $result === true) {
                echo '<script type="text/javascript"> alert("Room Updated Successfully!"); window.location="room.php";</script>';
                exit();
            } else {
                echo '<script type="text/javascript"> alert("Update Error: ' . $result . '");</script>';
            }
        } else {
            $userIds = $db->getAutoId("RM");
            
            if(is_array($userIds) && count($userIds) >= 2) {
                $data = array(
                    'roomId' => $userIds[1],
                    'roomNo' => $_POST['roomNo'],
                    'blockId' => $_POST['blockId'],
                    'description' => $_POST['description'],
                    'noOfSeat' => $_POST['noOfSeat'],
                    'isActive' => 'Y'
                );
                $result = $db->insertData("rooms", $data);
                
                if($result === true || $result == "true" || (is_numeric($result) && $result > 0)) {
                    $id = intval($userIds[0]) + 1;
                    $query = "UPDATE auto_id SET number=" . $id . " WHERE prefix='RM'";
                    $db->update($query);
                    echo '<script type="text/javascript"> alert("Room Added Successfully!"); window.location="room.php";</script>';
                    exit();
                } else {
                    $errorMsg = is_string($result) ? $result : "Failed to insert room";
                    echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("Error generating room ID");</script>';
            }
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }
    $db->close();
}

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $result = $db->getData("SELECT * FROM rooms WHERE isActive='Y' ORDER BY roomId DESC");
        $GLOBALS['output'] = '';
        
        if($result && !is_string($result) && !is_bool($result))
        {
            $rowCount = mysqli_num_rows($result);
            
            if($rowCount > 0) {
                $GLOBALS['output'] = '<div class="table-responsive">
                <table id="roomList" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Room No</th>
                            <th>No Of Seat</th>
                            <th>Block No</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>';
                
                while ($row = mysqli_fetch_assoc($result)) {
                    $GLOBALS['isData'] = "1";
                    $GLOBALS['output'] .= '<tr>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['roomNo']) . '</td>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['noOfSeat']) . '</td>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['blockId']) . '</td>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['description']) . '</td>';
                    $GLOBALS['output'] .= '<td>
                        <a title="Edit" class="btn btn-success btn-sm" href="room.php?edit=' . $row['roomId'] . '">
                            <i class="fa fa-pencil"></i> Edit
                        </a>
                        <a title="Delete" class="btn btn-danger btn-sm" href="roomaction.php?id=' . $row['roomId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this room?\');">
                            <i class="fa fa-trash-o"></i> Delete
                        </a>
                    </td>';
                    $GLOBALS['output'] .= '</tr>';
                }
                
                $GLOBALS['output'] .= '</tbody>
                </table>
                </div>';
            } else {
                $GLOBALS['isData'] = "0";
                $GLOBALS['output'] = '<div class="alert alert-info">No rooms records found.</div>';
            }
        } else {
            $GLOBALS['isData'] = "0";
            $GLOBALS['output'] = '<div class="alert alert-warning">Unable to fetch data.</div>';
        }
        
        if($result && !is_string($result) && !is_bool($result)) {
            mysqli_free_result($result);
        }
    } else {
        $GLOBALS['isData'] = "0";
        $GLOBALS['output'] = '<div class="alert alert-danger">Database connection failed.</div>';
    }
    
    $db->close();
}

getData();
?>

<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="fa fa-hand-o-right"></i> Rooms Management</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> <?php echo isset($editData) ? 'Edit Room' : 'Add New Room'; ?>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="room" action="room.php" method="post">
                                <?php if(isset($editData)): ?>
                                    <input type="hidden" name="edit_id" value="<?php echo $editData['roomId']; ?>">
                                <?php endif; ?>
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Room No <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                                    <input type="text" class="form-control" name="roomNo" 
                                                           value="<?php echo isset($editData) ? htmlspecialchars($editData['roomNo']) : ''; ?>" 
                                                           placeholder="Enter Room Number" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Number Of Seat <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-users"></i></span>
                                                    <input type="number" min="1" class="form-control" name="noOfSeat" 
                                                           value="<?php echo isset($editData) ? $editData['noOfSeat'] : ''; ?>" 
                                                           placeholder="Number of Seats" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Block No <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-building"></i></span>
                                                    <input type="text" class="form-control" name="blockId" 
                                                           value="<?php echo isset($editData) ? htmlspecialchars($editData['blockId']) : ''; ?>" 
                                                           placeholder="Enter Block Number" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info-circle"></i></span>
                                                    <textarea rows="1" class="form-control" name="description" 
                                                              placeholder="Room Description"><?php echo isset($editData) ? htmlspecialchars($editData['description']) : ''; ?></textarea>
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
                                                <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                                    <i class="fa fa-save"></i> <?php echo isset($editData) ? 'Update Room' : 'Save Room'; ?>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <?php if(isset($editData)): ?>
                                                <a href="room.php" class="btn btn-default btn-block">Cancel</a>
                                            <?php endif; ?>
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

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-list fa-fw"></i> Rooms List
                </div>
                <div class="panel-body">
                    <?php 
                    if($GLOBALS['isData'] == "1") {
                        echo $GLOBALS['output'];
                    } else {
                        echo '<div class="alert alert-info">No rooms data available. Please add new rooms using the form above.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {
        if($.fn.dataTable && $('#roomList').length > 0) {
            $('#roomList').dataTable({
                "pageLength": 10,
                "order": [[0, "asc"]],
                "language": {
                    "emptyTable": "No rooms records found",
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
                }
            });
        }
    });
</script>

<style>
    .btn-sm {
        padding: 5px 10px;
        font-size: 12px;
        line-height: 1.5;
        margin: 2px;
    }
    .table > tbody > tr > td {
        vertical-align: middle;
    }
    .form-group label {
        font-weight: bold;
    }
    .input-group-addon:first-child {
        min-width: 40px;
    }
    .btn-block {
        width: 100%;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .table th, .table td {
        vertical-align: middle !important;
    }
    .text-center {
        text-align: center;
    }
</style>