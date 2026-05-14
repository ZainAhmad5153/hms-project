<?php
// Suppress harmless FPDF warnings on PHP 8+ for this PDF endpoint only.
// FPDF 1.81 emits "Trying to access array offset on value of type null"
// during initial _beginpage when CurPageSize is unset. The PDF is still valid.
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require('./../../inc/sessionManager.php');
require('./../../inc/dbPlayer.php');
require('./../../inc/fpdf.php');

$ses = new \sessionManager\sessionManager();
$ses->start();
if ($ses->isExpired()) {
    header('Location: ../../index.php');
    exit();
}

$billId = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($billId === '') {
    echo 'Missing bill id.';
    exit();
}

$db = new \dbPlayer\dbPlayer();
$msg = $db->open();
if ($msg !== "true") {
    echo 'Database error: ' . htmlspecialchars($msg);
    exit();
}

$billIdSafe = $db->escape($billId);
$result = $db->getData(
    "SELECT b.billId, b.type, b.amount, b.billTo, b.billingDate,
            COALESCE(s.name, b.billTo) AS studentName
     FROM billing b
     LEFT JOIN studentinfo s ON s.userId = b.billTo
     WHERE b.billId = '" . $billIdSafe . "'
     ORDER BY b.id ASC"
);

$rows = array();
$totalAmount = 0.0;
if ($result && !is_string($result) && !is_bool($result)) {
    while ($r = mysqli_fetch_assoc($result)) {
        $rows[] = $r;
        $totalAmount += (float)$r['amount'];
    }
}

if (empty($rows)) {
    echo 'No bill found with id ' . htmlspecialchars($billId);
    exit();
}

$studentName = $rows[0]['studentName'];
$billingDate = $rows[0]['billingDate'];

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// ---- Header ----
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 10, 'Hostel Management System', 0, 1, 'C');
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, 'Official Hostel Bill', 0, 1, 'C');
$pdf->Ln(4);
$pdf->SetDrawColor(60, 60, 60);
$pdf->Cell(0, 0, '', 'T', 1);
$pdf->Ln(4);

// ---- Bill meta ----
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(35, 7, 'Bill ID:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 7, $billId, 0, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(35, 7, 'Bill To:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 7, $studentName . ' (' . $rows[0]['billTo'] . ')', 0, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(35, 7, 'Bill Date:', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 7, date('d M, Y', strtotime($billingDate)), 0, 1);

$pdf->Ln(6);

// ---- Items table ----
$pdf->SetFillColor(230, 240, 255);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(20, 9, '#', 1, 0, 'C', true);
$pdf->Cell(110, 9, 'Item', 1, 0, 'L', true);
$pdf->Cell(50, 9, 'Amount (PKR)', 1, 1, 'R', true);

$pdf->SetFont('Arial', '', 11);
$serial = 1;
foreach ($rows as $r) {
    $pdf->Cell(20, 8, $serial++, 1, 0, 'C');
    $pdf->Cell(110, 8, utf8_decode($r['type']), 1, 0, 'L');
    $pdf->Cell(50, 8, number_format((float)$r['amount'], 2), 1, 1, 'R');
}

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(245, 245, 245);
$pdf->Cell(130, 9, 'Total', 1, 0, 'R', true);
$pdf->Cell(50, 9, 'PKR ' . number_format($totalAmount, 2), 1, 1, 'R', true);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 6, 'This is a computer-generated bill and does not require a signature.', 0, 1, 'C');
$pdf->Cell(0, 6, 'Generated on ' . date('d M, Y H:i'), 0, 1, 'C');

$db->close();
$pdf->Output('I', 'Bill_' . $billId . '.pdf');
