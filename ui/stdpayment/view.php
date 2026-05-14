<?php

$GLOBALS['title'] = "Payment-HMS";
$base_url = "http://localhost/hms/";

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/handyCam.php');
require('./../../inc/fpdf.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
$loginId = $ses->Get("userIdLoged");
$loginGrp = $ses->Get("userGroupId");
$display = "";
$displaytable = "none";
$disBtnPrint = "none";
$GLOBALS['isData'] = "0";

if ($loginGrp == "UG001") {
    $GLOBALS['Name'] = "";
    $disBtnPrint2 = "none";
} else {
    $disBtnPrint2 = "";
    $GLOBALS['Name'] = "";
}

$ses->remove("UserIddrp");

if ($ses->isExpired()) {
    header('Location: ' . $base_url . 'login.php');
    exit();
} else {
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();
    
    // Handle delete
    if (isset($_GET['id']) && isset($_GET['wtd']) && $_GET['wtd'] === "delete") {
        if ($msg == "true") {
            $result = $db->delete("DELETE FROM stdpayment WHERE serial='" . $_GET['id'] . "'");
            
            if ($result === "true" || (is_string($result) && strpos($result, "Can't") === false && $result !== false)) {
                echo '<script type="text/javascript"> alert("Payment Deleted Successfully.");
                                window.location.href = "view.php";
                        </script>';
            } else {
                $errorMsg = is_string($result) ? $result : "Delete operation failed";
                echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location.href = "view.php";</script>';
            }
        } else {
            echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location.href = "view.php";</script>';
        }
    }
    
    // Handle POST requests
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btnUpdate"])) {
            $ses->Set("UserIddrp", $_POST['person']);
            getTableData($loginGrp, $_POST['person'], $db);
            $displaytable = "";
            $disBtnPrint = "";
        } elseif (isset($_POST["btnPrint"])) {
            if ($loginGrp == "UG001") {
                $ses->Set("UserIddrp", $_POST['person']);
            } else {
                $ses->Set("UserIddrp", $ses->Get("userIdLoged"));
            }
            printData($db);
        } elseif (isset($_POST["btnUpdatePay"])) {
            if ($msg == "true") {
                $handyCam = new \handyCam\handyCam();
                $serial = $ses->Get("serial");
                
                $data = array(
                    'transDate' => $handyCam->parseAppDate($_POST['paydate']),
                    'paymentBy' => $_POST['paidby'],
                    'transNo' => $_POST['transno'],
                    'amount' => floatval($_POST['amount']),
                    'remark' => $_POST['remark'],
                    'isApprove' => "Yes"
                );
                $result = $db->updateData("stdpayment", "serial", $serial, $data);
                
                if ($result === "true") {
                    echo '<script type="text/javascript"> alert("Payment Updated Successfully.");
                                window.location.href = "view.php";
                        </script>';
                } else {
                    $errorMsg = is_string($result) ? $result : "Update operation failed";
                    echo '<script type="text/javascript"> alert("' . $errorMsg . '");window.location="view.php";</script>';
                }
                $ses->remove("serial");
            } else {
                echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");window.location="view.php";</script>';
            }
        }
    }
    
    if ($loginGrp == "UG004") {
        getTableData($loginGrp, $loginId, $db);
        $display = "none";
        $displaytable = "";
    }
    
    // Load student list
    $result = $db->getData("SELECT userId, name FROM studentinfo WHERE isActive='Y' ORDER BY name");
    $GLOBALS['output1'] = '';
    $GLOBALS['isData1'] = "0";
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $GLOBALS['isData1'] = "1";
            $GLOBALS['output1'] .= '<option value="' . $row['userId'] . '">' . htmlspecialchars($row['name']) . '</option>';
        }
    }
    
    if ($GLOBALS['isData1'] == "0") {
        $GLOBALS['output1'] = '<option value="">No students available</option>';
    }
}

