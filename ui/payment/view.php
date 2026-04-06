<?php
$GLOBALS['title']="Payment-HMS";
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
    $result = $db->getData("SELECT * FROM payment ORDER BY serial DESC");
    
    if($result && !is_string($result) && !is_bool($result))
    {
        $output = '<div class="table-responsive">
                    <table id="paymentList" class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="5%">SL</th>
                                <th width="20%">Payment To</th>
                                <th width="10%">Amount</th>
                                <th width="15%">Payment By</th>
                                <th width="25%">Description</th>
                                <th width="15%">Payment Date</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>';
        
        $sl = 0;
        $total = 0;
        
        while ($row = mysqli_fetch_assoc($result)) {
            $sl++;
            $total += $row['amount'];
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $sl . '</td>';
            $output .= '<td>' . htmlspecialchars($row['paymentTo']) . '</td>';
            $output .= '<td class="text-right">' . number_format($row['amount'], 2) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['paymentBy']) . '</td>';
            $output .= '<td>' . htmlspecialchars($row['description']) . '</td>';
            $output .= '<td>' . $handyCam->getAppDate($row['paymentDate']) . '</td>';
            $output .= '<td class="text-center">
                            <a href="edit.php?id=' . $row['serial'] . '&wtd=edit" class="btn btn-success btn-sm" title="Edit">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="edit.php?id=' . $row['serial'] . '&wtd=delete" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm(\'Are you sure you want to delete this payment?\')">
                                <i class="fa fa-trash-o"></i>
                            </a>
                        </td>';
            $output .= '</tr>';
        }
        
        $output .= '</tbody>';
        
        if($sl > 0) {
            $output .= '<tfoot>
                            <tr class="info">
                                <td colspan="2" class="text-right"><strong>Total:</strong></td>
                                <td class="text-right"><strong>' . number_format($total, 2) . '</strong></td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>';
        }
        
        $output .= '</table></div>';
        
        $GLOBALS['output'] = $output;
        $GLOBALS['isData'] = "1";
    }
    else
    {
        $GLOBALS['output'] = '<div class="alert alert-warning">No payment records found.</div>';
        $GLOBALS['isData'] = "0";
    }
} else {
    $GLOBALS['output'] = '<div class="alert alert-danger">Database connection error: ' . $msg . '</div>';
    $GLOBALS['isData'] = "0";
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">
                <i class="fa fa-hand-o-right"></i> Payment View
                <!-- <a href="add.php" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Add New Payment
                </a> -->
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle"></i> Hostel Payment List
                    <div class="pull-right">
                        <button onclick="window.print()" class="btn btn-info btn-xs">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                </div>
                <div class="panel-body">
                    <?php echo $GLOBALS['output']; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {
        if($.fn.DataTable) {
            $('#paymentList').DataTable({
                "pageLength": 10,
                "order": [[0, 'desc']],
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "No entries found",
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
    .table-responsive {
        overflow-x: auto;
    }
    .table th, .table td {
        vertical-align: middle !important;
    }
    .text-center {
        text-align: center;
    }
    .text-right {
        text-align: right;
    }
    .btn-sm {
        margin: 0 2px;
        padding: 4px 8px;
    }
    .info {
        background-color: #d9edf7 !important;
    }
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
    }
    .alert-warning {
        color: #8a6d3b;
        background-color: #fcf8e3;
        border-color: #faebcc;
    }
    .alert-danger {
        color: #a94442;
        background-color: #f2dede;
        border-color: #ebccd1;
    }
</style>