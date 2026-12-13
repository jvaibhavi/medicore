<?php
/**
 * MediCore HMS - Minimal pure-PHP PDF writer (no external libraries).
 * Supports A4 pages, standard Helvetica fonts, text, lines and filled rectangles.
 * Coordinates are in millimetres, origin at the TOP-LEFT of the page.
 */
class SimplePDF
{
    private $objects = [];
    private $content = '';
    private $w = 210.0;
    private $h = 297.0;

    private function pt($mm) { return $mm * 72 / 25.4; }

    private function esc($s)
    {
        // Standard fonts use WinAnsi; convert from UTF-8 and drop what it can't show.
        $s = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', (string)$s);
        if ($s === false) $s = '';
        return str_replace(['\\', '(', ')', "\r"], ['\\\\', '\\(', '\\)', ''], $s);
    }

    private function rgb($hex)
    {
        $hex = ltrim($hex, '#');
        return sprintf('%.3F %.3F %.3F',
            hexdec(substr($hex, 0, 2)) / 255,
            hexdec(substr($hex, 2, 2)) / 255,
            hexdec(substr($hex, 4, 2)) / 255);
    }

    public function rect($x, $y, $w, $h, $fill = null, $stroke = null, $lw = 0.3)
    {
        $px = $this->pt($x); $pw = $this->pt($w); $ph = $this->pt($h);
        $py = $this->pt($this->h - $y - $h);
        $op = '';
        if ($fill)   $this->content .= $this->rgb($fill) . " rg\n";
        if ($stroke) $this->content .= $this->rgb($stroke) . " RG\n" . sprintf('%.2F w', $this->pt($lw)) . "\n";
        $op = ($fill && $stroke) ? 'B' : ($fill ? 'f' : 'S');
        $this->content .= sprintf("%.2F %.2F %.2F %.2F re %s\n", $px, $py, $pw, $ph, $op);
    }

    public function line($x1, $y1, $x2, $y2, $color = '#cccccc', $lw = 0.3)
    {
        $this->content .= $this->rgb($color) . " RG\n" . sprintf('%.2F w', $this->pt($lw)) . "\n";
        $this->content .= sprintf("%.2F %.2F m %.2F %.2F l S\n",
            $this->pt($x1), $this->pt($this->h - $y1), $this->pt($x2), $this->pt($this->h - $y2));
    }

    /** Approximate text width in mm (Helvetica average glyph width). */
    public function textWidth($text, $size, $bold = false)
    {
        return strlen((string)$text) * $size * ($bold ? 0.56 : 0.52) * 25.4 / 72;
    }

    /** $align: L, C or R. For C/R, $x is the centre / right edge. */
    public function text($x, $y, $text, $size = 10, $bold = false, $color = '#000000', $align = 'L')
    {
        $wmm = $this->textWidth($text, $size, $bold);
        if ($align === 'R') $x -= $wmm;
        if ($align === 'C') $x -= $wmm / 2;
        $font = $bold ? '/F2' : '/F1';
        $this->content .= $this->rgb($color) . " rg\nBT $font " . sprintf('%.2F', $size) . ' Tf '
            . sprintf('%.2F %.2F Td', $this->pt($x), $this->pt($this->h - $y)) . ' (' . $this->esc($text) . ") Tj ET\n";
    }

    public function output()
    {
        $this->objects = [];
        $this->objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $this->objects[2] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $this->objects[3] = sprintf(
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Contents 4 0 R '
            . '/Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> >>',
            $this->pt($this->w), $this->pt($this->h));
        $this->objects[4] = "<< /Length " . strlen($this->content) . " >>\nstream\n" . $this->content . "endstream";
        $this->objects[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $this->objects[6] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($this->objects as $n => $body) {
            $offsets[$n] = strlen($pdf);
            $pdf .= "$n 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($pdf);
        $count = count($this->objects) + 1;
        $pdf .= "xref\n0 $count\n0000000000 65535 f \n";
        foreach ($offsets as $off) $pdf .= sprintf("%010d 00000 n \n", $off);
        $pdf .= "trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
}

/** Builds the MediCore invoice PDF from a billing row joined with patient info. */
function generate_invoice_pdf(array $d)
{
    $P = '#1a6fc4'; $L = '#e8f1fb'; $G = '#888888'; $K = '#222222';
    $pdf = new SimplePDF();

    $pdf->text(105, 26, 'MediCore HMS', 24, true, $P, 'C');
    $pdf->text(105, 33, 'Hospital Management System', 10, false, $G, 'C');
    $pdf->line(20, 38, 190, 38, $P, 0.6);

    // Invoice info
    $pdf->rect(20, 44, 170, 20, $L, $P);
    $pdf->text(25, 53, 'Invoice No:', 10, true, $P);
    $pdf->text(55, 53, $d['invoice_no'] ?? '-', 10, false, $K);
    $pdf->text(120, 53, 'Date:', 10, true, $P);
    $pdf->text(140, 53, date('d F Y', strtotime($d['created_at'] ?? 'now')), 10, false, $K);
    $pdf->text(25, 60, 'Status:', 10, true, $P);
    $pdf->text(55, 60, $d['status'] ?? '-', 10, false, $K);

    // Patient details
    $pdf->text(20, 76, 'Patient Details', 11, true, $P);
    $pdf->rect(20, 80, 170, 20, null, '#cccccc');
    $pdf->text(25, 89, 'Name:', 10, true, $K);
    $pdf->text(55, 89, $d['pname'] ?? '-', 10);
    $pdf->text(120, 89, 'Patient ID:', 10, true, $K);
    $pdf->text(145, 89, $d['pid_no'] ?? '-', 10);
    $pdf->text(25, 96, 'Phone:', 10, true, $K);
    $pdf->text(55, 96, $d['phone'] ?? '-', 10);
    $addr = (string)($d['address'] ?? '-');
    if (strlen($addr) > 24) $addr = substr($addr, 0, 21) . '...';
    $pdf->text(120, 96, 'Address:', 10, true, $K);
    $pdf->text(145, 96, $addr, 10);

    // Fee breakdown
    $c = (float)($d['consultation_fee'] ?? 0);
    $l = (float)($d['lab_fee'] ?? 0);
    $m = (float)($d['medicine_fee'] ?? 0);
    $t = (float)($d['total'] ?? ($c + $l + $m));

    $pdf->text(20, 114, 'Fee Breakdown', 11, true, $P);
    $pdf->rect(20, 118, 170, 9, $P, $P);
    $pdf->text(25, 124, 'Description', 10, true, '#ffffff');
    $pdf->text(185, 124, 'Amount (INR)', 10, true, '#ffffff', 'R');

    $rows = [['Consultation Fee', $c], ['Lab / Test Fee', $l], ['Medicine / Pharmacy Fee', $m]];
    $y = 127;
    foreach ($rows as $i => $r) {
        $pdf->rect(20, $y, 170, 9, $i % 2 ? '#f8fafc' : '#ffffff', '#dddddd');
        $pdf->text(25, $y + 6, $r[0], 10, false, $K);
        $pdf->text(185, $y + 6, 'Rs. ' . number_format($r[1], 2), 10, false, $K, 'R');
        $y += 9;
    }
    $pdf->rect(20, $y, 170, 10, $L, $P, 0.5);
    $pdf->text(25, $y + 7, 'TOTAL', 11, true, $P);
    $pdf->text(185, $y + 7, 'Rs. ' . number_format($t, 2), 11, true, $P, 'R');

    $pdf->text(105, $y + 30, 'Thank you for choosing MediCore HMS - This is a system-generated invoice', 9, false, $G, 'C');
    return $pdf->output();
}
