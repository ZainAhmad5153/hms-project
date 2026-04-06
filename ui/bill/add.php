<?php
$GLOBALS['title']="Billing-HMS";
$base_url="http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if($ses->isExpired())
{
    header( 'Location:'.$base_url.'login.php');
    exit();
}

$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

$GLOBALS['output'] = '';
$GLOBALS['isData'] = "0";

if ($msg == "true") {
    $result = $db->getData("SELECT userId, name FROM studentinfo WHERE isActive='Y' ORDER BY name");
    
    if($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0)
    {
        while ($row = mysqli_fetch_assoc($result)) {
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="' . $row['userId'] . '">' . htmlspecialchars($row['name']) . '</option>';
        }
    }
    else
    {
        $GLOBALS['output'] = '<option value="">No students found</option>';
    }
} else {
    $GLOBALS['output'] = '<option value="">Database error</option>';
}

if(isset($_POST["btnSave"])) {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $userId = $_POST['person'];
        $billingDate = date("Y-m-d");
        
        $types = isset($_POST['type']) ? $_POST['type'] : array();
        $amounts = isset($_POST['amount']) ? $_POST['amount'] : array();
        
        $validItems = array();
        for ($i = 0; $i < count($types); $i++) {
            if (!empty($types[$i]) && isset($amounts[$i]) && !empty($amounts[$i]) && floatval($amounts[$i]) > 0) {
                $validItems[] = array(
                    'type' => trim($types[$i]),
                    'amount' => floatval($amounts[$i])
                );
            }
        }
        
        if(count($validItems) == 0) {
            echo '<script> alert("Please add at least one valid bill item!");</script>';
        } else {
            $billId = "BIL" . date("Ymd") . "_" . $userId . "_" . rand(10000, 99999);
            
            $successCount = 0;
            $errors = array();
            
            foreach($validItems as $item) {
                if(strtolower(trim($item['type'])) == 'meal') {
                    $checkMeal = $db->getData("SELECT serial FROM meal WHERE userId = '$userId' AND date = '$billingDate'");
                    
                    if(!$checkMeal || (is_object($checkMeal) && mysqli_num_rows($checkMeal) == 0)) {
                        $mealRateResult = $db->getData("SELECT rate FROM mealrate ORDER BY id DESC LIMIT 1");
                        $mealRate = 50.00;
                        
                        if($mealRateResult && is_object($mealRateResult) && mysqli_num_rows($mealRateResult) > 0) {
                            $rateRow = mysqli_fetch_assoc($mealRateResult);
                            $mealRate = $rateRow['rate'];
                        }
                        
                        $noOfMeal = 3;
                        
                        $mealData = array(
                            'userId' => $userId,
                            'noOfMeal' => $noOfMeal,
                            'date' => $billingDate
                        );
                        
                        $mealInsert = $db->insertData("meal", $mealData);
                        
                        if(!is_numeric($mealInsert) || $mealInsert <= 0) {
                            $errors[] = $item['type'] . ": Could not add meal record";
                            continue;
                        }
                    }
                }
                
                $data = array(
                    'billId' => $billId,
                    'type' => $item['type'],
                    'amount' => $item['amount'],
                    'billTo' => $userId,
                    'billingDate' => $billingDate
                );

                $result = $db->insertData("billing", $data);
                
                if(is_numeric($result) && $result > 0) {
                    $successCount++;
                } else {
                    $errors[] = $item['type'] . ": " . (is_string($result) ? $result : "Unknown error");
                }
            }
            
            if($successCount > 0) {
                echo '<script> alert("Billing added successfully! Bill ID: ' . $billId . '"); window.location="view.php";</script>';
                exit();
            } else {
                $errorMsg = !empty($errors) ? implode("\\n", $errors) : "Failed to save billing data";
                echo '<script> alert("Error: ' . $errorMsg . '");</script>';
            }
        }
    } else {
        echo '<script> alert("Database connection error: ' . $msg . '");</script>';
    }
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">
                <i class="fa fa-hand-o-right"></i> Billing Add
                <a href="view.php" class="btn btn-primary pull-right">
                    <i class="fa fa-list"></i> View Bills
                </a>
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Bill Information
                </div>
                <div class="panel-body">
                    <form name="bill" action="add.php" method="post" id="billingForm">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Student Name <span class="text-danger">*</span></label>
                                        <select class="form-control" name="person" required>
                                            <?php echo $GLOBALS['output']; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Bill Date</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            <input type="text" class="form-control datepicker" name="billDate" value="<?php echo date('d/m/Y'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-8"></div>
                                <div class="col-lg-4">
                                    <div class="form-group pull-right">
                                        <button type="button" class="btn btn-success" onclick="addRow()">
                                            <i class="fa fa-plus"></i> Add Row
                                        </button>
                                        <button type="button" class="btn btn-danger" onclick="deleteRow()">
                                            <i class="fa fa-trash"></i> Delete Row
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <table id="billingTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th width="5%">Select</th>
                                                <th width="50%">Bill Type</th>
                                                <th width="45%">Amount (PKR)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableBody">
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="chk">
                                                </td>
                                                <td>
                                                    <input type="text" name="type[]" class="form-control" placeholder="e.g., Establishment, Paper, Meal" required>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0" name="amount[]" class="form-control" placeholder="Amount" required>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <hr>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-success" name="btnSave">
                                        <i class="fa fa-check"></i> Save Bill
                                    </button>
                                    <button type="reset" class="btn btn-default">
                                        <i class="fa fa-refresh"></i> Reset
                                    </button>
                                    <a href="view.php" class="btn btn-danger">
                                        <i class="fa fa-times"></i> Cancel
                                    </a>
                                </div>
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
    function addRow() {
        var tableBody = document.getElementById("tableBody");
        var newRow = tableBody.insertRow(tableBody.rows.length);
        
        var cell1 = newRow.insertCell(0);
        cell1.className = "text-center";
        var checkbox = document.createElement("input");
        checkbox.type = "checkbox";
        checkbox.name = "chk";
        cell1.appendChild(checkbox);
        
        var cell2 = newRow.insertCell(1);
        var typeInput = document.createElement("input");
        typeInput.type = "text";
        typeInput.name = "type[]";
        typeInput.className = "form-control";
        typeInput.placeholder = "e.g., Establishment, Paper, Meal";
        typeInput.required = true;
        cell2.appendChild(typeInput);
        
        var cell3 = newRow.insertCell(2);
        var amountInput = document.createElement("input");
        amountInput.type = "number";
        amountInput.step = "0.01";
        amountInput.min = "0";
        amountInput.name = "amount[]";
        amountInput.className = "form-control";
        amountInput.placeholder = "Amount";
        amountInput.required = true;
        cell3.appendChild(amountInput);
    }
    
    function deleteRow() {
        var tableBody = document.getElementById("tableBody");
        var rows = tableBody.rows;
        var rowsToDelete = [];
        
        for(var i = 0; i < rows.length; i++) {
            var row = rows[i];
            var chkbox = row.cells[0].getElementsByTagName("input")[0];
            if(chkbox && chkbox.checked) {
                rowsToDelete.push(i);
            }
        }
        
        for(var i = rowsToDelete.length - 1; i >= 0; i--) {
            tableBody.deleteRow(rowsToDelete[i]);
        }
        
        if(tableBody.rows.length == 0) {
            addRow();
        }
    }
    
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true
        });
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
    .btn {
        margin: 0 2px;
    }
    .form-control {
        border-radius: 4px;
    }
    hr {
        margin-top: 20px;
        margin-bottom: 20px;
    }
</style>