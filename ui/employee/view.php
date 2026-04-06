<?php

$GLOBALS['title'] = "Employe-HMS";
$base_url = "http://localhost/hms/";
$GLOBALS['output'] = '';
$GLOBALS['isData'] = "0";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name = $ses->Get("name");

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    $name = $ses->Get("loginId");
    $msg = "";
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $handyCam = new \handyCam\handyCam();
        $result = $db->getData("SELECT * FROM employee WHERE isActive='Y' ORDER BY name");
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output'] .= '<div class="table-responsive">';
            $GLOBALS['output'] .= '<table id="empList" class="table table-striped table-bordered table-hover">';
            $GLOBALS['output'] .= '<thead>';
            $GLOBALS['output'] .= '<tr>';
            $GLOBALS['output'] .= '<th>Photo</th>';
            $GLOBALS['output'] .= '<th>Name</th>';
            $GLOBALS['output'] .= '<th>Gender</th>';
            $GLOBALS['output'] .= '<th>Employee Type</th>';
            $GLOBALS['output'] .= '<th>Designation</th>';
            $GLOBALS['output'] .= '<th>Join Date</th>';
            $GLOBALS['output'] .= '<th>Salary</th>';
            $GLOBALS['output'] .= '<th>Block No</th>';
            $GLOBALS['output'] .= '<th>Address</th>';
            $GLOBALS['output'] .= '<th>Action</th>';
            $GLOBALS['output'] .= '</tr>';
            $GLOBALS['output'] .= '</thead>';
            $GLOBALS['output'] .= '<tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= '<tr>';
                
                // Photo column
                $photoPath = './../../files/photos/' . $row['perPhoto'];
                if (file_exists($photoPath) && !empty($row['perPhoto'])) {
                    $GLOBALS['output'] .= '<td><img class="perPhoto" src="' . $photoPath . '" width="50" height="50" style="border-radius: 50%; object-fit: cover;"></td>';
                } else {
                    $GLOBALS['output'] .= '<td><img class="perPhoto" src="./../../dist/images/default-avatar.png" width="50" height="50" style="border-radius: 50%; object-fit: cover;"></td>';
                }
                
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['gender']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['empType']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['designation']) . '</td>';
                $GLOBALS['output'] .= '<td>' . $handyCam->getAppDate($row['doj']) . '</td>';
                $GLOBALS['output'] .= '<td>' . number_format($row['salary'], 2) . ' /-</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['blockNo']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['address']) . '</td>';
                $GLOBALS['output'] .= '<td>
                                        <div class="btn-group">
                                            <a title="Edit" class="btn btn-success btn-sm" href="edit.php?id=' . $row['empId'] . '&wtd=edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>&nbsp;
                                            <a title="Delete" class="btn btn-danger btn-sm" href="edit.php?id=' . $row['empId'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this employee?\');">
                                                <i class="fa fa-trash-o"></i> Delete
                                            </a>
                                        </div>
                                        </td>';
                $GLOBALS['output'] .= '</tr>';
            }
            
            $GLOBALS['output'] .= '</tbody>';
            $GLOBALS['output'] .= '</table>';
            $GLOBALS['output'] .= '</div>';
            
            if ($rowCount == 0) {
                $GLOBALS['isData'] = "0";
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData'] = "0";
        } else {
            echo '<script type="text/javascript"> alert("No employee data found or query error");</script>';
            $GLOBALS['isData'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData'] = "0";
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Employee List</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Employee List View
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Employee Data Found!!!</h3>";
                                echo "<p class='text-center'>Click Add New to add employees.</p>";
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
        if ($.fn.DataTable && $('#empList').length > 0) {
            $('#empList').DataTable({
                "pageLength": 10,
                "order": [[1, "asc"]],
                "language": {
                    "emptyTable": "No employee records found",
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
                        "targets": [0],
                        "orderable": false
                    },
                    {
                        "targets": [9],
                        "orderable": false
                    }
                ]
            });
        }
    });
</script>