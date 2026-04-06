<?php
$GLOBALS['title']="Block-HMS";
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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        $userIds = $db->getAutoId("BL");
        
        if(is_array($userIds) && count($userIds) >= 2) {
            $data = array(
                'blockId' => $userIds[1],
                'blockNo' => $_POST['blockNo'],
                'blockName' => $_POST['blockName'],
                'description' => $_POST['description'],
                'isActive' => 'Y'
            );
            
            $result = $db->insertData("blocks", $data);
            
            if($result === true || $result == "true" || (is_numeric($result) && $result > 0)) {
                $id = intval($userIds[0]) + 1;
                $query = "UPDATE auto_id SET number=" . $id . " WHERE prefix='BL'";
                $db->update($query);
                echo '<script type="text/javascript"> alert("Block Added Successfully!"); window.location="block.php";</script>';
                exit();
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to insert block";
                echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Error generating block ID");</script>';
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
        $result = $db->getData("SELECT * FROM blocks WHERE isActive='Y' ORDER BY blockNo");
        $GLOBALS['output'] = '';
        
        if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
            $GLOBALS['output'] = '<div class="table-responsive">
                                <table id="blockList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Block No</th>
                                            <th>Block Name</th>
                                            <th>Description</th>
                                            <th width="15%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            while ($row = mysqli_fetch_assoc($result)) {
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= '<tr>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['blockNo']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['blockName']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['description']) . '</td>';
                $GLOBALS['output'] .= '<td class="text-center">
                    <a title="Edit" class="btn btn-success btn-sm" href="blockaction.php?id=' . $row['blockId'] . '&wtd=edit">
                        <i class="fa fa-pencil"></i> Edit
                    </a>
                    <a title="Delete" class="btn btn-danger btn-sm" href="blockaction.php?id=' . $row['blockId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this block?\');">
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
            $GLOBALS['output'] = '<div class="alert alert-info">No blocks records found.</div>';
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
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Blocks</h1>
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
                            <form name="fees" action="block.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Block No <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                                    <input type="text" placeholder="Block No" class="form-control" name="blockNo" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Block Name <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <input type="text" placeholder="Block Name" class="form-control" name="blockName" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                    <textarea rows="1" placeholder="Description" class="form-control" name="description"></textarea>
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
                                                    <i class="fa fa-save"></i> Save Block
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-5"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if($GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo '<div class="alert alert-info">No blocks data available. Please add new blocks using the form above.</div>';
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
        if($.fn.DataTable && $('#blockList').length > 0) {
            $('#blockList').DataTable({
                "pageLength": 10,
                "order": [[0, "asc"]],
                "language": {
                    "emptyTable": "No blocks records found",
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
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
    }
    .alert-info {
        color: #31708f;
        background-color: #d9edf7;
        border-color: #bce8f1;
    }
    .alert-danger {
        color: #a94442;
        background-color: #f2dede;
        border-color: #ebccd1;
    }
</style>