function getTableData($logGRP, $userId, $db)
{
    $msg = $db->open();
    
    if ($msg == "true") {
        $handyCam = new \handyCam\handyCam();
        
        if ($logGRP === "UG004") {
            $query = "SELECT a.serial, b.name, a.transDate, a.paymentBy, a.transNo, a.amount, a.remark, a.isApprove 
                      FROM stdpayment as a, studentinfo as b 
                      WHERE a.userId='" . $userId . "' AND a.userId=b.userId AND b.isActive='Y' 
                      ORDER BY a.transDate DESC";
        } else {
            $query = "SELECT a.serial, b.name, a.transDate, a.paymentBy, a.transNo, a.amount, a.remark 
                      FROM stdpayment as a, studentinfo as b 
                      WHERE a.userId='" . $userId . "' AND a.userId=b.userId AND a.isApprove='Yes' AND b.isActive='Y' 
                      ORDER BY a.transDate DESC";
        }
        
        $result = $db->getData($query);
        $GLOBALS['output'] = '';
        
        if ($result && !is_string($result) && !is_bool($result)) {
            $GLOBALS['output'] .= '<div class="table-responsive">';
            $GLOBALS['output'] .= '<table id="paymentList" class="table table-striped table-bordered table-hover">';
            $GLOBALS['output'] .= '<thead>';
            $GLOBALS['output'] .= '<tr>';
            $GLOBALS['output'] .= '<th>Name</th>';
            $GLOBALS['output'] .= '<th>Payment Date</th>';
            $GLOBALS['output'] .= '<th>Paid By</th>';
            $GLOBALS['output'] .= '<th>Transaction/Mobile No</th>';
            $GLOBALS['output'] .= '<th>Amount</th>';
            $GLOBALS['output'] .= '<th>Remark</th>';
            
            if ($logGRP !== "UG004") {
                $GLOBALS['output'] .= '<th>Action</th>';
            } else {
                $GLOBALS['output'] .= '<th>Status</th>';
            }
            
            $GLOBALS['output'] .= '</tr>';
            $GLOBALS['output'] .= '</thead>';
            $GLOBALS['output'] .= '<tbody>';
            
            $rowCount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $rowCount++;
                $GLOBALS['isData'] = "1";
                $GLOBALS['output'] .= '<tr>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['name']) . '</td>';
                $GLOBALS['output'] .= '<td>' . $handyCam->getAppDate($row['transDate']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['paymentBy']) . '</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['transNo']) . '</td>';
                $GLOBALS['output'] .= '<td>' . number_format($row['amount'], 2) . ' /-</td>';
                $GLOBALS['output'] .= '<td>' . htmlspecialchars($row['remark']) . '</td>';
                
                if ($logGRP !== "UG004") {
                    $GLOBALS['output'] .= '<td>
                                            <div class="btn-group">
                                                <a title="Edit" class="btn btn-success btn-sm editBtn" href="#' . $row['serial'] . '">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </a>&nbsp;
                                                <a title="Delete" class="btn btn-danger btn-sm" href="view.php?id=' . $row['serial'] . '&wtd=delete" onclick="return confirm(\'Are you sure you want to delete this payment?\');">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </a>
                                            </div>
                                            </td>';
                } else {
                    $status = ($row['isApprove'] == 'Yes') ? '<span class="label label-success">Approved</span>' : '<span class="label label-warning">Pending</span>';
                    $GLOBALS['output'] .= '<td>' . $status . '</td>';
                }
                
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
            $GLOBALS['isData'] = "0";
        }
    } else {
        echo '<script type="text/javascript"> alert("Database connection error: ' . $msg . '");</script>';
        $GLOBALS['isData'] = "0";
    }
}

function printData($db)
{
    $ses = new \sessionManager\sessionManager();
    $usId = $ses->Get("UserIddrp");
    
    class PDF extends FPDF
    {
        function Header()
        {
            if (file_exists('./../../dist/images/logo.png')) {
                $this->Image('./../../dist/images/logo.png', 10, 6, 30, 20);
            }
            
            $title = "DIU HOSTEL";
            $subtitle = "4/2, Sobhanbag, Mirpur Road, Dhaka-1207";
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
            
            $w = array(45, 45, 40, 70);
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
                $this->Cell($w[1], 7, $row[1], 'LR', 0, 'L', $fill);
                $this->Cell($w[2], 7, number_format($row[2], 2) . ' /-', 'LR', 0, 'R', $fill);
                $this->Cell($w[3], 7, $row[3], 'LR', 0, 'L', $fill);
                $this->Ln();
                $fill = !$fill;
                $total += $row[2];
            }
            
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(array_sum($w) - 40, 7, 'TOTAL', 'LR', 0, 'R', true);
            $this->Cell(40, 7, number_format($total, 2) . ' /-', 'LR', 0, 'R', true);
            $this->Ln();
            $this->Cell(array_sum($w), 0, '', 'T');
        }
    }
    
    $dataall = LoadData($db, $usId);
    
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
    
    $billhead = "Payment By: " . $GLOBALS["Name"];
    $w = $pdf->GetStringWidth($billhead) + 4;
    $pdf->SetLeftMargin(50);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($w, 10, $billhead, 0, 1, 'L', true);
    $pdf->Ln(5);
    $pdf->SetX(10);
    
    $header = array('Payment Date', 'Payment By', 'Amount', 'Remark');
    $pdf->SetFont('Arial', '', 14);
    $pdf->FancyTable($header, $dataall);
    
    $filename = "payment_" . date('Ymd_His') . ".pdf";
    $pdf->Output($filename, 'I');
    echo '<script> window.open("' . $filename . '", "_blank");</script>';
}

function LoadData($db, $userId)
{
    $query = "SELECT a.serial, b.name, a.transDate, a.paymentBy, a.transNo, a.amount, a.remark, a.isApprove 
              FROM stdpayment as a, studentinfo as b 
              WHERE a.userId='" . $userId . "' AND a.userId=b.userId AND b.isActive='Y' 
              ORDER BY a.transDate DESC";
    $result = $db->getData($query);
    
    $paydata = array();
    $handyCam = new \handyCam\handyCam();
    
    if ($result && !is_string($result) && !is_bool($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $GLOBALS['Name'] = $row["name"];
            $rowd = array();
            array_push($rowd, $handyCam->getAppDate($row["transDate"]));
            array_push($rowd, $row["paymentBy"]);
            array_push($rowd, floatval($row["amount"]));
            array_push($rowd, $row["remark"]);
            array_push($paydata, $rowd);
        }
    }
    
    return $paydata;
}

