<?php
$GLOBALS['title']="Bill-HMS";
$base_url="http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
}

$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

if (isset($_GET['action']) && $_GET['action'] == 'getDetails') {
    $billId = isset($_GET['billId']) ? $_GET['billId'] : '';
    
    if (empty($billId)) {
        echo json_encode(['success' => false, 'message' => 'Bill ID is required']);
        exit();
    }
    
    if ($msg == "true") {
        $query = "SELECT type, amount FROM billing WHERE billId = '$billId' ORDER BY id";
        $result = $db->getData($query);
        
        if ($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
            $data = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = array(
                    'type' => $row['type'],
                    'amount' => $row['amount']
                );
            }
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No details found for this bill']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database connection error']);
    }
    exit();
}

if (isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $billId = isset($_POST['billId']) ? trim($_POST['billId']) : '';
        $userId = isset($_POST['billTo']) ? trim($_POST['billTo']) : '';
        $rows = sizeof($_POST['type']);
        $count = 0;
        $result = "";
        
        if ($billId === "" || $userId === "") {
            echo '<script type="text/javascript"> alert("Invalid bill update request.");
            window.location.href = "view.php";
            </script>';
            exit();
        }
        
        $db->delete("DELETE FROM billing WHERE billId='" . $db->escape($billId) . "'");
        
        for ($i = 0; $i < $rows; $i++) {
            if ($_POST['type'][$i] !== "" && $_POST['amount'][$i] !== "") {
                $data = array(
                    'billId' => $billId,
                    'type' => $_POST['type'][$i],
                    'amount' => $_POST['amount'][$i],
                    'billTo' => $userId,
                    'billingDate' => date("Y-m-d")
                );
                
                $result = $db->insertData("billing", $data);
                if (is_numeric($result) && $result > 0) {
                    $count++;
                }
            }
        }
        
        if ($count > 0) {
            echo '<script type="text/javascript"> alert("Bill [' . $billId . '] updated successfully.[' . $count . ']");
            window.location.href = "view.php";
            </script>';
        } else {
            echo '<script type="text/javascript"> alert("' . $result . '");
            window.location.href = "view.php";
            </script>';
        }
    } else {
        echo '<script type="text/javascript"> alert("' . $msg . '");
        window.location.href = "view.php";
        </script>';
    }
}

if (isset($_GET['id']) && isset($_GET['wtd'])) {
    if ($_GET['wtd'] === "delete") {
        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();
        
        if ($msg == "true") {
            $billId = $_GET['id'];
            $result = $db->delete("DELETE FROM billing WHERE billId='" . $billId . "'");
            
            if (false === strpos((string)$result, "Can't")) {
                echo '<script type="text/javascript"> alert("Bill Deleted Successfully.");
                                window.location.href = "view.php";
                        </script>';
            } else {
                echo '<script type="text/javascript"> alert("' . $result . '");
                   window.location.href = "view.php";
                   </script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("' . $msg . '");
               window.location.href = "view.php";
               </script>';
        }
    }
    exit();
}

if (isset($_GET['id']) && !isset($_GET['wtd'])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    if ($msg == "true") {
        $billId = $_GET['id'];
        $query = "SELECT type, amount, billTo FROM billing WHERE billId = '$billId'";
        $result = $db->getData($query);
        
        if ($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
            formRender($result, $billId);
        } else {
            header("location: view.php");
        }
    } else {
        header("location: view.php");
    }
    exit();
}

function formRender($data, $billId) {
    $firstRow = mysqli_fetch_assoc($data);
    if (!$firstRow) {
        header("location: view.php");
        exit();
    }
    $billTo = isset($firstRow['billTo']) ? $firstRow['billTo'] : '';
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Bill Update</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading text-success">
                    <i class="fa fa-info-circle fa-fw"></i>Bill Update <label class="text-success">[<?php echo $billId?>]</label>
                </div>
                <div class="panel-body">
                    <form name="bill" action="action.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="billId" value="<?php echo htmlspecialchars($billId); ?>" />
                        <input type="hidden" name="billTo" value="<?php echo htmlspecialchars($billTo); ?>" />
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-8"></div>
                                <div class="col-lg-4">
                                    <div class="form-group pull-right ">
                                        <button type="button" class="btn btn-success" id="btnAddRow" onClick="addRow('billingTable')"><i class="fa fa-2x fa-plus"></i>Row</button>
                                        <button type="button" class="btn btn-danger" id="btnDeleteRow" onClick="deleteRow('billingTable')"><i class="fa fa-2x fa-trash"></i>Row</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <table id="billingTable" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Bill Type</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                echo '<tr>
                                                        <td><input type="checkbox" name="chk"/></td>
                                                        <td><input type="text" name="type[]" class="form-control" placeholder="Bill Type I.E. establish,paper,meal" value="'.$firstRow['type'].'"/></td>
                                                        <td><input type="text" name="amount[]" class="form-control" placeholder="Amount" value="'.$firstRow['amount'].'"/></td>
                                                      </tr>';
                                                while ($row = mysqli_fetch_array($data)) {
                                                echo '<tr>
                                                        <td><input type="checkbox" name="chk"/></td>
                                                        <td><input type="text" name="type[]" class="form-control" placeholder="Bill Type I.E. establish,paper,meal" value="'.$row['type'].'"/></td>
                                                        <td><input type="text" name="amount[]" class="form-control" placeholder="Amount" value="'.$row['amount'].'"/></td>
                                                      </tr>';
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-5"></div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success" name="btnSave"><i class="fa fa-2x fa-check"></i>Save</button>
                                    </div>
                                </div>
                                <div class="col-lg-5"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./../../footer.php'); ?>

<script type="text/javascript">
    function addRow(tableID) {
        var table = document.getElementById(tableID);
        var rowCount = table.rows.length;
        var row = table.insertRow(rowCount);
        
        var cell1 = row.insertCell(0);
        var element1 = document.createElement("input");
        element1.type = "checkbox";
        element1.name = "chkbox[]";
        cell1.appendChild(element1);
        
        var cell2 = row.insertCell(1);
        var element2 = document.createElement("input");
        element2.type = "text";
        element2.name = "type[]";
        element2.className = "form-control";
        cell2.appendChild(element2);
        
        var cell3 = row.insertCell(2);
        var element3 = document.createElement("input");
        element3.type = "text";
        element3.name = "amount[]";
        element3.className = "form-control";
        cell3.appendChild(element3);
    }
    
    function deleteRow(tableID) {
        try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
            
            for(var i = 0; i < rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
            }
        } catch(e) {
            alert(e);
        }
    }
</script>
<?php } ?>