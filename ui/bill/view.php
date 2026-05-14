<?php
$GLOBALS['title']="Bill-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['output']='';
$GLOBALS['isData']="0";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name=$ses->Get("name");
$loginId=$ses->Get("userIdLoged");
$loginGrp=$ses->Get("userGroupId");

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

if ($msg == "true") {
    if($loginGrp == "UG001") {
        $query = "SELECT a.billId, b.name, SUM(a.amount) as amount, DATE_FORMAT(a.billingDate, '%D %M,%Y') as billDate 
                  FROM billing a 
                  INNER JOIN studentinfo b ON a.billTo = b.userId 
                  WHERE b.isActive='Y' 
                  GROUP BY a.billId, a.billTo, a.billingDate
                  ORDER BY a.billingDate DESC";
    } else {
        $loginIdSafe = addslashes($loginId);
        $query = "SELECT a.billId, b.name, SUM(a.amount) as amount, DATE_FORMAT(a.billingDate, '%D %M,%Y') as billDate 
                  FROM billing a 
                  INNER JOIN studentinfo b ON a.billTo = b.userId 
                  WHERE b.isActive='Y' AND a.billTo = '$loginIdSafe' 
                  GROUP BY a.billId, a.billTo, a.billingDate
                  ORDER BY a.billingDate DESC";
    }
    
    $result = $db->getData($query);
    $GLOBALS['output'] = '';
    
    if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0)
    {
        $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="billList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Bill ID</th>
                                            <th>Student Name</th>
                                            <th>Amount (PKR)</th>
                                            <th>Bill Date</th>';
        
        if($loginGrp === "UG001") {
            $GLOBALS['output'] .= '<th width="10%">Action</th>';
        }
        
        $GLOBALS['output'] .= '        </tr>
                                    </thead>
                                    <tbody>';
        
        $rowCount = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $rowCount++;
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<tr>';
            $GLOBALS['output'] .= '<td><a href="javascript:void(0);" class="showModal" data-billid="' . $row['billId'] . '" data-name="' . htmlspecialchars($row['name']) . '" data-amount="' . $row['amount'] . '" data-date="' . $row['billDate'] . '">' . htmlspecialchars($row['billId']) . '</a></td>';
            $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
            $GLOBALS['output'] .= '<td class="text-right">' . number_format($row['amount'], 2) . '</td>';
            $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['billDate']) . '</td>';
            
            if($loginGrp === "UG001") {
                $GLOBALS['output'] .= '<td class="text-center">
                                        <a title="Delete" class="btn btn-danger btn-sm" href="action.php?id=' . $row['billId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this bill?\')">
                                            <i class="fa fa-trash-o"></i> Delete
                                        </a>
                                        </td>';
            }
            $GLOBALS['output'] .= '</tr>';
        }
        
        $GLOBALS['output'] .= '</tbody>
                                </table>
                            </div>';
        
        if($rowCount == 0) {
            $GLOBALS['isData'] = "0";
        }
    }
    else
    {
        $GLOBALS['output'] = '<div class="alert alert-warning">No billing records found.</div>';
        $GLOBALS['isData'] = "0";
    }
} else {
    $GLOBALS['output'] = '<div class="alert alert-danger">Database connection error.</div>';
    $GLOBALS['isData'] = "0";
}

if($loginGrp === "UG004"){
    include('./../../smater.php');
} else {
    include('./../../master.php');
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default hms-hero">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="hms-hero-title">Billing Workspace</h2>
                            <p class="hms-hero-subtitle">Review generated bills, inspect line items and manage billing actions quickly.</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <span class="hms-chip"><i class="fa fa-file-text-o"></i> Billing Module</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">
                <i class="fa fa-hand-o-right"></i> Billing View
                <?php if($loginGrp === "UG001"): ?>
                <a href="add.php" class="btn btn-primary pull-right">
                    <i class="fa fa-plus"></i> Add New Bill
                </a>
                <?php endif; ?>
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default hms-elevated">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Bill List View
                    <div class="pull-right">
                        <button onclick="window.print()" class="btn btn-info btn-xs">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php echo $GLOBALS['output']; ?>
                        </div>
                    </div>

                    <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="myModal" class="modal fade">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header alert alert-info">
                                    <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
                                    <h4 id="myModalLabel" class="modal-title">Bill Details</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Bill No: </label> 
                                                <span id="billId" class="text-primary"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Bill Date: </label> 
                                                <span id="billDate"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Student Name: </label> 
                                                <span id="studentName" class="text-success"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">Type</th>
                                                            <th class="text-center">Amount (PKR)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="billDetails">
                                                        <tr>
                                                            <td colspan="2" class="text-center">Click on a bill to view details</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="info">
                                                            <th class="text-right">Total:</th>
                                                            <th class="text-right" id="total">0.00</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button data-dismiss="modal" class="btn btn-primary" type="button">Close</button>
                                </div>
                            </div>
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
        if($.fn.DataTable && $('#billList').length > 0) {
            $('#billList').DataTable({
                "pageLength": 10,
                "order": [[3, "desc"]],
                "language": {
                    "emptyTable": "No billing records found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "lengthMenu": "Show _MENU_ entries",
                    "search": "Search:"
                }
            });
        }
        
        $('.showModal').on('click', function(e) {
            e.preventDefault();
            
            var billId = $(this).data('billid');
            var studentName = $(this).data('name');
            var totalAmount = $(this).data('amount');
            var billDate = $(this).data('date');
            
            $('#myModalLabel').text("Bill Details - " + billId);
            $('#billId').text(billId);
            $('#studentName').text(studentName);
            $('#billDate').text(billDate);
            $('#total').text(parseFloat(totalAmount).toFixed(2));
            
            $('#billDetails').html('<tr><td colspan="2" class="text-center">Loading bill details...</td></tr>');
            
            $.ajax({
                type: "GET",
                url: "action.php",
                data: { billId: billId, action: 'getDetails' },
                dataType: 'json',
                success: function(response) {
                    if(response.success && response.data) {
                        var html = '';
                        var total = 0;
                        $.each(response.data, function(index, item) {
                            total += parseFloat(item.amount);
                            html += '<tr>';
                            html += '<td>' + escapeHtml(item.type) + '</td>';
                            html += '<td class="text-right">' + parseFloat(item.amount).toFixed(2) + '</td>';
                            html += '</tr>';
                        });
                        $('#billDetails').html(html);
                        $('#total').text(total.toFixed(2));
                    } else {
                        $('#billDetails').html('<tr><td colspan="2" class="text-center text-danger">No details found</td></tr>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: " + error);
                    $('#billDetails').html('<tr><td colspan="2" class="text-center text-danger">Error loading details</td></tr>');
                }
            });
            
            $("#myModal").modal('show');
        });
    });
    
    function escapeHtml(text) {
        if(!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
</script>

<style>
    .table-responsive {
        overflow-x: auto;
    }
    .table th, .table td {
        vertical-align: middle !important;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    .btn-sm {
        margin: 0 2px;
        padding: 4px 8px;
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
    .info {
        background-color: #d9edf7 !important;
    }
    .modal-lg {
        width: 700px;
    }
    .showModal {
        cursor: pointer;
        text-decoration: underline;
        color: #337ab7;
    }
    .showModal:hover {
        color: #23527c;
    }
</style>