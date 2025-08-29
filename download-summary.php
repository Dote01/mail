<?php
require 'includes/db.php';
require 'includes/auth.php';
checkLeaderAuth();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid mail ID');
}

$mailId = $_GET['id'];

// Fetch mail details
$stmt = $pdo->prepare("
    SELECT m.*, d.name as department_name, u.name as handler_name
    FROM mails m
    LEFT JOIN departments d ON m.department_id = d.id
    LEFT JOIN users u ON m.current_handler = u.id
    WHERE m.id = ? AND m.status = 'summarized'
");
$stmt->execute([$mailId]);
$mail = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mail) {
    die('Mail not found or not summarized');
}

// Create PDF content
require_once 'vendor/autoload.php'; // You'll need to install TCPDF via composer
use TCPDF as TCPDF;

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('Mail System');
$pdf->SetAuthor('Mail System');
$pdf->SetTitle('Mail Summary - ' . $mail['subject']);

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 12);

// Add content
$pdf->Cell(0, 10, 'Mail Summary Report', 0, 1, 'C');
$pdf->Ln(10);

// Mail details
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'Mail ID:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, $mail['id'], 0);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'Date:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, date('Y-m-d H:i', strtotime($mail['received_at'])), 0);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'From:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, $mail['sender_name'] . ' (' . $mail['sender_email'] . ')', 0);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'Subject:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, $mail['subject'], 0);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'Purpose:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, $mail['purpose'], 0);
$pdf->Ln();

$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(40, 7, 'Department:', 0);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 7, $mail['department_name'], 0);
$pdf->Ln(15);

// Summary section
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(0, 7, 'Summary:', 0);
$pdf->Ln();
$pdf->SetFont('helvetica', '', 11);
$pdf->MultiCell(0, 7, $mail['summary'], 0);
$pdf->Ln();

// Leader action section if available
if ($mail['leader_action']) {
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(40, 7, 'Leader Action:', 0);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 7, $mail['leader_action'] . ' on ' . date('Y-m-d', strtotime($mail['action_date'])), 0);
    $pdf->Ln();
}

// Output PDF
$pdf->Output('mail_summary_' . $mail['id'] . '.pdf', 'D');
