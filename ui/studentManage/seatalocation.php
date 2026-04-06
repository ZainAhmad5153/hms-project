<?php
$GLOBALS['title'] = "Seat-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$GLOBALS['isData'] = "0";
$GLOBALS['isData1'] = "0";
$GLOBALS['isData2'] = "0";
$GLOBALS['isData3'] = "0";
$GLOBALS['output'] = '';
$GLOBALS['output1'] = '';
$GLOBALS['output2'] = '';
$GLOBALS['output3'] = '';

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $checkResult = $db->getData("SELECT * FROM seataloc WHERE userId='" . $_POST['person'] . "'");
        
        if ($checkResult && !is_string($checkResult) && !is_bool($checkResult) && mysqli_num_rows($checkResult) > 0) {
            echo '<script type="text/javascript"> alert("Seat already allocated to this student!"); window.location="seatalocation.php";</script>';
        } else {
            $data = array(
                'userId' => $_POST['person'],
                'monthlyRent' => floatval($_POST['mrent']),
                'blockNo' => $_POST['blockNo'],
                'roomNo' => $_POST['roomNo']
            );
            $result = $db->insertData("seataloc", $data);

            if ($result === true || $result == "true" || (is_numeric($result) && $result > 0)) {
                echo '<script type="text/javascript"> alert("Seat Allocation Successful."); window.location="seatalocation.php";</script>';
                exit();
            } else {
                $errorMsg = is_string($result) ? $result : "Failed to allocate seat";
                echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
            }
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }
    $db->close();
}

getData();

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        $result = $db->getData("SELECT userId, name FROM studentinfo WHERE isActive='Y' ORDER BY name");
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= '<option value="' . $row['userId'] . '">' . htmlspecialchars($row['name']) . '</option>';
            }
        } else {
            $GLOBALS['output'] = '<option value="">No students available</option>';
        }
        
        $result2 = $db->getData("SELECT blockId, blockNo FROM blocks WHERE isActive='Y' ORDER BY blockNo");
        $GLOBALS['output2'] = '';
        
        if ($result2 && !is_string($result2) && !is_bool($result2) && mysqli_num_rows($result2) > 0) {
            while ($row = mysqli_fetch_assoc($result2)) {
                $GLOBALS['isData2'] = "1";
                $GLOBALS['output2'] .= '<option value="' . $row['blockNo'] . '">' . htmlspecialchars($row['blockNo']) . '</option>';
            }
        } else {
            $GLOBALS['output2'] = '<option value="">No blocks available</option>';
        }
        
        $result3 = $db->getData("SELECT roomId, roomNo FROM rooms WHERE isActive='Y' ORDER BY roomNo");
        $GLOBALS['output3'] = '';
        
        if ($result3 && !is_string($result3) && !is_bool($result3) && mysqli_num_rows($result3) > 0) {
            while ($row = mysqli_fetch_assoc($result3)) {
                $GLOBALS['isData3'] = "1";
                $GLOBALS['output3'] .= '<option value="' . $row['roomNo'] . '">' . htmlspecialchars($row['roomNo']) . '</option>';
            }
        } else {
            $GLOBALS['output3'] = '<option value="">No rooms available</option>';
        }
        
        $result1 = $db->getData("SELECT a.userId, b.name, a.blockNo, a.roomNo, a.monthlyRent FROM seataloc as a INNER JOIN studentinfo as b ON a.userId = b.userId WHERE b.isActive='Y' ORDER BY b.name");
        $GLOBALS['output1'] = '';
        
        if ($result1 && !is_string($result1) && !is_bool($result1) && mysqli_num_rows($result1) > 0) {
            $GLOBALS['output1'] = '<div class="table-responsive">
                                <table id="seatList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Block No</th>
                                            <th>Room No</th>
                                            <th>Monthly Rent</th>
                                            <th width="15%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            while ($row = mysqli_fetch_assoc($result1)) {
                $GLOBALS['isData1'] = "1";
                $GLOBALS['output1'] .= '<tr>';
                $GLOBALS['output1'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                $GLOBALS['output1'] .= '<td>' . htmlspecialchars($row['blockNo']) . '</td>';
                $GLOBALS['output1'] .= '<td>' . htmlspecialchars($row['roomNo']) . '</td>';
                $GLOBALS['output1'] .= '<td>' . number_format($row['monthlyRent'], 2) . ' /-</td>';
                $GLOBALS['output1'] .= '<td class="text-center">
                    <a title="Edit" class="btn btn-success btn-sm" href="seatalaction.php?id=' . $row['userId'] . '&wtd=edit">
                        <i class="fa fa-pencil"></i> Edit
                    </a>
                    <a title="Delete" class="btn btn-danger btn-sm" href="seatalaction.php?id=' . $row['userId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this seat allocation?\');">
                        <i class="fa fa-trash-o"></i> Delete
                    </a>
                </td>';
                $GLOBALS['output1'] .= '</tr>';
            }
            
            $GLOBALS['output1'] .= '</tbody>
                                </table>
                            </div>';
        } else {
            $GLOBALS['isData1'] = "0";
        }
    }
    $db->close();
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Seat Allocation</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Student's Seat Allocation
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="seat" action="seatalocation.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Student Name <span class="text-danger">*</span></label>
                                            <select class="form-control" name="person" required>
                                                <?php echo $GLOBALS['output']; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Block No <span class="text-danger">*</span></label>
                                            <select class="form-control" name="blockNo" required>
                                                <?php echo $GLOBALS['output2']; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Room No <span class="text-danger">*</span></label>
                                            <select class="form-control" name="roomNo" required>
                                                <?php echo $GLOBALS['output3']; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Monthly Rent <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" placeholder="Monthly Rent" class="form-control" name="mrent" required>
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
                                                    <i class="fa fa-save"></i> Save Allocation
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
                            if ($GLOBALS['isData1'] == "1") {
                                echo $GLOBALS['output1'];
                            } else {
                                echo '<div class="alert alert-info text-center">No seat allocations found. Please allocate seats using the form above.</div>';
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
        if ($.fn.DataTable && $('#seatList').length > 0) {
            $('#seatList').DataTable({
                "pageLength": 10,
                "order": [[0, "asc"]],
                "language": {
                    "emptyTable": "No seat allocation records found",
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
                        "targets": [4],
                        "orderable": false
                    }
                ]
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
</style>