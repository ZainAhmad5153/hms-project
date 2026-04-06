<?php

$GLOBALS['title']="Fees-HMS";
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
        $result = $db->getData("SELECT * FROM feesinfo WHERE serial = '$editId'");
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
        $amount = (float)$_POST['amount'];
        $data = array(
            'type' => $_POST['type'],
            'description' => $_POST['description'],
            'amount' => $amount,
        );
        
        if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
            $editId = $_POST['edit_id'];
            $result = $db->updateData("feesinfo", "serial", $editId, $data);
            
            if($result == "true") {
                echo '<script type="text/javascript"> alert("Fee Updated Successfully!"); window.location="fees.php";</script>';
                exit();
            } else {
                echo '<script type="text/javascript"> alert("Error: ' . $result . '");</script>';
            }
        } else {
            $result = $db->insertData("feesinfo", $data);
            
            if(is_numeric($result) && $result > 0) {
                echo '<script type="text/javascript"> alert("Fee Added Successfully!"); window.location="fees.php";</script>';
                exit();
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to insert fee";
                echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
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
        $result = $db->getData("SELECT * FROM feesinfo ORDER BY serial DESC");
        $GLOBALS['output'] = '';
        
        if($result && !is_string($result) && !is_bool($result))
        {
            $rowCount = mysqli_num_rows($result);
            
            if($rowCount > 0) {
                $GLOBALS['output'] = '<div class="table-responsive">
                <table id="feesList" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount (PKR)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>';
                
                while ($row = mysqli_fetch_assoc($result)) {
                    $GLOBALS['isData'] = "1";
                    $GLOBALS['output'] .= '<tr>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['serial']) . '</td>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['type']) . '</td>';
                    $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['description']) . '</td>';
                    $GLOBALS['output'] .= '<td>PKR ' . number_format($row['amount'], 2) . '</td>';
                    $GLOBALS['output'] .= '<td>
                        <a title="Edit" class="btn btn-success btn-sm" href="fees.php?edit=' . $row['serial'] . '">
                            <i class="fa fa-pencil"></i> Edit
                        </a>
                        <a title="Delete" class="btn btn-danger btn-sm" href="feesaction.php?id=' . $row['serial'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this fee?\');">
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
                $GLOBALS['output'] = '<div class="alert alert-info">No fees records found.</div>';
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
            <h1 class="page-header"><i class="fa fa-hand-o-right"></i> Fees Management</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> <?php echo isset($editData) ? 'Edit Fee' : 'Add New Fee'; ?>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="fees" action="fees.php" method="post" class="form-horizontal">
                                <?php if(isset($editData)): ?>
                                    <input type="hidden" name="edit_id" value="<?php echo $editData['serial']; ?>">
                                <?php endif; ?>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Fee Type <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-tag"></i></span>
                                                <input type="text" class="form-control" name="type" 
                                                       value="<?php echo isset($editData) ? htmlspecialchars($editData['type']) : ''; ?>" 
                                                       placeholder="Enter fee type" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Description <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-info-circle"></i></span>
                                                <textarea class="form-control" name="description" rows="2" 
                                                          placeholder="Enter fee description" required><?php echo isset($editData) ? htmlspecialchars($editData['description']) : ''; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Amount (PKR) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" class="form-control" name="amount" 
                                                       value="<?php echo isset($editData) ? $editData['amount'] : ''; ?>" 
                                                       placeholder="Enter amount in PKR" required>
                                                <span class="input-group-addon">PKR</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-5"></div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                                    <i class="fa fa-save"></i> <?php echo isset($editData) ? 'Update Fee' : 'Save Fee'; ?>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <?php if(isset($editData)): ?>
                                                <a href="fees.php" class="btn btn-default btn-block">Cancel</a>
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
                    <i class="fa fa-list fa-fw"></i> Fees List
                </div>
                <div class="panel-body">
                    <?php 
                    if($GLOBALS['isData'] == "1") {
                        echo $GLOBALS['output'];
                    } else {
                        echo '<div class="alert alert-info">No fees data available. Please add new fees using the form above.</div>';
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
        if($.fn.dataTable && $('#feesList').length > 0) {
            $('#feesList').dataTable({
                "pageLength": 10,
                "order": [[0, "desc"]],
                "language": {
                    "emptyTable": "No fees records found",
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
</style>