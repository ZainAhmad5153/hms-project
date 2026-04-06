<?php

$GLOBALS['title']="Salary-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['output']='';
$GLOBALS['isData']="0";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name=$ses->Get("name");

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$name=$ses->Get("loginId");
$msg="";
$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

if ($msg == "true") {
    $handyCam = new \handyCam\handyCam();
    
    // Fixed SQL query with proper JOIN syntax
    $result = $db->getData("SELECT a.serial, a.empId, b.name, a.monthyear, a.amount, a.addedDate FROM salary a INNER JOIN employee b ON a.empId = b.empId ORDER BY a.addedDate DESC");
    
    $GLOBALS['output'] = '';
    
    if($result && !is_string($result) && !is_bool($result))
    {
        $rowCount = 0;
        $totalAmount = 0;
        
        $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="salaryList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>SL No</th>
                                            <th>Employee ID</th>
                                            <th>Employee Name</th>
                                            <th>Salary Month</th>
                                            <th>Amount (Pk)</th>
                                            <th>Paid Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
        
        $sl = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $sl++;
            $rowCount++;
            $GLOBALS['isData'] = "1";
            $totalAmount += $row['amount'];
            
            $GLOBALS['output'] .= "<tr>";
            $GLOBALS['output'] .= "<td>" . $sl . "</td>";
            $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['empId']) . "</td>";
            $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['name']) . "</td>";
            $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['monthyear']) . "</td>";
            $GLOBALS['output'] .= "<td class='text-right'>" . number_format($row['amount'], 2) . "</td>";
            $GLOBALS['output'] .= "<td>" . $handyCam->getAppDate($row['addedDate']) . "</td>";
            $GLOBALS['output'] .= "<td class='text-center'>
                                    <a title='Edit' class='btn btn-success btn-sm' href='salaryedit.php?id=" . $row['serial'] . "&wtd=edit'>
                                        <i class='fa fa-pencil'></i> Edit
                                    </a>
                                    <a title='Delete' class='btn btn-danger btn-sm' href='salaryedit.php?id=" . $row['serial'] . "&wtd=delete' onclick='return confirm(\"Are you sure you want to delete this salary record?\")'>
                                        <i class='fa fa-trash-o'></i> Delete
                                    </a>
                                </td>";
            $GLOBALS['output'] .= "</tr>";
        }
        
        $GLOBALS['output'] .= '</tbody>
                                <tfoot>
                                    <tr class="info">
                                        <th colspan="4" class="text-right">Total Amount:</th>
                                        <th class="text-right">' . number_format($totalAmount, 2) . ' Pk</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>';
        
        if($rowCount == 0) {
            $GLOBALS['isData'] = "0";
        }
    }
    elseif(is_string($result) && strpos($result, "Can't") !== false)
    {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        $GLOBALS['isData'] = "0";
    }
    else
    {
        echo '<script type="text/javascript"> alert("No salary data found");</script>';
        $GLOBALS['isData'] = "0";
    }
} else {
    echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    $GLOBALS['isData'] = "0";
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms">
                <i class="fa fa-hand-o-right"></i> Employee Salary List
                <a href="salaryadd.php" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Add New Salary
                </a>
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Employee Salary Paid List View
                    <div class="pull-right">
                        <button class="btn btn-info btn-xs" onclick="window.print();">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <?php 
                            if(isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo '<div class="alert alert-warning text-center">
                                        <i class="fa fa-exclamation-triangle"></i> 
                                        <strong>No Salary Data Found!</strong><br>
                                        <a href="salaryadd.php" class="btn btn-primary btn-sm mt-2">Add New Salary</a>
                                      </div>';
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
        // Initialize DataTable with enhanced options
        if($.fn.dataTable && $('#salaryList').length > 0) {
            $('#salaryList').dataTable({
                "pageLength": 10,
                "order": [[5, "desc"]], // Order by Paid Date column (index 5) descending
                "language": {
                    "emptyTable": "No salary records found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "lengthMenu": "Show _MENU_ entries",
                    "search": "Search:",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                },
                "columnDefs": [
                    {
                        "targets": [4], // Amount column
                        "className": "text-right"
                    },
                    {
                        "targets": [6], // Action column
                        "className": "text-center",
                        "orderable": false
                    },
                    {
                        "targets": [0], // SL No column
                        "orderable": false
                    }
                ],
                "drawCallback": function() {
                    // Add total row formatting
                    $('.dataTable tfoot tr').addClass('info');
                }
            });
        }
    });
</script>

<style>
    /* Custom styles for better display */
    .table-responsive {
        overflow-x: auto;
    }
    .btn-sm {
        margin: 0 2px;
        padding: 4px 8px;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    tfoot tr {
        font-weight: bold;
        background-color: #f5f5f5;
    }
    tfoot th {
        padding: 8px;
        border-top: 2px solid #ddd;
    }
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }
    .alert-warning {
        color: #8a6d3b;
        background-color: #fcf8e3;
        border-color: #faebcc;
    }
    .mt-2 {
        margin-top: 10px;
    }
</style>