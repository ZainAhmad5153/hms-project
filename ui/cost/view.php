<?php

$GLOBALS['title'] = "Cost-HMS";
$base_url = "http://localhost/hms/";
$GLOBALS['output'] = '';
$GLOBALS['isData'] = "0";
require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');
require('./../../inc/fpdf.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$name = $ses->Get("name");

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btnPrint"])) {
        $db = new \dbPlayer\dbPlayer();
        printData($db);
    } else {
        header('Location: view.php');
        exit();
    }
}

$name = $ses->Get("loginId");
$msg = "";
$db = new \dbPlayer\dbPlayer();
$msg = $db->open();

if ($msg == "true") {
    $handyCam = new \handyCam\handyCam();
    $result = $db->getData("SELECT * FROM cost ORDER BY date DESC");
    $GLOBALS['output'] = '';
    
    if ($result && !is_string($result) && !is_bool($result)) {
        $GLOBALS['output'] .= '<div class="table-responsive">
                                <table id="paymentList" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Cost Type</th>
                                            <th>Amount</th>
                                            <th>Description</th>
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
            $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['type']) . "</td>";
            $GLOBALS['output'] .= "<td>" . number_format($row['amount'], 2) . " /-</td>";
            $GLOBALS['output'] .= "<td>" . htmlspecialchars($row['description']) . "</td>";
            $GLOBALS['output'] .= "<td>" . $handyCam->getAppDate($row['date']) . "</td>";
            $GLOBALS['output'] .= "<td>
                                    <a title='Edit' class='btn btn-success btn-circle' href='edit.php?id=" . $row['serial'] . "&wtd=edit'>
                                        <i class='fa fa-pencil'></i>
                                    </a>&nbsp;&nbsp;
                                    <a title='Delete' class='btn btn-danger btn-circle' href='edit.php?id=" . $row['serial'] . "&wtd=delete'>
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
        echo '<script type="text/javascript"> alert("No cost data found or query error");</script>';
        $GLOBALS['isData'] = "0";
    }
} else {
    echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
    $GLOBALS['isData'] = "0";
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
            
            $w = array(50, 35, 70, 45);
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
                $this->SetX(10);
                $this->Cell($w[0], 7, $row[0], 'LR', 0, 'L', $fill);
                $this->Cell($w[1], 7, number_format($row[1], 2) . ' /-', 'LR', 0, 'R', $fill);
                $this->Cell($w[2], 7, $row[2], 'LR', 0, 'L', $fill);
                $this->Cell($w[3], 7, $row[3], 'LR', 0, 'L', $fill);
                $this->Ln();
                $fill = !$fill;
                $total += $row[1];
            }
            
            $this->SetFont('Arial', 'B', 10);
            $this->SetX(10);
            $this->Cell(array_sum($w) - 45, 7, 'TOTAL', 'LR', 0, 'R', true);
            $this->Cell(45, 7, number_format($total, 2) . ' /-', 'LR', 0, 'R', true);
            $this->Ln();
            
            $this->SetX(10);
            $this->Cell(array_sum($w), 0, '', 'T');
        }
    }

    $dataall = LoadData($db);
    
    if (empty($dataall)) {
        echo '<script type="text/javascript"> alert("No data found to print!"); window.location="view.php";</script>';
        return;
    }
    
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Times', '', 12);
    $pdf->SetFillColor(200, 220, 255);
    $pdf->SetTextColor(0, 0, 0);
    
    $billhead = "Hostel Cost List";
    $w = $pdf->GetStringWidth($billhead) + 4;
    $pdf->SetLeftMargin(80);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($w, 10, $billhead, 0, 1, 'L', true);
    $pdf->Ln(5);
    $pdf->SetX(10);
    
    $header = array('Type', 'Amount', 'Description', 'Date');
    $pdf->SetFont('Arial', '', 14);
    $pdf->FancyTable($header, $dataall);
    
    $filename = "cost_" . date('Ymd_His') . ".pdf";
    $pdf->Output($filename, 'I');
    echo '<script> window.open("' . $filename . '", "_blank");</script>';
}

function LoadData($db)
{
    $msg = $db->open();
    if ($msg != "true") {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        return array();
    }
    
    $query = "SELECT * FROM cost ORDER BY date DESC";
    $result = $db->getData($query);
    
    $paydata = array();
    $handyCam = new \handyCam\handyCam();
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rowd = array();
            array_push($rowd, htmlspecialchars($row["type"]));
            array_push($rowd, floatval($row["amount"]));
            array_push($rowd, htmlspecialchars($row["description"]));
            array_push($rowd, $handyCam->getAppDate($row["date"]));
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
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Cost View</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i> Hostel Cost List View
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form name="payment" action="view.php" method="post">
                                <button type="submit" class="btn btn-info pull-right" name="btnPrint">
                                    <i class="fa fa-print"></i> Print
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>No Cost Data Found!!!</h3>";
                                echo "<p class='text-center'>Please add cost records first.</p>";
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
        if ($.fn.dataTable && $('#paymentList').length > 0) {
            $('#paymentList').DataTable({
                "pageLength": 10,
                "order": [[3, "desc"]],
                "language": {
                    "emptyTable": "No cost records found",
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