if ($loginGrp === "UG004") {
    include('./../../smater.php');
} elseif ($loginGrp === "UG003") {
    include('./../../emaster.php');
} else {
    include('./../../master.php');
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default hms-hero">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="hms-hero-title">Student Payment Center</h2>
                            <p class="hms-hero-subtitle">Track receipts, verify payment methods and keep student finance records accurate.</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <span class="hms-chip"><i class="fa fa-money"></i> Finance Module</span>
                            <span class="hms-chip"><i class="fa fa-calendar"></i> <?php echo date('d M, Y'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header titlehms"><i class="fa fa-hand-o-right"></i>Payment View</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default hms-elevated">
                <div class="panel-heading">
                    <i class="fa fa-info-circle fa-fw"></i><i class="fa fa-hand-o-right"></i> Student Payment View
                </div>
                <div class="panel-body">
                    <!-- Print Button -->
                    <form name="payment" action="view.php" method="post">
                        <button type="submit" class="btn btn-info" style="display:<?php echo $disBtnPrint2; ?>;" name="btnPrint">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </form>
                    
                    <!-- Student Selection Form -->
                    <form name="payment" action="view.php" method="post">
                        <div class="row" id="divview" style="display:<?php echo $display; ?>">
                            <div class="col-lg-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Student Name</label>
                                        <select class="form-control" name="person" required>
                                            <?php echo $GLOBALS['output1']; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-success" name="btnUpdate">
                                                <i class="fa fa-check-circle-o"></i> View
                                            </button>
                                            <button type="submit" class="btn btn-info" style="display:<?php echo $disBtnPrint; ?>;" name="btnPrint">
                                                <i class="fa fa-print"></i> Print
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Edit Payment Form -->
                    <div id="editpayment" style="display:none">
                        <form name="payment" action="view.php" method="post">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Payment Date</label>
                                            <div class="input-group date">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                <input id="paydate" type="text" placeholder="Payment Date" class="form-control datepicker" name="paydate" required data-date-format="dd/mm/yyyy">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Paid By</label>
                                            <select id="payby" class="form-control" name="paidby" required>
                                                <option value="UBL Bank">UBL Bank</option>
                                                <option value="Jazzcash">Jazzcash</option>
                                                <option value="Easypasia">Easypasia</option>
                                                <option value="HBL Bank">MCB Bank</option>
                                                <option value="Meezan Bank">HBL Bank</option>
                                                <option value="Cash">Cash</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Transaction/Mobile No</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-sort-numeric-asc"></i></span>
                                                <input id="transno" type="text" placeholder="Transaction or Mobile no" class="form-control" name="transno" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                <input id="amount" type="number" step="0.01" min="0" placeholder="Amount" class="form-control" name="amount" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>Remark</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-info"></i></span>
                                                <input id="remark" type="text" placeholder="Additional Info" class="form-control" name="remark" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div class="input-group">
                                                <button type="submit" class="btn btn-success" name="btnUpdatePay">
                                                    <i class="fa fa-check"></i> Update
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Payment List Table -->
                    <div class="row" style="display:<?php echo $displaytable; ?>">
                        <div class="col-lg-12">
                            <hr />
                            <?php 
                            if (isset($GLOBALS['isData']) && $GLOBALS['isData'] == "1") {
                                echo $GLOBALS['output'];
                            } else {
                                echo "<h3 class='text-warning text-center'>Payment Data Not Found!!!</h3>";
                                echo "<p class='text-center'>No payment records found for this student.</p>";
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
        if ($.fn.DataTable && $('#paymentList').length > 0) {
            $('#paymentList').DataTable({
                "pageLength": 10,
                "order": [[1, "desc"]],
                "language": {
                    "emptyTable": "No payment records found",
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
                        "targets": [6],
                        "orderable": false
                    }
                ]
            });
        }
        
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        
        $('.editBtn').on('click', function(e) {
            e.preventDefault();
            $('#divview').hide();
            $('#editpayment').show();
            
            var serial = $(this).attr('href').substring(1);
            
            $('#paydate').val($(this).closest("tr").find("td").eq(1).text());
            $('#payby').val($(this).closest("tr").find("td").eq(2).text());
            $('#transno').val($(this).closest("tr").find("td").eq(3).text());
            $('#amount').val($(this).closest("tr").find("td").eq(4).text().replace(' /-', ''));
            $('#remark').val($(this).closest("tr").find("td").eq(5).text());
            
            $.ajax({
                type: 'POST',
                url: '/hms/sesboss.php',
                data: {'serial': serial},
                success: function(msg) {
                    // Success
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    });
</script>