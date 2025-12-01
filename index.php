<?php

require "vendor/autoload.php";

use Dompdf\Dompdf;

// instantiate and use the dompdf class
$dompdf = new Dompdf();
$dompdf->loadHtml(file_get_contents(__DIR__ . '/entrypoint.html'));

// Render the HTML as PDF
$dompdf->render();

$filename = 'dompdf_' . \Composer\InstalledVersions::getVersion('dompdf/dompdf') . '_reproduction.pdf';

// Output the generated PDF to Browser
file_put_contents($filename, $dompdf->output());