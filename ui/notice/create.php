<?php
$GLOBALS['title']="Notice-HMS";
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

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        $data = array(
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'createdDate' => date("Y-m-d H:i:s")
        );
        
        $result = $db->insertData("notice", $data);
        
        if(is_numeric($result) && $result > 0) {
            echo '<script> alert("Notice created Successfully."); window.location="create.php";</script>';
        } else {
            echo '<script> alert("Error: ' . addslashes($result) . '");</script>';
        }
    } else {
        echo '<script> alert("Database connection error!");</script>';
    }
}

// Load and display notices
function loadNotices()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    $output = '';
    $isData = "0";

    if ($msg == "true") {
        $result = $db->getData("SELECT serial, title, description, createdDate FROM notice ORDER BY serial DESC");
        
        if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0)
        {
            $output = '<div class="table-responsive">
                        <table id="noticeList" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th width="25%">Title</th>
                                    <th width="45%">Description</th>
                                    <th width="15%">Submitted Date</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>';
            
            $sl = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $sl++;
                $isData = "1";
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $sl . '</td>';
                $output .= '<td><strong>' . htmlspecialchars($row['title']) . '</strong></td>';
                $output .= '<td>' . nl2br(htmlspecialchars($row['description'])) . '</td>';
                $output .= '<td>' . date("d M Y, h:i A", strtotime($row['createdDate'])) . '</td>';
                $output .= '<td class="text-center">
                                <a title="Edit" class="btn btn-success btn-sm" href="noticeaction.php?id=' . $row['serial'] . '&wtd=edit">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <a title="Delete" class="btn btn-danger btn-sm" href="noticeaction.php?id=' . $row['serial'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this notice?\')">
                                    <i class="fa fa-trash-o"></i> Delete
                                </a>
                            </td>';
                $output .= '</tr>';
            }
            
            $output .= '</tbody>
                        </table>
                    </div>';
        }
        else
        {
            $output = '<div class="alert alert-info text-center">
                        <i class="fa fa-info-circle"></i> No notices found. Create your first notice above!
                       </div>';
            $isData = "0";
        }
    } else {
        $output = '<div class="alert alert-danger">Database connection error. Please try again later.</div>';
        $isData = "0";
    }
    
    $GLOBALS['output'] = $output;
    $GLOBALS['isData'] = $isData;
}

// Load notices
loadNotices();
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">
                <i class="fa fa-hand-o-right"></i> Notice Board
                <a href="view.php" class="btn btn-primary pull-right">
                    <i class="fa fa-list"></i> View All Notices
                </a>
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-plus-circle"></i> Create New Notice
                </div>
                <div class="panel-body">
                    <form name="notice" action="create.php" method="post" class="form-horizontal">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label class="control-label">Notice Title <span class="text-danger">*</span></label>
                                    <input type="text" placeholder="Enter notice title" class="form-control" name="title" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label class="control-label">Notice Description <span class="text-danger">*</span></label>
                                    <textarea rows="5" placeholder="Enter notice description" class="form-control" name="description" required></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success" name="btnSave">
                                        <i class="fa fa-check"></i> Publish Notice
                                    </button>
                                    <button type="reset" class="btn btn-default">
                                        <i class="fa fa-refresh"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-list-alt"></i> Recent Notices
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
        // Initialize DataTable if the table exists
        if($.fn.DataTable && $('#noticeList').length > 0 && $('#noticeList tbody tr').length > 0) {
            $('#noticeList').DataTable({
                "pageLength": 10,
                "order": [[3, "desc"]],
                "language": {
                    "emptyTable": "No notices found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ notices",
                    "infoEmpty": "Showing 0 to 0 of 0 notices",
                    "lengthMenu": "Show _MENU_ notices",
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
                        "targets": [0],
                        "orderable": false
                    },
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
    .table-responsive {
        overflow-x: auto;
    }
    .table th, .table td {
        vertical-align: middle !important;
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
    .form-group {
        margin-bottom: 15px;
    }
    .control-label {
        margin-bottom: 5px;
        display: block;
        font-weight: bold;
    }
    hr {
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .panel-heading i {
        margin-right: 5px;
    }
</style>