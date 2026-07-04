<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Storage;

/**
 * Extended FPDI class with rotation support
 */
class PdfWithRotation extends Fpdi
{
    protected $angle = 0;
    
    public function Rotate($angle, $x = -1, $y = -1)
    {
        if ($x == -1) {
            $x = $this->x;
        }
        if ($y == -1) {
            $y = $this->y;
        }
        if ($this->angle != 0) {
            $this->_out('Q');
        }
        $this->angle = $angle;
        if ($angle != 0) {
            $angle *= M_PI / 180;
            $c = cos($angle);
            $s = sin($angle);
            $cx = $x * $this->k;
            $cy = ($this->h - $y) * $this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm', $c, $s, -$s, $c, $cx, $cy, -$cx, -$cy));
        }
    }
    
    public function _endpage()
    {
        if ($this->angle != 0) {
            $this->angle = 0;
            $this->_out('Q');
        }
        parent::_endpage();
    }
}

class PdfWatermarkService
{
    /**
     * Add watermark to PDF file
     * 
     * @param string $sourcePath - Path to source PDF in storage
     * @param string $userName - Name of user downloading
     * @return string - Temporary path to watermarked PDF
     */
    public function addWatermark(string $sourcePath, string $userName): string
    {
        $pdf = new PdfWithRotation();
        
        // Get the full path to the source file
        $fullSourcePath = Storage::disk('public')->path($sourcePath);
        
        if (!file_exists($fullSourcePath)) {
            throw new \Exception('PDF file not found: ' . $fullSourcePath);
        }
        
        // Get the number of pages
        $pageCount = $pdf->setSourceFile($fullSourcePath);
        
        // Process each page
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            // Import page
            $templateId = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($templateId);
            
            // Add page with same orientation as original
            if ($size['width'] > $size['height']) {
                $pdf->AddPage('L', [$size['width'], $size['height']]);
            } else {
                $pdf->AddPage('P', [$size['width'], $size['height']]);
            }
            
            // Use the imported page
            $pdf->useTemplate($templateId);
            
            // Add watermark
            $this->addWatermarkText($pdf, $size, $userName);
        }
        
        // Note: PDF protection/encryption requires additional libraries
        // The watermark serves as the main control mechanism
        
        // Save to temporary file
        $tempPath = storage_path('app/temp/watermarked_' . uniqid() . '.pdf');
        
        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        $pdf->Output('F', $tempPath);
        
        return $tempPath;
    }
    
    /**
     * Add watermark text to current page
     */
    private function addWatermarkText(PdfWithRotation $pdf, array $size, string $userName): void
    {
        $dateTime = now()->format('d/m/Y H:i');
        $watermarkText = "UNCONTROLLED DOCUMENT BY {$userName} {$dateTime}";
        
        // Calculate positions
        $pageWidth = $size['width'];
        $pageHeight = $size['height'];
        
        // Set font for watermark pattern
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(230, 230, 230); // Very light gray
        
        // Use simpler approach: parallel diagonal lines
        $lineSpacing = 50; // Space between diagonal lines
        
        // Calculate the diagonal distance we need to cover
        $diagonal = sqrt(pow($pageWidth, 2) + pow($pageHeight, 2));
        
        // Rotate the entire coordinate system once
        $pdf->Rotate(45, $pageWidth / 2, $pageHeight / 2);
        
        // Draw horizontal lines that will appear diagonal after rotation
        $startY = -$diagonal / 2;
        $endY = $diagonal;
        
        for ($y = $startY; $y < $endY; $y += $lineSpacing) {
            // Draw the watermark text multiple times across the width
            $numRepeats = ceil($diagonal / 150); // Number of times to repeat text
            for ($i = 0; $i < $numRepeats; $i++) {
                $x = ($i * 150) - ($diagonal / 2);
                $pdf->SetXY($x, $y);
                $pdf->Cell(0, 10, $watermarkText, 0, 0, 'L');
            }
        }
        
        // Reset rotation
        $pdf->Rotate(0);
        
        // Add bottom watermark in red for clear identification
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetTextColor(255, 0, 0); // Red color
        $pdf->SetXY(5, $pageHeight - 6);
        $pdf->Cell(0, 5, $watermarkText, 0, 0, 'L');
        
        // Reset text color
        $pdf->SetTextColor(0, 0, 0);
    }
}
