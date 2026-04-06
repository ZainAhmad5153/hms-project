<?php

$GLOBALS['title'] = "Deposit-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/fpdf.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$GLOBALS['isData1'] = "0";

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    $name = $ses->Get("loginId");
    $msg = "";
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    // Load student list
    $result = $db->getData("SELECT userId,name FROM studentinfo WHERE isActive='Y' ORDER BY name");
    $GLOBALS['output'] = '';
    $GLOBALS['isData'] = "0";
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $GLOBALS['isData'] = "1";
            $GLOBALS['output'] .= '<option value="' . $row['userId'] . '">' . htmlspecialchars($row['name']) . '</option>';
        }
    } elseif (is_string($result) && strpos($result, "Can't") !== false) {
        echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
    }
    
    // Add default option if no students found
    if ($GLOBALS['isData'] == "0") {
        $GLOBALS['output'] = '<option value="">No students available</option>';
    }

    getData();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnSave"])) {
            $db = new \dbPlayer\dbPlayer();
            $msg = $db->open();

            if ($msg == "true") {
                // Check if deposit already exists for today
                $checkResult = $db->getData("SELECT * FROM deposit WHERE userId='" . $_POST['person'] . "' AND depositDate=CURDATE()");
                
                if ($checkResult && !is_string($checkResult) && !is_bool($checkResult) && mysqli_num_rows($checkResult) > 0) {
                    echo '<script type="text/javascript"> alert("Deposit already recorded for today!");</script>';
                } else {
                    $data = array(
                        'userId' => $_POST['person'],
                        'amount' => floatval($_POST['amount']),
                        'depositDate' => date("Y-m-d")
                    );
                    $result = $db->insertData("deposit", $data);

                    if (is_numeric($result) && $result > 0) {
                        echo '<script type="text/javascript"> alert("Money Deposit Successful.");window.location="deposit.php";</script>';
                    } else {
                        $errorMsg = is_string($result) ? $result : "Failed to insert deposit";
                        echo '<script type="text/javascript"> alert("Error: ' . $errorMsg . '");</script>';
                    }
                }
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
            }
        } elseif (isset($_POST["btnPrint"])) {
            $db = new \dbPlayer\dbPlayer();
            printData($db);
        } else {
            header('Location: deposit.php');
            exit();
        }
    }
}

