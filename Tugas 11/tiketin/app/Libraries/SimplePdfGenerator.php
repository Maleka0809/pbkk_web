<?php

namespace App\Libraries;

/**
 * Generator dokumen PDF standar (%PDF-1.4) murni PHP 8.2
 * Memungkinkan pengunduhan E-Ticket PDF (FR-049) & Laporan PDF (FR-061..067) tanpa ekstensi biner eksternal.
 */
class SimplePdfGenerator
{
    public static function generateDocument(string $headerTitle, string $subTitle, array $lines): string
    {
        $esc = static function (string $txt): string {
            $clean = preg_replace('/[^\x20-\x7E]/', ' ', $txt);
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
        };

        $stream  = "BT\n";
        // Header banner bar color #123B72 -> RGB(0.07, 0.23, 0.45)
        $stream .= "0.07 0.23 0.45 rg\n";
        $stream .= "/F2 18 Tf\n50 785 Td\n(" . $esc($headerTitle) . ") Tj\n";
        $stream .= "0.15 0.39 0.92 rg\n/F1 11 Tf\n0 -20 Td\n(" . $esc($subTitle) . ") Tj\n";
        $stream .= "0.15 0.20 0.25 rg\n0 -14 Td\n(" . str_repeat('-', 88) . ") Tj\n";

        $yOffset = -18;
        foreach (array_slice($lines, 0, 38) as $line) {
            $isBold = str_starts_with($line, '## ');
            $text   = $isBold ? substr($line, 3) : $line;
            $font   = $isBold ? '/F2 11 Tf' : '/F1 10 Tf';
            $stream .= "{$font}\n0 {$yOffset} Td\n(" . $esc($text) . ") Tj\n";
            $yOffset = -16;
        }

        $stream .= "0 -24 Td\n/F1 9 Tf\n0.45 0.50 0.58 rg\n(Dicetak otomatis oleh Sistem TIKETIN - CodeIgniter 4 pada " . date('Y-m-d H:i:s') . ") Tj\n";
        $stream .= "ET";

        $objs   = [];
        $objs[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj";
        $objs[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj";
        $objs[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >> endobj";
        $objs[] = "4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj";
        $objs[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> endobj";
        $objs[] = "6 0 obj << /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream\nendobj";

        $pdf     = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objs as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj . "\n";
        }

        $xrefPos = strlen($pdf);
        $count   = count($objs) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        foreach ($offsets as $off) {
            $pdf .= sprintf("%010d 00000 n \n", $off);
        }
        $pdf .= "trailer << /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
