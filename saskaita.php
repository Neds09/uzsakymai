<?php
// PDF sąskaita už įvykdytą užsakymą (biblioteka tFPDF palaiko lietuviškas raides)
include "nustatymai.php";
if (!isset($_SESSION['vartotojas']) || ($_SESSION['vartotojas']['role'] != 'administratorius' && $_SESSION['vartotojas']['role'] != 'klientas')) {
    header("Location: index.php"); exit;
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uzklausa = "SELECT u.*, k.vardas AS kl, k.elPastas, t.vardas AS tech, p.pavadinimas AS pav, p.kaina
        FROM uzsakymai u
        JOIN vartotojai k ON k.id = u.klientasId
        JOIN vartotojai t ON t.id = u.technikasId
        JOIN paslaugos p ON p.id = u.paslaugaId
        WHERE u.id = $id AND u.busena = 'ivykdyta'";
if ($_SESSION['vartotojas']['role'] == 'klientas') { $uzklausa .= " AND u.klientasId = " . (int)$_SESSION['vartotojas']['id']; }
$rez = eilutes($uzklausa);
if (count($rez) == 0) {
    virsus("Klaida");
    klaida("Sąskaitos sugeneruoti negalima: užsakymas nerastas arba dar neįvykdytas.");
    apacia(); exit;
}
$o = $rez[0];
$nr = "SF-" . str_pad($o['id'], 5, "0", STR_PAD_LEFT);

require_once "tfpdf/font/unifont/ttfonts.php";
require "tfpdf/tfpdf.php";
$pdf = new tFPDF();
$pdf->AddPage();
$pdf->AddFont('DejaVu', '', 'DejaVuSans.ttf', true);
$pdf->AddFont('DejaVu', 'B', 'DejaVuSans-Bold.ttf', true);

$pdf->SetFont('DejaVu', 'B', 18);
$pdf->Cell(0, 12, "Sąskaita faktūra " . $nr, 0, 1);
$pdf->SetFont('DejaVu', '', 11);
$pdf->Cell(0, 7, "Išrašymo data: " . substr($o['baigta'], 0, 10), 0, 1);
$pdf->Ln(4);
$pdf->SetFont('DejaVu', 'B', 11);
$pdf->Cell(95, 7, "Pardavėjas", 0, 0);
$pdf->Cell(95, 7, "Pirkėjas", 0, 1);
$pdf->SetFont('DejaVu', '', 11);
$pdf->Cell(95, 7, "Užsakymų sistema (technikos paslaugos)", 0, 0);
$pdf->Cell(95, 7, $o['kl'], 0, 1);
$pdf->Cell(95, 7, "Vykdytojas: " . $o['tech'], 0, 0);
$pdf->Cell(95, 7, $o['elPastas'], 0, 1);
$pdf->Ln(8);

// lentelė
$pdf->SetFont('DejaVu', 'B', 11);
$pdf->SetFillColor(220, 230, 240);
$pdf->Cell(15, 8, "Nr.", 1, 0, 'C', true);
$pdf->Cell(95, 8, "Paslauga", 1, 0, 'L', true);
$pdf->Cell(40, 8, "Įvykdyta", 1, 0, 'C', true);
$pdf->Cell(40, 8, "Kaina", 1, 1, 'R', true);
$pdf->SetFont('DejaVu', '', 11);
$pdf->Cell(15, 8, "1", 1, 0, 'C');
$pdf->Cell(95, 8, $o['pav'], 1, 0, 'L');
$pdf->Cell(40, 8, substr($o['baigta'], 0, 10), 1, 0, 'C');
$pdf->Cell(40, 8, number_format($o['kaina'], 2) . " €", 1, 1, 'R');
$pdf->SetFont('DejaVu', 'B', 12);
$pdf->Cell(150, 10, "Suma apmokėti:", 0, 0, 'R');
$pdf->Cell(40, 10, number_format($o['kaina'], 2) . " €", 0, 1, 'R');
$pdf->Ln(6);
$pdf->SetFont('DejaVu', '', 10);
$pdf->MultiCell(0, 6, "Užsakymo aprašymas: " . $o['aprasymas']);

$pdf->Output('I', 'saskaita_' . $nr . '.pdf');
?>
