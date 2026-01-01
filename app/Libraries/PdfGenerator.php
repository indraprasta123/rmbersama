<?php
namespace App\Libraries;

use Dompdf\Dompdf;

class PdfGenerator
{
    public function generate($html, $filename)
    {
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename . ".pdf", ["Attachment" => false]);
    }
}