function getData()
{
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    if ($msg == "true") {
        $result = $db->getData("SELECT a.serial, b.name, a.amount, DATE_FORMAT(a.depositDate, '%D %M,%Y') as depositDate FROM deposit as a, studentinfo as b WHERE a.userId = b.userId AND b.isActive='Y' ORDER BY a.depositDate DESC");
        $GLOBALS['output1'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output1'] .= '<div class="table-responsive">';
            $GLOBALS['output1'] .= '<table id="depositList" class="table table-striped table-bordered table-hover">';
            $GLOBALS['output1'] .= '<thead>';
            $GLOBALS['output1'] .= '<tr>';
            $GLOBALS['output1'] .= '<th>Name</th>';
            $GLOBALS['output1'] .= '<th>Amount</th>';
            $GLOBALS['output1'] .= '<th>Deposit Date</th>';
            $GLOBALS['output1'] .= '<th>Action</th>';
            $GLOBALS['output1'] .= '</tr>';
            $GLOBALS['output1'] .= '</thead>';
            $GLOBALS['output1'] .= '<tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData1'] = "1";
                $GLOBALS['output1'] .= '<tr>';
                $GLOBALS['output1'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                $GLOBALS['output1'] .= '<td>' . number_format($row['amount'], 2) . ' /-</td>';
                $GLOBALS['output1'] .= '<td>' . htmlspecialchars($row['depositDate']) . '</td>';
                $GLOBALS['output1'] .= '<td>
                                        <div class="btn-group">
                                            <a title="Edit" class="btn btn-success btn-sm" href="depositaction.php?id=' . $row['serial'] . '&wtd=edit">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>&nbsp;
                                            <a title="Delete" class="btn btn-danger btn-sm" href="depositaction.php?id=' . $row['serial'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this deposit record?\');">
                                                <i class="fa fa-trash-o"></i> Delete
                                            </a>
                                        </div>
                                       </td>';
                $GLOBALS['output1'] .= '</tr>';
            }
            
            $GLOBALS['output1'] .= '</tbody>';
            $GLOBALS['output1'] .= '</table>';
            $GLOBALS['output1'] .= '</div>';
            
            if ($rowCount == 0) {
                $GLOBALS['isData1'] = "0";
            }
        } elseif (is_string($result) && strpos($result, "Can't") !== false) {
            echo '<script type="text/javascript"> alert("Database error: ' . $result . '");</script>';
            $GLOBALS['isData1'] = "0";
        } else {
            echo '<script type="text/javascript"> alert("No deposit data found or query error");</script>';
            $GLOBALS['isData1'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData1'] = "0";
    }
}

function printData($db)
{
    class PDF extends FPDF
    {
        function Header()
        {
            if (file_exists('./../../dist/images/logo.png')) {
                $this->Image('./../../dist/images/logo.png', 10, 6, 30, 20);
            }
            
            $title = "HRS HOSTEL";
            $subtitle = "Localhost, Mirpur Road, Dhaka-1207";
            $this->Cell(80);
            
            $this->SetFont('Arial', 'B', 16);
            $w = $this->GetStringWidth($title) + 6;
            $this->SetX((210 - $w) / 2);
            $this->SetTextColor(0, 122, 195);
            $this->Cell($w, 9, $title, 0, 1, 'C');

            $this->Cell(80);
            $this->SetFont('Arial', '', 12);
            $w = $this->GetStringWidth($subtitle) + 6;
            $this->SetX((210 - $w) / 2);
            $this->SetTextColor(0, 122, 195);
            $this->Cell($w, 9, $subtitle, 0, 1, 'C');
            $this->Ln(5);
        }

        function Footer()
        {
            $this->SetY(-15);
            $this->SetFont('Arial', 'B', 8);
            $this->SetTextColor(0);
            $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}     Print Date: ' . date("d/m/Y H:i:s"), 0, 0, 'C');
        }
        
        function FancyTable($header, $data)
        {
            $this->SetFillColor(0, 166, 81);
            $this->SetTextColor(255);
            $this->SetDrawColor(128, 0, 0);
            $this->SetLineWidth(0.3);
            $this->SetFont('Arial', 'B', 11);
            
            $w = array(70, 50, 70);
            for ($i = 0; $i < count($header); $i++) {
                $this->Cell($w[$i], 8, $header[$i], 1, 0, 'C', true);
            }
            $this->Ln();
            
            $this->SetFillColor(224, 235, 255);
            $this->SetTextColor(0);
            $this->SetFont('Arial', '', 10);
            
            $fill = false;
            $total = 0;
            
            foreach ($data as $row) {
                $this->Cell($w[0], 7, $row[0], 'LR', 0, 'L', $fill);
                $this->Cell($w[1], 7, number_format($row[1], 2) . ' /-', 'LR', 0, 'R', $fill);
                $this->Cell($w[2], 7, $row[2], 'LR', 0, 'L', $fill);
                $this->Ln();
                $fill = !$fill;
                $total += $row[1];
            }
            
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(array_sum($w) - 50, 7, 'TOTAL', 'LR', 0, 'R', true);
            $this->Cell(50, 7, number_format($total, 2) . ' /-', 'LR', 0, 'R', true);
            $this->Ln();
            
            $this->Cell(array_sum($w), 0, '', 'T');
        }
    }

    $dataall = LoadData($db);
    
    if (empty($dataall)) {
        echo '<script type="text/javascript"> alert("No data found to print!"); window.location="deposit.php";</script>';
        return;
    }
    
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Times', '', 12);
    $pdf->SetFillColor(200, 220, 255);
    $pdf->SetTextColor(0, 0, 0);
    
    $billhead = "Deposit List";
    $w = $pdf->GetStringWidth($billhead) + 4;
    $pdf->SetLeftMargin(80);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($w, 10, $billhead, 0, 1, 'L', true);
    $pdf->Ln(5);
    
    $header = array('Name', 'Amount', 'Date');
    $pdf->SetFont('Arial', '', 14);
    $pdf->FancyTable($header, $dataall);
    
    $filename = "deposit_" . date('Ymd_His') . ".pdf";
    $pdf->Output($filename, 'I');
    echo '<script> window.open("' . $filename . '", "_blank");</script>';
}

function LoadData($db)
{
    $query = "SELECT b.name, a.amount, DATE_FORMAT(a.depositDate, '%D %M,%Y') as depositDate 
              FROM deposit as a, studentinfo as b 
              WHERE a.userId = b.userId AND b.isActive='Y' 
              ORDER BY a.depositDate DESC";
    $result = $db->getData($query);
    
    $paydata = array();
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rowd = array();
            array_push($rowd, htmlspecialchars($row["name"]));
            array_push($rowd, floatval($row["amount"]));
            array_push($rowd, htmlspecialchars($row["depositDate"]));
            array_push($paydata, $rowd);
        }
    }
    
    return $paydata;
}
?>
<?php include('./../../master.php'); ?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Deposit</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i>Meal Money Deposit
                </div>
                <div class="panel-body">
                    <!-- Add Deposit Form -->
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="deposit" action="deposit.php" accept-charset="utf-8" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Student Name</label>
                                            <select class="form-control" name="person" required>
                                                <?php echo $GLOBALS['output']; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input type="number" step="0.01" min="0" placeholder="Amount" class="form-control" name="amount" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-5"></div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-block" name="btnSave">
                                                    <i class="fa fa-check"></i> Save
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-5"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <hr />
                    
                    <!-- Print Button -->
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="payment" action="deposit.php" method="post">
                                <button type="submit" class="btn btn-info pull-right" name="btnPrint">
                                    <i class="fa fa-print"></i> Print Report
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Deposit List Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData1']) && $GLOBALS['isData1'] == "1") {
                                echo $GLOBALS['output1'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Deposit Records Found!!!</h3>";
                                echo "<p class='text-center'>Click Save to add new deposit records.</p>";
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
        if ($.fn.DataTable && $('#depositList').length > 0) {
            $('#depositList').DataTable({
                "pageLength": 10,
                "order": [[2, "desc"]],
                "language": {
                    "emptyTable": "No deposit records found",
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
                        "targets": [3],
                        "orderable": false
                    }
                ]
            });
        }
    });
</script>