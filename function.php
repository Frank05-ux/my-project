<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use TCPDF;

function exportExcel($data, $filename="report.xlsx"){
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray($data, NULL, 'A1');
    $writer = new Xlsx($spreadsheet);
    $writer->save($filename);
}

function exportPDF($data, $filename="report.pdf"){
    $pdf = new TCPDF();
    $pdf->AddPage();
    $html = "<table border='1' cellpadding='5'>";
    foreach($data as $row){
        $html .= "<tr>";
        foreach($row as $cell){
            $html .= "<td>$cell</td>";
        }
        $html .= "</tr>";
    }
    $html .= "</table>";
    $pdf->writeHTML($html);
    $pdf->Output($filename, 'F');
}
