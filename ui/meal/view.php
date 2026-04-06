<?php

$GLOBALS['title'] = "Meal-HMS";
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
        $result = $db->getData("SELECT a.serial, b.name, a.noOfMeal, DATE_FORMAT(a.date, '%D %M,%Y') as mealDate FROM meal as a, studentinfo as b WHERE a.userId = b.userId AND b.isActive = 'Y' ORDER BY a.date DESC");
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="mealList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>No Of Meal</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= "<tr>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['name']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['noOfMeal']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['mealDate']) . "</td>";
                $GLOBALS['output'] .= "<td>
                                    <a title='Edit' class='btn btn-success btn-circle' href='edit.php?id=" . $row['serial'] . "&wtd=edit'>
                                        <i class='fa fa-pencil'></i>
                                    </a>&nbsp;&nbsp;
                                    <a title='Delete' class='btn btn-danger btn-circle' href='edit.php?id=" . $row['serial'] . "&wtd=delete' onclick=\"return confirm('Are you sure you want to delete this meal record?');\">
                                        <i class='fa fa-trash-o'></i>
                                    </a>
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
            echo '<script type="text/javascript"> alert("No meal data found or query error");</script>';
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
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Meal List</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i><i class="fa fa-hand-o-right"></i> Hostel Meal List View
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>Meal Data Not Found!!!</h3>";
                                echo "<p class='text-center'>Please add meal records first.</p>";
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
        if ($.fn.DataTable && $('#mealList').length > 0) {
            $('#mealList').DataTable({
                "pageLength": 10,
                "order": [[2, "desc"]],
                "language": {
                    "emptyTable": "No meal records found",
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