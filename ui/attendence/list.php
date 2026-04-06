<?php

$GLOBALS['title']="Attendence-HMS";
$base_url="http://localhost/hms/";
$GLOBALS['output']='';
$GLOBALS['isData']="0"; // Initialize as string "0"
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name=$ses->Get("name");
if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
}
else
{
    if (isset($_GET['id']) && isset($_GET['wtd'])) { // Fixed: Changed && to check both isset

        $GLOBALS['serial']=$_GET['id'];

        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        if($_GET['wtd']==="delete")
        {
            if ($msg == "true") { // Fixed: Changed = to ==
                $result = $db->delete("delete from attendence where serial='".$GLOBALS['serial']."'");
                
                // Fixed: Proper result checking
                if($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false))
                {
                    echo '<script type="text/javascript"> alert("Attendence Deleted Successfully.");
                                window.location.href = "list.php";
                        </script>';
                }
                else
                {
                    $errorMsg = is_string($result) ? $result : "Delete operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location.href = "list.php";</script>';
                }
            } else {
                echo '<script type="text/javascript"> alert("' . $msg . '");window.location.href = "list.php";</script>';
            }
        }
        else
        {
            header("location: view.php");
        }
    }
    elseif(isset($_GET['update']))
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && $_GET['update']=="1") {
            if (isset($_POST["btnUpdate"])) {
                if($ses->Get("serial")!==NULL) {
                    $serialFor = $ses->Get("serial");
                    $db = new \dbPlayer\dbPlayer();
                    $msg = $db->open();
                    if ($msg == "true") { // Fixed: Changed = to ==
                        $handyCam = new \handyCam\handyCam();
                        $data = array(
                            'isAbsence' => $_POST['isabs'],
                            'isLeave' => $_POST['isLeave'],
                            'remark' => $_POST['remark'],
                        );

                        $result = $db->updateData("attendence", "serial", $serialFor, $data);
                        
                        if ($result === "true") {
                            echo '<script type="text/javascript"> alert("Attendence Updated Successfully.");
                                window.location.href = "list.php";
                            </script>';
                        } else {
                            $errorMsg = is_string($result) ? $result : "Update operation failed";
                            echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location.href = "list.php";</script>';
                        }
                    } else {
                        echo '<script type="text/javascript"> alert("' . $msg . '");window.location.href = "list.php";</script>';
                    }
                }
                else
                {
                    echo '<script type="text/javascript"> alert("Please Select attendence from below table!!!");window.location.href = "list.php";</script>';
                }
                $ses->remove("serial");
            }
        }
    }

    $name=$ses->Get("loginId");
    $msg="";
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") { // Fixed: Changed = to ==
        $handyCam = new \handyCam\handyCam();
        $data = array();
        $result = $db->getData("SELECT a.serial,b.name,a.date,a.isAbsence ,a.isLeave,a.remark FROM attendence as a,studentinfo as b where a.userId=b.userId and b.isActive='Y'");
        $GLOBALS['output']='';
        
        // Fixed: Proper result checking
        if($result && !is_string($result) && !is_bool($result))
        {
            $GLOBALS['output'].='<div class="table-responsive">
                                <table id="attendenceList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Attend Date</th>
                                            <th>Is Absence</th>
                                            <th>Is Leave</th>
                                            <th>Remark</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
            
            while ($row = mysqli_fetch_array($result)) { // Fixed: Changed mysql_fetch_array to mysqli_fetch_array
                $GLOBALS['isData']="1";
                $GLOBALS['output'] .= "<tr>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['name']) . "</td>";
                $GLOBALS['output'] .= "<td>" . $handyCam->getAppDate($row['date']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['isAbsence']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['isLeave']) . "</td>";
                $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['remark']) . "</td>";
                $GLOBALS['output'] .= "<td><a title='Edit' class='btn btn-success btn-circle editBtn' href='#" . $row['serial'] . "'><i class='fa fa-pencil'></i></a>&nbsp;&nbsp;<a title='Delete' class='btn btn-danger btn-circle' href='list.php?id=" . $row['serial'] . "&wtd=delete'><i class='fa fa-trash-o'></i></a></td>";
                $GLOBALS['output'] .= "</tr>";
            }
            
            $GLOBALS['output'].= '</tbody>
                                </table>
                            </div>';
        }
        elseif(is_string($result) && strpos($result, "Can't") !== false)
        {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");window.location="list.php";</script>';
        }
        else
        {
            echo '<script type="text/javascript"> alert("No data found or query error");window.location="list.php";</script>';
        }
    } else {
        echo '<script type="text/javascript"> alert("' . $msg . '");window.location="list.php";</script>';
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Attendence List</h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Student Attendence
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form name="attendence" action="list.php?update=1"  accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Student Name</label>
                                        <input id="name" type="text" placeholder="" class="form-control" name="person" disabled>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group ">
                                        <label>Attend Date</label>
                                        <div class="input-group date" id='dp1'>
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i> </span>
                                            <input id="attendDate" type="text" placeholder="Attend Date" disabled class="form-control datepicker" name="attendDate" required  data-date-format="dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label>Is Absence</label>
                                        <select id="abs" class="form-control" name="isabs" required="">
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label>Is Leave</label>
                                        <select id="leave" class="form-control" name="isLeave" required="">
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group ">
                                        <label>Remark</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-info"></i> </span>
                                            <input id="remark" type="text" placeholder="Additional Info" class="form-control" name="remark" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-5"></div>
                                <div class="col-lg-2">
                                    <div class="form-group ">
                                        <button type="submit" class="btn btn-success" name="btnUpdate" ><i class="fa fa-2x fa-check"></i>Update</button>
                                    </div>
                                </div>
                                <div class="col-lg-5"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.panel-body -->
            </div>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i><i class="fa fa-hand-o-right"></i> Student Attendence List
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if(isset($GLOBALS['isData']) && $GLOBALS['isData']=="1"){
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h1 class='text-warning'>Attendance Data Not Found!!!</h1>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
        </div>
        <!-- /.col-lg-12 -->
    </div>
</div>
<!-- /#page-wrapper -->

<?php include('./../../footer.php'); ?>
<script type="text/javascript">
    $( document ).ready(function() {
        $('.datepicker').datepicker();
        
        // Check if DataTable exists before initializing
        if($.fn.dataTable) {
            $('#attendenceList').dataTable();
        }

        $('.editBtn').on('click', function(e){
            e.preventDefault(); // Prevent default anchor behavior
            var serial=$(this).attr('href').substring(1);
            var name=$(this).closest("tr").find("td").eq(0).text(); // Fixed: Changed eq('0') to eq(0)
            
            $("#name").val(name);
            $('#attendDate').val($(this).closest("tr").find("td").eq(1).text()); // Fixed: Changed eq('1') to eq(1)
            $('#abs').val($(this).closest("tr").find("td").eq(2).text()); // Fixed: Changed eq('2') to eq(2)
            $('#leave').val($(this).closest("tr").find("td").eq(3).text()); // Fixed: Changed eq('3') to eq(3)
            $('#remark').val($(this).closest("tr").find("td").eq(4).text()); // Fixed: Changed eq('4') to eq(4)

            $.ajax({
                type: 'POST',
                url: '/hms/sesboss.php',
                data: {'serial': serial},
                success: function (msg) {
                    // Optional: Add success handling
                },
                error: function (err){
                    console.log(err);
                    // Optional: Show user-friendly error
                }
            });
        });
    });
</script>