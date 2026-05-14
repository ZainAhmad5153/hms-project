<?php
$GLOBALS['title']="Profile-HMS";
$page_name="DashBoard";
require('./../../inc/sessionManager.php');
require('./../../inc/handyCam.php');
require('./../../inc/dbPlayer.php');
$base_url="http://localhost/hms/";
$ses = new \sessionManager\sessionManager();

$ses->start();

$loginId=$ses->Get("userIdLoged");
$loginGrp=$ses->Get("userGroupId");
if($ses->isExpired())
{
    header( 'Location: '.$base_url.'login.php');


}
elseif($ses->Get("userGroupId")=="UG004")
{
    header( 'Location: '.$base_url.'sdashboard.php');
}
else
{
    $name=$ses->Get("name");
    $userIdf = $ses->Get("userIdLoged");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {

        $data = array();
        $result = $db->getData("SELECT * FROM employee where empId='".$userIdf."'");
        $handyCam = new \handyCam\handyCam();

        if ($result && !is_string($result) && !is_bool($result)) {
            while ($row = mysqli_fetch_assoc($result)) {
                array_push($data, $row['name']);
                array_push($data, $row['cellNo']);
                array_push($data, $row['empType']);
                array_push($data, $row['designation']);
                array_push($data, $row['gender']);
                array_push($data, $handyCam->getAppDate($row['dob']));
                array_push($data, $handyCam->getAppDate($row['doj']));
                array_push($data, $row['blockNo']);
                array_push($data, $row['salary']);
                array_push($data, $row['address']);
                array_push($data, $row['perPhoto']);
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    }


}
if($loginGrp==="UG004"){

    include('./../../smater.php');

}
elseif($loginGrp==="UG003")

{

    include('./../../emaster.php');
}
else
{
    include('./../../master.php');
}
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Profile<i class="fa fa-hand-o-left"></i></h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <div class="panel panel-info">
        <div class="panel-heading">
            <i class="fa fa-info-circle fa-fw"></i>Employee Information
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <?php if (!empty($data)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                        </div>
                        <div class="col-lg-4 text-center">
                            <?php $photo = !empty($data[10]) ? './../../files/photos/' . htmlspecialchars($data[10]) : './../../dist/images/logo.png'; ?>
                            <img src="<?php echo $photo; ?>" alt="Avatar" height="220px" class="img-responsive img-rounded proimg" >
                        </div>
                        <div class="col-lg-4">
                        </div>
                    </div>
                </div>
                <hr />
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group "><label>Name:</label> <span><?php echo htmlspecialchars($data[0]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Cell No:</label> <span><?php echo htmlspecialchars($data[1]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Employee Type:</label> <span><?php echo htmlspecialchars($data[2]); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group "><label>Designation:</label> <span><?php echo htmlspecialchars($data[3]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Gender:</label> <span><?php echo htmlspecialchars($data[4]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Birth Date:</label> <span><?php echo htmlspecialchars($data[5]); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group "><label>Join Date:</label> <span><?php echo htmlspecialchars($data[6]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Block No:</label> <span><?php echo htmlspecialchars($data[7]); ?></span></div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group "><label>Salary:</label> <span>PKR <?php echo number_format((float)$data[8], 2); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <div class="form-group "><label>Address:</label> <span><?php echo htmlspecialchars($data[9]); ?></span></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else { ?>
                <div class="alert alert-warning text-center">
                    <i class="fa fa-exclamation-triangle"></i> No profile data found for this employee account.
                </div>
            <?php } ?>
        </div>
   </div>

<?php include('./../../footer.php'); ?>

