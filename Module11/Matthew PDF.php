<?php
/*
    Author: Matthew Rozendaal
    Date: 2026-08-26
    Assignment: Module 11 - CSD-440
    Purpose: Query the Module 8 pc_games table (baseball_01 database) and render every row into a
    PDF report (built with the FPDF library) with a title/intro section and a bordered data table
    that has its own header row and a summary footer row, plus a page footer with page numbers.
    Credit: PDF generation uses the FPDF library (fpdf.php), Copyright (c) Olivier Plathey, fpdf.org.
*/

require __DIR__ . '/fpdf.php';

// page/table layout shared by every page
define('TABLE_MARGIN', 10);
define('COL_WIDTHS', serialize(array(22, 45, 22, 65, 18, 18))); // Date, Name, Genre, Description, Cost, Hours
define('COL_LABELS', serialize(array('Date Released', 'Name', 'Genre', 'Description', 'Cost To Buy', 'Hours Played')));

class PDF extends FPDF
{
    public function Header()
    {
        $this->SetFont('Helvetica', 'B', 16);
        $this->Cell(0, 10, 'PC Games Collection Report', 0, 1, 'C');
        $this->SetLineWidth(0.3);
        $this->Line($this->lMargin, $this->GetY(), $this->w - $this->rMargin, $this->GetY());
        $this->Ln(4);
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this->SetLineWidth(0.2);
        $this->Line($this->lMargin, $this->GetY(), $this->w - $this->rMargin, $this->GetY());
        $this->SetFont('Helvetica', 'I', 8);
        $this->Cell(0, 10, 'Generated ' . date('Y-m-d'), 0, 0, 'L');
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . ' of {nb}', 0, 0, 'R');
    }

    // draws the shaded table header row (repeated on every page that has table rows)
    public function DrawTableHeader()
    {
        $colW = unserialize(COL_WIDTHS);
        $colLabels = unserialize(COL_LABELS);
        $this->SetFont('Helvetica', 'B', 9);
        $this->SetFillColor(217, 217, 217);
        for ($c = 0; $c < count($colLabels); $c++) {
            $this->Cell($colW[$c], 8, $colLabels[$c], 1, 0, 'C', true);
        }
        $this->Ln();
    }
}

// approximate how many lines the current font will wrap a string into for a given cell width
function countWrappedLines($pdf, $w, $text)
{
    $text = trim((string) $text);
    if ($text === '') {
        return 1;
    }
    $usableW = $w - 2;
    $lines = 1;
    $curW = 0;
    foreach (preg_split('/\s+/', $text) as $word) {
        $wordW = $pdf->GetStringWidth($word . ' ');
        if ($curW + $wordW > $usableW && $curW > 0) {
            $lines++;
            $curW = $wordW;
        } else {
            $curW += $wordW;
        }
    }
    return $lines;
}

// draws one data row using MultiCell per column, then adds a matching border rectangle/grid
function drawDataRow($pdf, $colW, $values, $rowHeight, $lineH)
{
    $margin = TABLE_MARGIN;
    $rowTopY = $pdf->GetY();
    $x = $margin;
    foreach ($values as $c => $text) {
        $pdf->SetXY($x, $rowTopY);
        $pdf->MultiCell($colW[$c], $lineH, $text, 0, 'L');
        $x += $colW[$c];
    }
    $tableW = array_sum($colW);
    $pdf->Rect($margin, $rowTopY, $tableW, $rowHeight);
    $vx = $margin;
    foreach ($colW as $w) {
        $vx += $w;
        $pdf->Line($vx, $rowTopY, $vx, $rowTopY + $rowHeight);
    }
    $pdf->SetXY($margin, $rowTopY + $rowHeight);
}

// ---------- Database retrieval (same connection pattern as Module 8's MatthewQueryTable.php) ----------
$host = "localhost";
$user = "student1";
$password = "pass";
$database = "baseball_01";

$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed FROM pc_games ORDER BY id";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$rows = array();
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}
mysqli_close($conn);

if (count($rows) === 0) {
    die("No rows found in 'pc_games'. Run MatthewPopulateTable.php (Module 8) first.");
}

$totalCost = 0.0;
$totalHours = 0;
foreach ($rows as $row) {
    $totalCost += (float) $row['CostToBuy'];
    $totalHours += (int) $row['HoursPlayed'];
}

$introText = 'This report catalogs a personal PC game library that is stored in the baseball_01.pc_games '
    . 'MySQL table created in Module 8. Each record tracks the release date, genre, a short description, '
    . 'the purchase price, and the number of hours played for a single title. Reviewing this data together '
    . 'makes it easy to compare spending against playtime and to see which genres are most represented in '
    . 'the collection.';

// ---------- Build the PDF ----------
$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetMargins(TABLE_MARGIN, TABLE_MARGIN, TABLE_MARGIN);
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(0, 8, 'General Information', 0, 1);
$pdf->SetFont('Helvetica', '', 11);
$pdf->MultiCell(0, 6, $introText);
$pdf->Ln(4);

$colW = unserialize(COL_WIDTHS);
$tableW = array_sum($colW);
$lineH = 5;
$bottomLimit = $pdf->GetPageHeight() - 20; // leave room for the page footer

$pdf->DrawTableHeader();
$pdf->SetFont('Helvetica', '', 8);

foreach ($rows as $row) {
    $values = array(
        $row['DateReleased'],
        $row['Name'],
        $row['Genre'],
        $row['Description'],
        '$' . number_format((float) $row['CostToBuy'], 2),
        (string) $row['HoursPlayed'],
    );

    $maxLines = 1;
    foreach ($values as $c => $value) {
        $maxLines = max($maxLines, countWrappedLines($pdf, $colW[$c], $value));
    }
    $rowHeight = $maxLines * $lineH + 2;

    if ($pdf->GetY() + $rowHeight > $bottomLimit) {
        $pdf->AddPage();
        $pdf->DrawTableHeader();
        $pdf->SetFont('Helvetica', '', 8);
    }

    drawDataRow($pdf, $colW, $values, $rowHeight, $lineH);
}

// table footer row with summary totals
$footerRowH = 8;
if ($pdf->GetY() + $footerRowH > $bottomLimit) {
    $pdf->AddPage();
    $pdf->DrawTableHeader();
}
$summary = 'Total Games: ' . count($rows) . '    Total Cost: $' . number_format($totalCost, 2)
    . '    Total Hours Played: ' . $totalHours;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetFillColor(217, 217, 217);
$pdf->Cell($tableW, $footerRowH, $summary, 1, 1, 'L', true);

$pdf->Output('I', 'Matthew_PC_Games_Report.pdf');
exit;
