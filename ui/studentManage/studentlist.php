<?php

$GLOBALS['title'] = "Student-HMS";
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
        $result = $db->getData("SELECT * FROM studentinfo WHERE isActive='Y' ORDER BY name");
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="studentList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Mobile No</th>
                                            <th>Institute</th>
                                            <th>Program</th>
                                            <th>L.Guardian</th>
                                            <th>L.G. Mobile</th>
                                            <th>P.Address</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= "<tr>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['name']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['cellNo']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['nameOfInst']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['program']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['localGuardian']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['localGuardianCell']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['presentAddress']) . "</td>";
                $GLOBALS['output'] .= "<td>
                                        <div class='btn-group'>
                                            <a title='View' class='btn btn-info btn-sm' href='studentedit.php?id=" . $row['userId'] . "&wtd=view'>
                                                <i class='fa fa-eye'></i>
                                            </a>
                                            <a title='Edit' class='btn btn-success btn-sm' href='studentedit.php?id=" . $row['userId'] . "&wtd=edit'>
                                                <i class='fa fa-pencil'></i>
                                            </a>
                                            <a title='Delete' class='btn btn-danger btn-sm' href='studentedit.php?id=" . $row['userId'] . "&wtd=delete' onclick=\"return confirm('Are you sure you want to delete this student?');\">
                                                <i class='fa fa-trash-o'></i>
                                            </a>
                                        </div>
                                      </td>";
                $GLOBALS['output'] .= "</tr>";
            }
            
            $GLOBALS['output'] .= '</tbody>
                                </table>
                            </div>';
            
            if ($rowCount == 0) {
                $GLOBALS['isData'] = "0";
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData'] = "0";
        } else {
            echo '<script type="text/javascript"> alert("No student data found or query error");</script>';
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
            <div class="panel panel-default hms-hero">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="hms-hero-title">Student Directory</h2>
                            <p class="hms-hero-subtitle">Manage student records, guardian details, and quick actions from one workspace.</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="admission.php" class="btn btn-success"><i class="fa fa-plus"></i> New Admission</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Student List</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default hms-elevated">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Student List
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Student Data Found!!!</h3>";
                                echo "<p class='text-center'>Please add students first.</p>";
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
        if ($.fn.DataTable && $('#studentList').length > 0) {
            $('#studentList').DataTable({
                "pageLength": 10,
                "order": [[0, "asc"]],
                "language": {
                    "emptyTable": "No student records found",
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
                        "targets": [7],
                        "orderable": false
                    }
                ]
            });
        }
    });
</script>